<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\ChatbotConversation;
use App\Models\ChatbotFaq;
use App\Models\ChatbotKnowledge;
use App\Models\ChatbotMessage;
use App\Models\News;
use App\Models\Potential;
use App\Models\Service;
use App\Models\Village;
use Illuminate\Support\Str;

class ChatbotService
{
    public function answer(string $query, string $sessionToken, ?string $ip = null): array
    {
        $cleanQuery = trim($query);
        $lowerQuery = Str::lower($cleanQuery);

        $conversation = ChatbotConversation::firstOrCreate(
            ['session_token' => $sessionToken],
            ['visitor_ip' => $ip, 'started_at' => now(), 'last_message_at' => now()]
        );

        ChatbotMessage::create([
            'chatbot_conversation_id' => $conversation->id,
            'sender' => 'user',
            'message' => $cleanQuery,
            'matched_official_source' => true,
        ]);

        $references = [];
        $answerParts = [];
        $matched = false;

        // 1. Cek Knowledge Base resmi di database
        $knowledgeItems = ChatbotKnowledge::where('is_active', true)->get();
        foreach ($knowledgeItems as $item) {
            $keywords = array_filter(array_map('trim', explode(',', Str::lower($item->keywords))));
            foreach ($keywords as $kw) {
                if ($kw !== '' && str_contains($lowerQuery, $kw)) {
                    $answerParts[] = $item->answer;
                    if ($item->related_url) {
                        $references[] = [
                            'title' => $item->topic,
                            'url' => $item->related_url,
                            'source' => $item->source_reference ?? 'Basis Pengetahuan Desa Kamiri',
                        ];
                    }
                    $matched = true;
                    break;
                }
            }
        }

        // 2. Cek layanan surat publik jika menanyakan surat/syarat/layanan
        if (preg_match('/surat|domisili|usaha|skck|sktm|tidak mampu|kelahiran|kematian|nikah|pindah|waris|layanan|syarat/i', $lowerQuery)) {
            $services = Service::with('requirements')
                ->where('is_active', true)
                ->get()
                ->filter(function (Service $service) use ($lowerQuery) {
                    return str_contains($lowerQuery, Str::lower($service->name))
                        || str_contains($lowerQuery, Str::lower($service->category))
                        || str_contains($lowerQuery, 'surat')
                        || str_contains($lowerQuery, 'layanan');
                })
                ->take(3);

            if ($services->isNotEmpty()) {
                $lines = ['Berikut layanan resmi Pemerintah Desa Kamiri yang tersedia:'];
                foreach ($services as $svc) {
                    $reqs = $svc->requirements->pluck('requirement_name')->take(3)->implode(', ');
                    $lines[] = "- **{$svc->name}** (Biaya: {$svc->official_fee}, Estimasi: {$svc->estimated_duration})"
                        .($reqs ? " — Persyaratan utama: {$reqs}." : '.');
                }
                $answerParts[] = implode("\n", $lines);
                $references[] = ['title' => 'Portal Pelayanan Publik', 'url' => '/layanan', 'source' => 'Katalog Layanan Resmi'];
                $matched = true;
            }
        }

        // 3. Cek APBDes / Anggaran
        if (preg_match('/apbdes|anggaran|dana desa|realisasi|keuangan|transparansi/i', $lowerQuery)) {
            $summary = app(BudgetCalculationService::class)->getSummaryForYear(2026);
            if ($summary['hasData']) {
                $belanja = number_format($summary['totals']['belanja']['budget'], 0, ',', '.');
                $realisasi = number_format($summary['totals']['belanja']['realization'], 0, ',', '.');
                $pct = $summary['totals']['belanja']['percentage'];
                $demoNote = $summary['budget']->is_demo ? ' (Data saat ini berstatus DEMO untuk pengujian sistem).' : '';
                $answerParts[] = "Ringkasan APBDes Tahun 2026 Desa Kamiri{$demoNote}: Total Belanja Rp {$belanja} dengan realisasi Rp {$realisasi} ({$pct}%).";
            } else {
                $answerParts[] = 'Data APBDes Tahun 2026 sedang disiapkan oleh Pemerintah Desa Kamiri.';
            }
            $references[] = ['title' => 'Transparansi APBDes 2026', 'url' => '/transparansi/apbdes', 'source' => 'Modul Transparansi Desa'];
            $matched = true;
        }

        // 4. Cek Agenda / Kegiatan
        if (preg_match('/agenda|jadwal|kegiatan|musyawarah|acara/i', $lowerQuery)) {
            $agendas = Agenda::where('event_date', '>=', now()->toDateString())
                ->orderBy('event_date')
                ->take(3)
                ->get();
            if ($agendas->isNotEmpty()) {
                $lines = ['Agenda kegiatan Desa Kamiri mendatang:'];
                foreach ($agendas as $ag) {
                    $lines[] = "- **{$ag->title}** pada ".$ag->event_date->format('d M Y')." di {$ag->location}.";
                }
                $answerParts[] = implode("\n", $lines);
            } else {
                $answerParts[] = 'Belum ada agenda terjadwal terbaru dalam kalender kegiatan desa.';
            }
            $references[] = ['title' => 'Agenda & Kalender Kegiatan', 'url' => '/agenda', 'source' => 'Kalender Kegiatan Desa'];
            $matched = true;
        }

        // 5. Cek Berita terbaru
        if (preg_match('/berita|kabar|informasi terbaru|pengumuman/i', $lowerQuery)) {
            $newsList = News::where('status', 'published')->orderByDesc('published_at')->take(3)->get();
            if ($newsList->isNotEmpty()) {
                $lines = ['Berita terbaru Pemerintah Desa Kamiri:'];
                foreach ($newsList as $item) {
                    $lines[] = "- **{$item->title}**";
                    $references[] = ['title' => $item->title, 'url' => "/berita/{$item->slug}", 'source' => 'Berita Desa'];
                }
                $answerParts[] = implode("\n", $lines);
                $matched = true;
            }
        }

        // 6. Cek Potensi & Komoditas Desa
        if (preg_match('/potensi|umkm|bumdes|wisata|pertanian|perkebunan|gula merah|kemiri|cengkeh|lada|padi|madu|porang|budaya/i', $lowerQuery)) {
            $potentials = Potential::with('category')->take(4)->get();
            if ($potentials->isNotEmpty()) {
                $lines = ['Potensi unggulan Desa Kamiri meliputi:'];
                foreach ($potentials as $p) {
                    $lines[] = "- **{$p->title}** (".($p->category?->name ?? 'Potensi Desa').')';
                }
                $answerParts[] = implode("\n", $lines);
            }
            $references[] = ['title' => 'Potensi & Produk Unggulan Desa', 'url' => '/potensi', 'source' => 'Direktori Potensi Desa'];
            $matched = true;
        }

        // 7. Cek FAQ jika masih belum cocok
        if (! $matched) {
            $faq = ChatbotFaq::where('is_active', true)
                ->get()
                ->first(fn (ChatbotFaq $f) => str_contains(Str::lower($f->question), $lowerQuery) || str_contains($lowerQuery, Str::lower($f->category)));
            if ($faq) {
                $answerParts[] = $faq->answer;
                if ($faq->related_url) {
                    $references[] = ['title' => $faq->question, 'url' => $faq->related_url, 'source' => 'FAQ Resmi Desa'];
                }
                $matched = true;
            }
        }

        if (! $matched) {
            $village = Village::first();
            $contact = $village?->phone ? "Telepon {$village->phone}" : 'Kantor Pemerintah Desa Kamiri, Kec. Balusu, Kab. Barru';
            $email = $village?->email ? " atau email {$village->email}" : '';
            $answerParts[] = "Maaf, informasi spesifik untuk pertanyaan tersebut belum tersedia pada basis data resmi kami. Agar tidak menerima informasi yang keliru, silakan hubungi langsung Pemerintah Desa Kamiri ({$contact}{$email}) atau gunakan formulir Layanan & Pengaduan Online.";
            $references[] = ['title' => 'Kontak Pemerintah Desa Kamiri', 'url' => '/layanan/kontak', 'source' => 'Kontak Resmi'];
        }

        $finalAnswer = implode("\n\n", array_unique($answerParts));
        $uniqueRefs = collect($references)->unique('url')->values()->all();

        ChatbotMessage::create([
            'chatbot_conversation_id' => $conversation->id,
            'sender' => 'assistant',
            'message' => $finalAnswer,
            'references' => $uniqueRefs,
            'matched_official_source' => $matched,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return [
            'session_token' => $sessionToken,
            'answer' => $finalAnswer,
            'references' => $uniqueRefs,
            'matched_official_source' => $matched,
        ];
    }
}
