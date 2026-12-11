<?php

namespace Tests\Feature;

use App\Models\ChatbotConversation;
use App\Models\ChatbotKnowledge;
use App\Models\ChatbotMessage;
use App\Models\PpidRequest;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PpidAndAssistantTest extends TestCase
{
    public function test_citizen_can_submit_and_track_a_ppid_request(): void
    {
        $response = $this->post('/transparansi/ppid/permohonan', [
            'request_type' => 'permohonan',
            'applicant_name' => 'Warga Demo',
            'applicant_contact' => '081200000001',
            'applicant_email' => 'warga@example.com',
            'information_requested' => 'Salinan APBDes Tahun 2026.',
            'purpose' => 'Keperluan penelitian dan transparansi.',
            'delivery_method' => 'Softcopy / Unduhan',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('receipt');

        /** @var array{number: string, pin: string} $receipt */
        $receipt = session('receipt');
        $ppid = PpidRequest::firstOrFail();

        $this->assertSame($receipt['number'], $ppid->request_number);
        $this->assertSame('menunggu', $ppid->status);
        $this->assertSame(1, $ppid->histories()->count());

        $rawContact = DB::table('ppid_requests')->where('id', $ppid->id)->value('applicant_contact_encrypted');
        $this->assertNotSame('081200000001', $rawContact);
        $this->assertArrayNotHasKey('applicant_contact_encrypted', $ppid->toArray());

        $this->post('/transparansi/ppid/lacak', [
            'request_number' => $receipt['number'],
            'pin' => $receipt['pin'],
        ])->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('trackedPpid.request_number', $receipt['number'])
            ->where('trackError', null));
    }

    public function test_assistant_answers_from_official_knowledge_base(): void
    {
        ChatbotKnowledge::create([
            'topic' => 'Jam Pelayanan Desa',
            'category' => 'Pelayanan',
            'keywords' => 'jam pelayanan, jam kerja, buka',
            'answer' => 'Kantor Desa Kamiri melayani Senin sampai Jumat pukul 08.00-15.00 WITA.',
            'source_reference' => 'Peraturan Desa tentang Pelayanan',
            'related_url' => '/layanan',
            'is_active' => true,
        ]);

        $response = $this->postJson('/asisten/tanya', [
            'message' => 'Kapan jam pelayanan kantor desa?',
            'session_token' => 'test-session-token',
        ]);

        $response->assertOk()
            ->assertJsonPath('matched_official_source', true)
            ->assertJsonPath('session_token', 'test-session-token');

        $this->assertStringContainsString('Senin sampai Jumat', $response->json('answer'));

        $conversation = ChatbotConversation::where('session_token', 'test-session-token')->firstOrFail();
        $this->assertSame(2, ChatbotMessage::where('chatbot_conversation_id', $conversation->id)->count());
        $this->assertDatabaseHas('chatbot_messages', [
            'chatbot_conversation_id' => $conversation->id,
            'sender' => 'assistant',
        ]);
    }

    public function test_assistant_declines_to_fabricate_unknown_information(): void
    {
        $response = $this->postJson('/asisten/tanya', [
            'message' => 'Berapa harga saham perusahaan desa di bursa?',
        ]);

        $response->assertOk()
            ->assertJsonPath('matched_official_source', false);

        $this->assertStringContainsString('belum tersedia', $response->json('answer'));
    }
}
