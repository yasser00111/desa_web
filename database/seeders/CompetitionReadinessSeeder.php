<?php

namespace Database\Seeders;

use App\Models\CompetitionAspect;
use App\Models\CompetitionEvaluation;
use App\Models\CompetitionIndicator;
use Illuminate\Database\Seeder;

class CompetitionReadinessSeeder extends Seeder
{
    public function run(): void
    {
        $aspects = [
            [
                'code' => 'ASPEK-1',
                'name' => 'Kualitas dan Kelengkapan Informasi Desa',
                'weight_percentage' => 15,
                'sort_order' => 1,
                'indicators' => [
                    ['code' => 'A1-01', 'name' => 'Sejarah desa', 'auto' => 'village_history', 'ext' => false, 'guide' => 'Lengkapi naskah sejarah dan asal-usul Desa Kamiri yang terverifikasi.'],
                    ['code' => 'A1-02', 'name' => 'Peta dan batas wilayah', 'auto' => 'boundaries_map', 'ext' => false, 'guide' => 'Verifikasi 4 batas wilayah resmi dan poligon peta batas Desa Kamiri.'],
                    ['code' => 'A1-03', 'name' => 'Visi dan misi', 'auto' => 'vision_mission', 'ext' => false, 'guide' => 'Masukkan Visi & Misi Kepala Desa Kamiri periode berjalan (non-demo).'],
                    ['code' => 'A1-04', 'name' => 'Struktur organisasi', 'auto' => 'org_structure', 'ext' => false, 'guide' => 'Lengkapi bagan struktur organisasi Pemerintah Desa dan BPD.'],
                    ['code' => 'A1-05', 'name' => 'Aparatur desa', 'auto' => 'officials', 'ext' => false, 'guide' => 'Isi data aparatur resmi Desa Kamiri beserta foto resmi (NIP/NIK disembunyikan).'],
                    ['code' => 'A1-06', 'name' => 'Statistik desa', 'auto' => 'statistics', 'ext' => false, 'guide' => 'Unggah data statistik kependudukan, pendidikan, pekerjaan, dan kesehatan resmi.'],
                    ['code' => 'A1-07', 'name' => 'BUMDesa dan Indeks Desa', 'auto' => 'bumdes_index', 'ext' => false, 'guide' => 'Perbarui profil BUMDesa dan nilai Indeks Desa Membangun (IDM) resmi.'],
                    ['code' => 'A1-08', 'name' => 'Potensi unggulan', 'auto' => 'potentials', 'ext' => false, 'guide' => 'Tambahkan data aktual komoditas unggulan Desa Kamiri beserta foto asli.'],
                    ['code' => 'A1-09', 'name' => 'Pembangunan', 'auto' => 'development', 'ext' => false, 'guide' => 'Lengkapi daftar proyek pembangunan beserta foto before-after asli.'],
                    ['code' => 'A1-10', 'name' => 'Layanan publik', 'auto' => 'services', 'ext' => false, 'guide' => 'Pastikan minimal 5 jenis layanan administrasi publik aktif dengan SOP resmi.'],
                    ['code' => 'A1-11', 'name' => 'Berita dan agenda', 'auto' => 'news_agenda', 'ext' => false, 'guide' => 'Publikasikan berita resmi dan agenda kegiatan Desa Kamiri terkini.'],
                ],
            ],
            [
                'code' => 'ASPEK-2',
                'name' => 'Transparansi Publik dan Jaga Desa',
                'weight_percentage' => 15,
                'sort_order' => 2,
                'indicators' => [
                    ['code' => 'A2-01', 'name' => 'APBDes 2026', 'auto' => 'apbdes_2026', 'ext' => false, 'guide' => 'Input rincian APBDes Tahun Anggaran 2026 resmi sesuai Perdes.'],
                    ['code' => 'A2-02', 'name' => 'Realisasi APBDes 2026', 'auto' => 'realization_2026', 'ext' => false, 'guide' => 'Input transaksi realisasi APBDes 2026 terbaru.'],
                    ['code' => 'A2-03', 'name' => 'RPJM Desa', 'auto' => 'rpjm', 'ext' => false, 'guide' => 'Unggah dokumen PDF resmi RPJM Desa Kamiri.'],
                    ['code' => 'A2-04', 'name' => 'RKP Desa 2026', 'auto' => 'rkp_2026', 'ext' => false, 'guide' => 'Unggah dokumen PDF resmi RKP Desa Tahun 2026.'],
                    ['code' => 'A2-05', 'name' => 'Program pembangunan', 'auto' => 'development', 'ext' => false, 'guide' => 'Sinkronkan program pembangunan dengan RKP Desa 2026.'],
                    ['code' => 'A2-06', 'name' => 'Laporan kinerja', 'auto' => 'performance_report', 'ext' => false, 'guide' => 'Unggah dokumen LKPJ/LKPPD resmi Desa Kamiri.'],
                    ['code' => 'A2-07', 'name' => 'Transparansi Dana Desa', 'auto' => 'dana_desa', 'ext' => false, 'guide' => 'Pastikan sumber dana Dana Desa & ADD tercatat rinci dan akurat.'],
                    ['code' => 'A2-08', 'name' => 'PPID', 'auto' => 'ppid', 'ext' => false, 'guide' => 'Lengkapi daftar informasi publik PPID (berkala, setiap saat, serta-merta).'],
                ],
            ],
            [
                'code' => 'ASPEK-3',
                'name' => 'Pelayanan Publik Digital',
                'weight_percentage' => 15,
                'sort_order' => 3,
                'indicators' => [
                    ['code' => 'A3-01', 'name' => 'Persyaratan', 'auto' => 'service_requirements', 'ext' => false, 'guide' => 'Verifikasi persyaratan lengkap pada seluruh layanan surat.'],
                    ['code' => 'A3-02', 'name' => 'SOP', 'auto' => 'service_sop', 'ext' => false, 'guide' => 'Pastikan prosedur langkah demi langkah sesuai SOP resmi desa.'],
                    ['code' => 'A3-03', 'name' => 'Waktu dan biaya', 'auto' => 'service_fee_time', 'ext' => false, 'guide' => 'Sesuaikan tarif (Rp 0 / resmi) dan estimasi waktu sesuai Perdes Pelayanan.'],
                    ['code' => 'A3-04', 'name' => 'Formulir online', 'auto' => 'service_online_form', 'ext' => false, 'guide' => 'Uji alur pengajuan surat online dan unggah dokumen privat.'],
                    ['code' => 'A3-05', 'name' => 'Pengaduan', 'auto' => 'complaints', 'ext' => false, 'guide' => 'Pastikan formulir pengaduan bertiket dan pelacakan berfungsi.'],
                    ['code' => 'A3-06', 'name' => 'Kontak desa', 'auto' => 'village_contact', 'ext' => false, 'guide' => 'Verifikasi nomor telepon, email, dan alamat kantor resmi Desa Kamiri.'],
                    ['code' => 'A3-07', 'name' => 'Status permohonan', 'auto' => 'service_tracking', 'ext' => false, 'guide' => 'Uji pelacakan permohonan dengan nomor registrasi + PIN verifikasi.'],
                    ['code' => 'A3-08', 'name' => 'Integrasi layanan', 'auto' => 'service_integrations', 'ext' => false, 'guide' => 'Verifikasi tautan resmi Dukcapil, BPJS, Pemkab Barru, Kec. Balusu, Kemendes, Dinsos.'],
                ],
            ],
            [
                'code' => 'ASPEK-4',
                'name' => 'Aktualitas dan Pengelolaan Konten',
                'weight_percentage' => 10,
                'sort_order' => 4,
                'indicators' => [
                    ['code' => 'A4-01', 'name' => 'Frekuensi pembaruan', 'auto' => 'news_actual', 'ext' => true, 'guide' => 'Lakukan audit eksternal konsistensi pembaruan berita mingguan oleh tim redaksi.'],
                    ['code' => 'A4-02', 'name' => 'Berita aktual', 'auto' => 'news_actual', 'ext' => false, 'guide' => 'Publikasikan berita resmi kegiatan Desa Kamiri terbaru.'],
                    ['code' => 'A4-03', 'name' => 'Agenda tahunan', 'auto' => 'annual_agenda', 'ext' => false, 'guide' => 'Lengkapi jadwal agenda tahunan pemerintahan dan kemasyarakatan desa.'],
                    ['code' => 'A4-04', 'name' => 'Foto dan video', 'auto' => 'photo_video', 'ext' => false, 'guide' => 'Unggah foto asli kegiatan Desa Kamiri dan dokumentasi video.'],
                    ['code' => 'A4-05', 'name' => 'Kalender kegiatan', 'auto' => 'activity_calendar', 'ext' => false, 'guide' => 'Pastikan kalender kegiatan bulanan menampilkan agenda aktif.'],
                    ['code' => 'A4-06', 'name' => 'Kualitas penulisan', 'auto' => null, 'ext' => true, 'guide' => 'Review kaidah PUEBI dan keakuratan jurnalistik oleh Tim Redaksi.'],
                ],
            ],
            [
                'code' => 'ASPEK-5',
                'name' => 'User Experience dan Kemudahan Akses',
                'weight_percentage' => 10,
                'sort_order' => 5,
                'indicators' => [
                    ['code' => 'A5-01', 'name' => 'Navigasi', 'auto' => null, 'ext' => true, 'guide' => 'Uji navigasi desktop & mobile lintas seluruh menu sitemap.'],
                    ['code' => 'A5-02', 'name' => 'Struktur halaman', 'auto' => null, 'ext' => true, 'guide' => 'Periksa hierarki heading dan breadcrumb di seluruh halaman.'],
                    ['code' => 'A5-03', 'name' => 'Pencarian', 'auto' => null, 'ext' => true, 'guide' => 'Uji fitur pencarian global pada header website.'],
                    ['code' => 'A5-04', 'name' => 'Kecepatan', 'auto' => null, 'ext' => true, 'guide' => 'Uji eksternal dengan Google PageSpeed Insights / Lighthouse (target >= 90).'],
                    ['code' => 'A5-05', 'name' => 'Responsivitas', 'auto' => null, 'ext' => true, 'guide' => 'Uji tampilan pada viewport smartphone, tablet, laptop, dan desktop.'],
                    ['code' => 'A5-06', 'name' => 'Tautan aktif', 'auto' => null, 'ext' => true, 'guide' => 'Jalankan link checker untuk memastikan tidak ada tautan mati (404).'],
                    ['code' => 'A5-07', 'name' => 'Keterbacaan', 'auto' => null, 'ext' => true, 'guide' => 'Verifikasi kontras warna teks WCAG dan ukuran font di perangkat mobile.'],
                ],
            ],
            [
                'code' => 'ASPEK-6',
                'name' => 'Inovasi dan Kreativitas Digital',
                'weight_percentage' => 10,
                'sort_order' => 6,
                'indicators' => [
                    ['code' => 'A6-01', 'name' => 'Dashboard grafik', 'auto' => 'charts_dashboard', 'ext' => false, 'guide' => 'Pastikan grafik statistik dan APBDes tampil interaktif dari database.'],
                    ['code' => 'A6-02', 'name' => 'Peta spasial', 'auto' => 'spatial_map', 'ext' => false, 'guide' => 'Verifikasi koordinat lokasi fasilitas, UMKM, dan batas wilayah di Leaflet OSM.'],
                    ['code' => 'A6-03', 'name' => 'Multimedia', 'auto' => 'photo_video', 'ext' => false, 'guide' => 'Lengkapi galeri foto asli desa dan integrasi video kegiatan.'],
                    ['code' => 'A6-04', 'name' => 'Integrasi platform', 'auto' => 'service_integrations', 'ext' => false, 'guide' => 'Verifikasi integrasi tautan WhatsApp UMKM dan layanan instansi publik.'],
                    ['code' => 'A6-05', 'name' => 'Chatbot', 'auto' => 'chatbot', 'ext' => false, 'guide' => 'Perkaya basis pengetahuan Asisten Digital Desa Kamiri.'],
                ],
            ],
            [
                'code' => 'ASPEK-7',
                'name' => 'Partisipasi dan Pemberdayaan',
                'weight_percentage' => 10,
                'sort_order' => 7,
                'indicators' => [
                    ['code' => 'A7-01', 'name' => 'UMKM dan BUMDesa', 'auto' => 'umkm_bumdes', 'ext' => false, 'guide' => 'Lengkapi direktori UMKM asli Kamiri dan unit usaha BUMDesa.'],
                    ['code' => 'A7-02', 'name' => 'Wisata', 'auto' => 'tourism', 'ext' => false, 'guide' => 'Tambahkan profil destinasi wisata lokal Desa Kamiri beserta foto resmi.'],
                    ['code' => 'A7-03', 'name' => 'Pertanian', 'auto' => 'potentials', 'ext' => false, 'guide' => 'Input data kelompok tani dan komoditas pertanian/perkebunan aktual.'],
                    ['code' => 'A7-04', 'name' => 'Pemuda dan perempuan', 'auto' => 'youth_women', 'ext' => false, 'guide' => 'Lengkapi data Karang Taruna, PKK, dan kelompok pemberdayaan masyarakat.'],
                    ['code' => 'A7-05', 'name' => 'Ruang partisipasi warga', 'auto' => 'citizen_participation', 'ext' => false, 'guide' => 'Aktifkan aspirasi warga termoderasi, survei, polling, dan pendaftaran musyawarah.'],
                ],
            ],
            [
                'code' => 'ASPEK-8',
                'name' => 'Aksesibilitas, Keamanan dan Kepatuhan',
                'weight_percentage' => 15,
                'sort_order' => 8,
                'indicators' => [
                    ['code' => 'A8-01', 'name' => 'HTTPS', 'auto' => null, 'ext' => true, 'guide' => 'Verifikasi sertifikat SSL/TLS aktif pada domain produksi (HTTPS enforced).'],
                    ['code' => 'A8-02', 'name' => 'Bebas iklan dan spam', 'auto' => null, 'ext' => true, 'guide' => 'Pastikan website pemerintah desa bebas iklan pihak ketiga dan spam.'],
                    ['code' => 'A8-03', 'name' => 'Identitas pengelola', 'auto' => 'manager_identity', 'ext' => false, 'guide' => 'Tampilkan Tim Redaksi & Pengelola Website secara transparan.'],
                    ['code' => 'A8-04', 'name' => 'Perlindungan data pribadi', 'auto' => 'privacy_protection', 'ext' => false, 'guide' => 'Pastikan kebijakan privasi tersedia dan tidak ada NIK/KK/HP pribadi terekspos.'],
                    ['code' => 'A8-05', 'name' => 'Perangkat lunak terbarui', 'auto' => null, 'ext' => true, 'guide' => 'Audit dependensi Composer/NPM dan patch keamanan server sebelum penilaian.'],
                    ['code' => 'A8-06', 'name' => 'MFA dan backup', 'auto' => 'mfa_backup', 'ext' => true, 'guide' => 'Aktifkan MFA/2FA untuk seluruh akun admin dan jadwalkan backup otomatis harian.'],
                ],
            ],
        ];

        foreach ($aspects as $aspectData) {
            $indicators = $aspectData['indicators'];
            unset($aspectData['indicators']);

            $aspect = CompetitionAspect::updateOrCreate(
                ['code' => $aspectData['code']],
                $aspectData
            );

            foreach ($indicators as $idx => $ind) {
                $indicator = CompetitionIndicator::updateOrCreate(
                    ['code' => $ind['code']],
                    [
                        'competition_aspect_id' => $aspect->id,
                        'name' => $ind['name'],
                        'requires_external_verification' => $ind['ext'],
                        'auto_check_key' => $ind['auto'],
                        'verification_guidance' => $ind['guide'],
                        'sort_order' => $idx + 1,
                    ]
                );

                CompetitionEvaluation::firstOrCreate(
                    ['competition_indicator_id' => $indicator->id],
                    [
                        'status' => $ind['ext'] ? 'perlu_verifikasi' : 'belum_lengkap',
                        'external_verified' => false,
                        'recommendation' => $ind['guide'],
                        'last_checked_at' => now(),
                    ]
                );
            }
        }
    }
}
