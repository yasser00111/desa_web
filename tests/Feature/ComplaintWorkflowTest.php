<?php

namespace Tests\Feature;

use App\Models\Complaint;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ComplaintWorkflowTest extends TestCase
{
    public function test_citizen_can_submit_an_anonymous_complaint_and_track_it(): void
    {
        $response = $this->post('/layanan/pengaduan', [
            'category' => 'Infrastruktur',
            'title' => 'Lampu jalan mati',
            'description' => 'Lampu penerangan jalan dusun mati sejak sepekan.',
            'location' => 'Dusun Kamiri',
            'is_anonymous' => true,
            'reporter_name' => 'Nama Asli Tidak Boleh Muncul',
            'reporter_contact' => '081200000000',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('receipt');

        /** @var array{number: string, pin: string} $receipt */
        $receipt = session('receipt');

        $complaint = Complaint::firstOrFail();

        $this->assertSame($receipt['number'], $complaint->ticket_number);
        $this->assertSame('diterima', $complaint->status);
        $this->assertTrue($complaint->is_anonymous);
        $this->assertSame('Anonim (Identitas Dirahasiakan)', $complaint->reporter_name);
        $this->assertSame(1, $complaint->responses()->count());

        // Kontak pelapor terenkripsi dan tidak tampil pada serialisasi.
        $rawContact = DB::table('complaints')->where('id', $complaint->id)->value('reporter_contact_encrypted');
        $this->assertNotSame('081200000000', $rawContact);
        $this->assertArrayNotHasKey('reporter_contact_encrypted', $complaint->toArray());

        $this->post('/layanan/pengaduan/lacak', [
            'ticket_number' => $receipt['number'],
            'pin' => $receipt['pin'],
        ])->assertOk()->assertSee($receipt['number']);
    }
}
