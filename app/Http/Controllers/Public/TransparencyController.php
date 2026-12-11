<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\BudgetDocument;
use App\Models\DevelopmentProject;
use App\Models\PlanningDocument;
use App\Models\PpidDocument;
use App\Models\PpidRequest;
use App\Models\PpidRequestHistory;
use App\Models\PublicInformationCategory;
use App\Models\WebsiteSetting;
use App\Services\BudgetCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransparencyController extends Controller
{
    public function apbdes(Request $request, BudgetCalculationService $budgetService): Response
    {
        $years = Budget::orderByDesc('fiscal_year')->pluck('fiscal_year')->values();
        $selectedYear = (int) $request->input('year', $years->first() ?? 2026);

        return Inertia::render('Transparency/Apbdes', [
            'availableYears' => $years,
            'selectedYear' => $selectedYear,
            'summary' => $budgetService->getSummaryForYear($selectedYear),
            'yearlyComparison' => $budgetService->getYearlyComparison(),
        ]);
    }

    public function planning(Request $request): Response
    {
        $type = $request->input('type');
        $query = PlanningDocument::where('is_published', true)->orderByDesc('year');
        if ($type) {
            $query->where('document_type', $type);
        }

        return Inertia::render('Transparency/Planning', [
            'documents' => $query->get(),
            'activeType' => $type,
        ]);
    }

    public function downloadPlanning(PlanningDocument $document): StreamedResponse|RedirectResponse
    {
        if (! $document->file_path || ! Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Berkas PDF resmi belum diunggah oleh admin.');
        }
        $document->increment('download_count');

        return Storage::disk('public')->download($document->file_path, Str::slug($document->title).'.pdf');
    }

    public function downloadBudgetDocument(BudgetDocument $document): StreamedResponse|RedirectResponse
    {
        if (! $document->file_path || ! Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Berkas PDF APBDes belum diunggah oleh admin.');
        }
        $document->increment('download_count');

        return Storage::disk('public')->download($document->file_path, Str::slug($document->title).'.pdf');
    }

    public function development(): Response
    {
        return Inertia::render('Transparency/Development', [
            'projects' => DevelopmentProject::with(['photos', 'progressLogs', 'documents'])
                ->orderByDesc('execution_year')
                ->get(),
        ]);
    }

    public function ppid(): Response
    {
        $categories = PublicInformationCategory::with(['documents' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Transparency/Ppid', [
            'ppidProfile' => WebsiteSetting::where('key', 'ppid_profile')->value('value'),
            'categories' => $categories,
        ]);
    }

    public function submitPpidRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'request_type' => ['required', 'in:permohonan,keberatan'],
            'applicant_name' => ['required', 'string', 'max:120'],
            'applicant_contact' => ['required', 'string', 'max:80'],
            'applicant_email' => ['nullable', 'email', 'max:120'],
            'information_requested' => ['required', 'string', 'max:2000'],
            'purpose' => ['required', 'string', 'max:1000'],
            'delivery_method' => ['required', 'string', 'max:60'],
        ]);

        $pin = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $number = sprintf('PPID-%s-%s', now()->format('Ymd'), strtoupper(Str::random(4)));

        $ppidRequest = PpidRequest::create([
            'request_number' => $number,
            'tracking_pin_hash' => Hash::make($pin),
            'request_type' => $validated['request_type'],
            'applicant_name' => $validated['applicant_name'],
            'applicant_contact_encrypted' => $validated['applicant_contact'],
            'applicant_email' => $validated['applicant_email'] ?? null,
            'information_requested' => $validated['information_requested'],
            'purpose' => $validated['purpose'],
            'delivery_method' => $validated['delivery_method'],
            'status' => 'menunggu',
        ]);

        PpidRequestHistory::create([
            'ppid_request_id' => $ppidRequest->id,
            'status' => 'menunggu',
            'note' => 'Pengajuan '.$validated['request_type'].' informasi publik diterima sistem.',
            'recorded_at' => now(),
        ]);

        return back()->with('receipt', [
            'type' => 'PPID',
            'number' => $number,
            'pin' => $pin,
        ])->with('success', 'Permohonan PPID berhasil dikirim. Simpan Nomor Permohonan dan PIN Anda.');
    }

    public function trackPpidRequest(Request $request): Response
    {
        $validated = $request->validate([
            'request_number' => ['required', 'string', 'max:50'],
            'pin' => ['required', 'string', 'max:12'],
        ]);

        $record = PpidRequest::with('histories')
            ->where('request_number', trim($validated['request_number']))
            ->first();

        $matched = ($record && Hash::check(trim($validated['pin']), $record->tracking_pin_hash)) ? $record : null;

        return Inertia::render('Transparency/Ppid', [
            'ppidProfile' => WebsiteSetting::where('key', 'ppid_profile')->value('value'),
            'categories' => PublicInformationCategory::with(['documents' => fn ($q) => $q->where('is_published', true)])->orderBy('sort_order')->get(),
            'trackedPpid' => $matched ? [
                'request_number' => $matched->request_number,
                'request_type' => $matched->request_type,
                'status' => $matched->status,
                'decision_notes' => $matched->decision_notes,
                'histories' => $matched->histories,
            ] : null,
            'trackError' => $matched ? null : 'Nomor permohonan atau PIN verifikasi tidak cocok.',
        ]);
    }

    public function downloadPpidDocument(PpidDocument $document): StreamedResponse|RedirectResponse
    {
        if (! $document->file_path || ! Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Berkas PDF PPID belum diunggah oleh admin.');
        }
        $document->increment('download_count');

        return Storage::disk('public')->download($document->file_path, Str::slug($document->title).'.pdf');
    }
}
