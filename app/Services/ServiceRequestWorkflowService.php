<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use App\Models\ServiceStatusHistory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ServiceRequestWorkflowService
{
    public const STATUS_LABELS = [
        'menunggu' => 'Menunggu',
        'diverifikasi' => 'Diverifikasi',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'diproses' => 'Diproses',
        'disetujui' => 'Disetujui',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array{label: string, file: UploadedFile}>  $attachments
     * @return array{request: ServiceRequest, plain_pin: string}
     */
    public function submit(Service $service, array $data, array $attachments = []): array
    {
        $plainPin = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $regNumber = sprintf('KMR-%s-%s', now()->format('Ymd'), strtoupper(Str::random(5)));

        $request = DB::transaction(function () use ($service, $data, $attachments, $plainPin, $regNumber) {
            $serviceRequest = ServiceRequest::create([
                'service_id' => $service->id,
                'registration_number' => $regNumber,
                'tracking_pin_hash' => Hash::make($plainPin),
                'applicant_name' => $data['applicant_name'],
                'applicant_nik_encrypted' => $data['applicant_nik'],
                'applicant_phone_encrypted' => $data['applicant_phone'],
                'applicant_email' => $data['applicant_email'] ?? null,
                'applicant_address' => $data['applicant_address'],
                'purpose' => $data['purpose'] ?? null,
                'form_payload' => $data['form_payload'] ?? [],
                'status' => 'menunggu',
            ]);

            foreach ($attachments as $attachment) {
                $file = $attachment['file'];
                $path = $file->store('service-requests/'.$serviceRequest->id, 'private');

                ServiceRequestFile::create([
                    'service_request_id' => $serviceRequest->id,
                    'document_label' => $attachment['label'],
                    'original_filename' => $file->getClientOriginalName(),
                    'storage_disk' => 'private',
                    'file_path' => $path,
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }

            ServiceStatusHistory::create([
                'service_request_id' => $serviceRequest->id,
                'status' => 'menunggu',
                'note' => 'Permohonan surat berhasil dikirim oleh pemohon melalui portal online.',
                'changed_at' => now(),
            ]);

            return $serviceRequest;
        });

        return [
            'request' => $request,
            'plain_pin' => $plainPin,
        ];
    }

    public function transitionStatus(
        ServiceRequest $serviceRequest,
        string $newStatus,
        ?User $actor = null,
        ?string $note = null,
        ?string $officialLetterNumber = null,
    ): ServiceRequest {
        if (! array_key_exists($newStatus, self::STATUS_LABELS)) {
            throw new \InvalidArgumentException("Status permohonan tidak valid: {$newStatus}");
        }

        return DB::transaction(function () use ($serviceRequest, $newStatus, $actor, $note, $officialLetterNumber) {
            $updates = ['status' => $newStatus];

            if ($note !== null) {
                $updates['operator_notes'] = $note;
            }
            if ($newStatus === 'diverifikasi' && $actor) {
                $updates['verified_by'] = $actor->id;
                $updates['verified_at'] = now();
            }
            if ($newStatus === 'disetujui' && $actor) {
                $updates['approved_by'] = $actor->id;
                $updates['approved_at'] = now();
            }
            if ($newStatus === 'selesai') {
                $updates['completed_at'] = now();
            }
            if ($officialLetterNumber) {
                $updates['official_letter_number'] = $officialLetterNumber;
            }

            $serviceRequest->update($updates);

            ServiceStatusHistory::create([
                'service_request_id' => $serviceRequest->id,
                'status' => $newStatus,
                'note' => $note ?: 'Status diperbarui menjadi '.self::STATUS_LABELS[$newStatus],
                'changed_by' => $actor?->id,
                'changed_at' => now(),
            ]);

            return $serviceRequest->fresh(['service', 'statusHistories']);
        });
    }

    public function verifyTracking(string $registrationNumber, string $pin): ?ServiceRequest
    {
        $request = ServiceRequest::with(['service', 'statusHistories'])
            ->where('registration_number', trim($registrationNumber))
            ->first();

        if (! $request || ! Hash::check(trim($pin), $request->tracking_pin_hash)) {
            return null;
        }

        return $request;
    }
}
