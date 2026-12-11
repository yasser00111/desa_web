<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\ServiceStatusHistory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServiceRequestWorkflowTest extends TestCase
{
    private function makeService(): Service
    {
        return Service::create([
            'name' => 'Surat Keterangan Domisili',
            'slug' => 'surat-keterangan-domisili',
            'code' => 'SKD',
            'category' => 'Administrasi Kependudukan',
            'summary' => 'Surat keterangan tempat tinggal warga Desa Kamiri.',
            'official_fee' => 'Gratis (Rp 0)',
            'estimated_duration' => '1 Hari Kerja',
            'is_online_enabled' => true,
            'is_active' => true,
        ]);
    }

    public function test_citizen_can_submit_a_service_request_and_track_it(): void
    {
        Storage::fake('private');

        $service = $this->makeService();
        $attachment = UploadedFile::fake()->create('ktp.pdf', 24, 'application/pdf');

        $response = $this->post('/layanan/ajukan', [
            'service_id' => $service->id,
            'applicant_name' => 'Warga Demo',
            'applicant_nik' => '7373010101010001',
            'applicant_phone' => '081234567890',
            'applicant_email' => 'warga@example.com',
            'applicant_address' => 'Dusun Kamiri, Desa Kamiri',
            'purpose' => 'Mengurus surat keterangan domisili.',
            'attachments' => [$attachment],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('receipt');

        /** @var array{number: string, pin: string} $receipt */
        $receipt = session('receipt');

        $request = ServiceRequest::firstOrFail();

        $this->assertSame($receipt['number'], $request->registration_number);
        $this->assertSame('menunggu', $request->status);
        $this->assertSame('Warga Demo', $request->applicant_name);
        $this->assertSame('7373010101010001', $request->applicant_nik_encrypted);
        $this->assertSame('081234567890', $request->applicant_phone_encrypted);

        // NIK dan nomor telepon tidak boleh tersimpan sebagai plaintext.
        $rawNik = DB::table('service_requests')->where('id', $request->id)->value('applicant_nik_encrypted');
        $this->assertNotSame('7373010101010001', $rawNik);

        // Field sensitif harus disembunyikan saat model diserialisasi.
        $this->assertArrayNotHasKey('applicant_nik_encrypted', $request->toArray());
        $this->assertArrayNotHasKey('applicant_phone_encrypted', $request->toArray());
        $this->assertArrayNotHasKey('tracking_pin_hash', $request->toArray());

        // Berkas persyaratan hanya boleh disimpan pada disk privat.
        $file = $request->files()->firstOrFail();
        $this->assertSame('private', $file->storage_disk);
        Storage::disk('private')->assertExists($file->file_path);

        $this->assertSame(1, ServiceStatusHistory::where('service_request_id', $request->id)->count());

        // Pelacakan dengan PIN yang benar.
        $this->post('/layanan/lacak', [
            'registration_number' => $receipt['number'],
            'pin' => $receipt['pin'],
        ])->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Services/Track')
            ->where('result.registration_number', $receipt['number'])
            ->where('result.status', 'menunggu')
            ->where('trackError', null));

        // Pelacakan dengan PIN yang salah tidak boleh membocorkan data.
        $this->post('/layanan/lacak', [
            'registration_number' => $receipt['number'],
            'pin' => '000000',
        ])->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('result', null)
            ->where('trackError', 'Nomor registrasi atau PIN verifikasi tidak sesuai.'));
    }

    public function test_service_request_validation_rejects_invalid_nik(): void
    {
        $service = $this->makeService();

        $this->post('/layanan/ajukan', [
            'service_id' => $service->id,
            'applicant_name' => 'Warga Demo',
            'applicant_nik' => '123',
            'applicant_phone' => '081234567890',
            'applicant_address' => 'Dusun Kamiri',
            'purpose' => 'Uji validasi.',
        ])->assertSessionHasErrors('applicant_nik');

        $this->assertDatabaseCount('service_requests', 0);
    }
}
