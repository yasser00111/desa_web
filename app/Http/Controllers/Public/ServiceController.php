<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CitizenAspiration;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\ExternalServiceLink;
use App\Models\MeetingParticipant;
use App\Models\PublicSurvey;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\SurveyAnswer;
use App\Models\Village;
use App\Models\VillageMeeting;
use App\Services\ServiceRequestWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Services/Index', [
            'services' => Service::with(['requirements', 'procedures'])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'externalLinks' => ExternalServiceLink::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function createRequest(Request $request): Response
    {
        return Inertia::render('Services/Apply', [
            'services' => Service::with(['requirements', 'procedures'])
                ->where('is_active', true)
                ->where('is_online_enabled', true)
                ->orderBy('sort_order')
                ->get(),
            'preselectedSlug' => $request->input('jenis'),
        ]);
    }

    public function storeRequest(Request $request, ServiceRequestWorkflowService $workflow): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'applicant_name' => ['required', 'string', 'max:120'],
            'applicant_nik' => ['required', 'digits:16'],
            'applicant_phone' => ['required', 'string', 'min:9', 'max:20'],
            'applicant_email' => ['nullable', 'email', 'max:120'],
            'applicant_address' => ['required', 'string', 'max:400'],
            'purpose' => ['required', 'string', 'max:500'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $files = [];
        foreach ($request->file('attachments', []) as $idx => $uploadedFile) {
            $files[] = [
                'label' => 'Dokumen Persyaratan #'.($idx + 1),
                'file' => $uploadedFile,
            ];
        }

        $result = $workflow->submit($service, $validated, $files);

        return back()->with('receipt', [
            'type' => 'SURAT',
            'number' => $result['request']->registration_number,
            'pin' => $result['plain_pin'],
            'service' => $service->name,
        ])->with('success', 'Permohonan surat berhasil dikirim. Catat Nomor Registrasi dan PIN Anda untuk pelacakan.');
    }

    public function trackPage(): Response
    {
        return Inertia::render('Services/Track');
    }

    public function trackLookup(Request $request, ServiceRequestWorkflowService $workflow): Response
    {
        $validated = $request->validate([
            'registration_number' => ['required', 'string', 'max:50'],
            'pin' => ['required', 'string', 'max:12'],
        ]);

        $record = $workflow->verifyTracking($validated['registration_number'], $validated['pin']);

        return Inertia::render('Services/Track', [
            'result' => $record ? [
                'registration_number' => $record->registration_number,
                'service_name' => $record->service->name,
                'applicant_name' => $record->applicant_name,
                'status' => $record->status,
                'operator_notes' => $record->operator_notes,
                'official_letter_number' => $record->official_letter_number,
                'can_download_letter' => $record->status === 'selesai' && (bool) $record->generated_letter_path,
                'created_at' => $record->created_at?->format('d M Y H:i'),
                'histories' => $record->statusHistories,
            ] : null,
            'trackError' => $record ? null : 'Nomor registrasi atau PIN verifikasi tidak sesuai.',
            'lookupInput' => $validated,
        ]);
    }

    public function downloadApprovedLetter(Request $request, ServiceRequestWorkflowService $workflow): StreamedResponse|RedirectResponse
    {
        $validated = $request->validate([
            'registration_number' => ['required', 'string', 'max:50'],
            'pin' => ['required', 'string', 'max:12'],
        ]);

        $record = $workflow->verifyTracking($validated['registration_number'], $validated['pin']);
        if (! $record || $record->status !== 'selesai' || ! $record->generated_letter_path || ! Storage::disk('private')->exists($record->generated_letter_path)) {
            return back()->with('error', 'Surat belum disahkan atau file belum tersedia.');
        }

        return Storage::disk('private')->download($record->generated_letter_path, $record->registration_number.'.pdf');
    }

    public function complaints(): Response
    {
        return Inertia::render('Services/Complaints');
    }

    public function storeComplaint(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:3000'],
            'location' => ['nullable', 'string', 'max:200'],
            'is_anonymous' => ['boolean'],
            'reporter_name' => ['nullable', 'string', 'max:120'],
            'reporter_contact' => ['nullable', 'string', 'max:80'],
            'evidence' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $pin = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $ticket = sprintf('ADU-%s-%s', now()->format('Ymd'), strtoupper(Str::random(4)));

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('complaints/'.$ticket, 'private');
        }

        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);

        $complaint = Complaint::create([
            'ticket_number' => $ticket,
            'tracking_pin_hash' => Hash::make($pin),
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'] ?? null,
            'evidence_file_path' => $evidencePath,
            'evidence_disk' => 'private',
            'reporter_name' => $isAnonymous ? 'Anonim (Identitas Dirahasiakan)' : ($validated['reporter_name'] ?? 'Warga Desa Kamiri'),
            'reporter_contact_encrypted' => $validated['reporter_contact'] ?? null,
            'is_anonymous' => $isAnonymous,
            'status' => 'diterima',
        ]);

        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'status_snapshot' => 'diterima',
            'response_text' => 'Laporan pengaduan masyarakat telah diterima oleh sistem Pemerintah Desa Kamiri.',
            'is_public_to_reporter' => true,
            'responded_at' => now(),
        ]);

        return back()->with('receipt', [
            'type' => 'PENGADUAN',
            'number' => $ticket,
            'pin' => $pin,
        ])->with('success', 'Pengaduan berhasil dikirim. Simpan Nomor Tiket dan PIN Anda.');
    }

    public function trackComplaint(Request $request): Response
    {
        $validated = $request->validate([
            'ticket_number' => ['required', 'string', 'max:50'],
            'pin' => ['required', 'string', 'max:12'],
        ]);

        $complaint = Complaint::with(['responses' => fn ($q) => $q->where('is_public_to_reporter', true)])
            ->where('ticket_number', trim($validated['ticket_number']))
            ->first();

        $matched = ($complaint && Hash::check(trim($validated['pin']), $complaint->tracking_pin_hash)) ? $complaint : null;

        return Inertia::render('Services/Complaints', [
            'trackedComplaint' => $matched ? [
                'ticket_number' => $matched->ticket_number,
                'category' => $matched->category,
                'title' => $matched->title,
                'status' => $matched->status,
                'created_at' => $matched->created_at?->format('d M Y H:i'),
                'responses' => $matched->responses,
            ] : null,
            'trackError' => $matched ? null : 'Nomor tiket atau PIN verifikasi tidak cocok.',
        ]);
    }

    public function participation(): Response
    {
        return Inertia::render('Services/Participation', [
            'aspirations' => CitizenAspiration::where('moderation_status', 'approved')
                ->orderByDesc('created_at')
                ->take(12)
                ->get(['id', 'sender_name', 'hamlet', 'type', 'title', 'content', 'proposed_location', 'admin_response', 'created_at', 'is_demo']),
            'surveys' => PublicSurvey::with(['questions.answers'])->where('is_active', true)->get(),
            'meetings' => VillageMeeting::with('documents')->orderByDesc('meeting_date')->get(),
        ]);
    }

    public function storeAspiration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'hamlet' => ['nullable', 'string', 'max:80'],
            'contact' => ['nullable', 'string', 'max:80'],
            'type' => ['required', 'in:aspirasi,usulan_pembangunan'],
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'max:2500'],
            'proposed_location' => ['nullable', 'string', 'max:200'],
        ]);

        CitizenAspiration::create([
            'sender_name' => $validated['sender_name'],
            'hamlet' => $validated['hamlet'] ?? null,
            'contact_encrypted' => $validated['contact'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'proposed_location' => $validated['proposed_location'] ?? null,
            'moderation_status' => 'pending',
            'is_demo' => false,
        ]);

        return back()->with('success', 'Aspirasi Anda telah diterima dan akan ditayangkan setelah dimoderasi Admin Desa.');
    }

    public function submitSurvey(Request $request, PublicSurvey $survey): RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'string', 'max:500'],
        ]);

        $token = hash('sha256', ($request->ip() ?? 'guest').'|'.$survey->id.'|'.session()->getId());

        foreach ($survey->questions as $question) {
            if (isset($validated['answers'][$question->id])) {
                SurveyAnswer::updateOrCreate(
                    ['survey_question_id' => $question->id, 'respondent_token' => $token],
                    ['answer_value' => $validated['answers'][$question->id]]
                );
            }
        }

        return back()->with('success', 'Terima kasih, partisipasi survei Anda telah tercatat.');
    }

    public function registerMeeting(Request $request, VillageMeeting $meeting): RedirectResponse
    {
        if (! $meeting->registration_open) {
            return back()->with('error', 'Pendaftaran peserta untuk musyawarah ini sudah ditutup.');
        }

        $validated = $request->validate([
            'participant_name' => ['required', 'string', 'max:120'],
            'hamlet' => ['nullable', 'string', 'max:80'],
            'institution_or_role' => ['nullable', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:80'],
        ]);

        MeetingParticipant::create([
            'village_meeting_id' => $meeting->id,
            'participant_name' => $validated['participant_name'],
            'hamlet' => $validated['hamlet'] ?? null,
            'institution_or_role' => $validated['institution_or_role'] ?? 'Warga Desa',
            'contact_encrypted' => $validated['contact'],
            'attendance_status' => 'terdaftar',
        ]);

        return back()->with('success', 'Pendaftaran peserta musyawarah desa berhasil dicatat.');
    }

    public function contact(): Response
    {
        return Inertia::render('Services/Contact', [
            'villageInfo' => Village::first(),
            'externalLinks' => ExternalServiceLink::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }
}
