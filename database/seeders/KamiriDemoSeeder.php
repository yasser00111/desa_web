<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\AgricultureCommodity;
use App\Models\AgricultureGroup;
use App\Models\Budget;
use App\Models\BudgetCategory;
use App\Models\BudgetDetail;
use App\Models\BudgetDocument;
use App\Models\BudgetFundingSource;
use App\Models\BudgetRealization;
use App\Models\Bumdes;
use App\Models\BumdesUnit;
use App\Models\ChatbotFaq;
use App\Models\ChatbotKnowledge;
use App\Models\CitizenAspiration;
use App\Models\CommunityGroup;
use App\Models\CulturalActivity;
use App\Models\DevelopmentProject;
use App\Models\ExternalServiceLink;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\MapBoundary;
use App\Models\MapCategory;
use App\Models\MapLocation;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\PlanningDocument;
use App\Models\PopulationStatistic;
use App\Models\Potential;
use App\Models\PotentialCategory;
use App\Models\PpidDocument;
use App\Models\PublicInformationCategory;
use App\Models\PublicSurvey;
use App\Models\Service;
use App\Models\ServiceProcedure;
use App\Models\ServiceRequirement;
use App\Models\SurveyQuestion;
use App\Models\Tourism;
use App\Models\Umkm;
use App\Models\UmkmProduct;
use App\Models\Village;
use App\Models\VillageBoundary;
use App\Models\VillageDataCategory;
use App\Models\VillageDataRecord;
use App\Models\VillageGroup;
use App\Models\VillageHistory;
use App\Models\VillageIndex;
use App\Models\VillageIndexIndicator;
use App\Models\VillageInstitution;
use App\Models\VillageMeeting;
use App\Models\VillageMission;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use App\Models\VillageStatistic;
use App\Models\VillageVision;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class KamiriDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Identitas Desa Kamiri
        $village = Village::firstOrCreate(
            ['name' => 'Desa Kamiri'],
            [
                'code' => '7311052004',
                'district' => 'Balusu',
                'regency' => 'Barru',
                'province' => 'Sulawesi Selatan',
                'country' => 'Indonesia',
                'office_address' => 'Kantor Desa Kamiri, Kecamatan Balusu, Kabupaten Barru, Sulawesi Selatan (Lengkapi alamat jalan resmi melalui Admin)',
                'postal_code' => '90762',
                'email' => 'pemdes@kamiri.desa.id',
                'phone' => '(0427) 000-000 [DEMO]',
                'whatsapp' => '628110000000',
                'area_hectares' => null,
                'hamlet_count' => 4,
                'latitude' => -4.3550000,
                'longitude' => 119.6350000,
                'tagline' => 'SMART VILLAGE – Desa Digital, Maju, Mandiri, Transparan, dan Berbudaya.',
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        VillageProfile::firstOrCreate(
            ['village_id' => $village->id],
            [
                'hero_title' => 'Selamat Datang di Website Resmi Pemerintah Desa Kamiri',
                'hero_subtitle' => 'SMART VILLAGE – Desa Digital, Maju, Mandiri, Transparan, dan Berbudaya',
                'hero_description' => 'Pusat informasi resmi, pelayanan publik digital terpadu, transparansi APBDes, serta promosi potensi ekonomi dan budaya lokal masyarakat Desa Kamiri, Kecamatan Balusu, Kabupaten Barru.',
                'head_name' => '[DEMO] Kepala Desa Kamiri (Diisi Admin)',
                'head_title' => 'Kepala Desa Kamiri',
                'head_greeting' => "[DEMO] Assalamu'alaikum Warahmatullahi Wabarakatuh. Salam sejahtera bagi seluruh warga Desa Kamiri, Kecamatan Balusu, Kabupaten Barru. Kehadiran portal Smart Village Desa Kamiri merupakan komitmen kami dalam mewujudkan tata kelola pemerintahan desa yang transparan, pelayanan publik yang cepat dan mudah diakses, serta promosi potensi pertanian, perkebunan, UMKM, dan budaya lokal Bugis secara berkelanjutan.",
                'about_summary' => '[DEMO] Desa Kamiri merupakan salah satu desa di Kecamatan Balusu, Kabupaten Barru, Provinsi Sulawesi Selatan yang memadukan kearifan budaya lokal Bugis dengan inovasi layanan digital berbasis Smart Village.',
                'geographic_condition' => '[DEMO] Desa Kamiri terletak di wilayah Kecamatan Balusu, Kabupaten Barru dengan bentang alam perbukitan, lahan pertanian, serta kawasan perkebunan rakyat. Data luas wilayah dan elevasi resmi diisi dan diverifikasi oleh Operator Data melalui panel admin.',
                'demographic_summary' => '[DEMO] Data demografi resmi bersumber dari Sistem Informasi Desa (SID) yang diperbarui secara berkala oleh Pemerintah Desa Kamiri.',
                'elevation_mdpl' => 'Data resmi diisi Admin',
                'climate_info' => 'Iklim Tropis Sulawesi Selatan',
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        // Sejarah & Asal-usul
        VillageHistory::firstOrCreate(
            ['slug' => 'sejarah-singkat-desa-kamiri-demo'],
            [
                'village_id' => $village->id,
                'title' => '[DEMO] Sejarah Perkembangan Pemerintah Desa Kamiri',
                'category' => 'sejarah',
                'period_year' => 'Periode Pembentukan - Sekarang',
                'content' => "[DEMO] Halaman ini disiapkan untuk memuat naskah sejarah resmi Desa Kamiri, Kecamatan Balusu, Kabupaten Barru berdasarkan arsip desa, dokumen musyawarah tokoh masyarakat, dan catatan sejarah lokal.\n\nAdmin Desa dapat mengedit naskah ini dan melampirkan foto dokumentasi sejarah resmi melalui Dashboard Admin.",
                'source' => 'Arsip Pemerintah Desa Kamiri (Menunggu Verifikasi)',
                'author' => 'Tim Redaksi Desa Kamiri',
                'published_at' => now()->toDateString(),
                'sort_order' => 1,
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        VillageHistory::firstOrCreate(
            ['slug' => 'asal-usul-nama-kamiri-demo'],
            [
                'village_id' => $village->id,
                'title' => '[DEMO] Asal-Usul Nama dan Kearifan Lokal Desa Kamiri',
                'category' => 'asal_usul',
                'period_year' => 'Tradisi Lisan & Sejarah Lokal',
                'content' => "[DEMO] Bagian ini mendokumentasikan asal-usul penamaan Desa Kamiri serta nilai-nilai budaya Bugis (Sipakatau, Sipakalebbi, Sipakainge) yang menjadi landasan kehidupan bermasyarakat warga Kamiri.\n\nSilakan perbarui dengan sumber sejarah terverifikasi dari tokoh adat dan sesepuh Desa Kamiri.",
                'source' => 'Tokoh Masyarakat & Adat Desa Kamiri (Menunggu Verifikasi)',
                'author' => 'Tim Redaksi Desa Kamiri',
                'published_at' => now()->toDateString(),
                'sort_order' => 2,
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        // Visi & Misi
        $vision = VillageVision::firstOrCreate(
            ['village_id' => $village->id, 'is_active' => true],
            [
                'period' => '2024 - 2030 [DEMO]',
                'vision_text' => '[DEMO] Terwujudnya Desa Kamiri yang Maju, Mandiri, Transparan, Sejahtera, dan Berbudaya Berbasis Smart Village.',
                'elaboration' => 'Visi resmi Pemerintah Desa Kamiri dapat diperbarui langsung oleh Admin Desa sesuai RPJM Desa.',
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        $missions = [
            ['seq' => 1, 'title' => 'Tata Kelola Pemerintahan Transparan', 'desc' => '[DEMO] Menyelenggarakan pemerintahan desa yang akuntabel, bersih, dan berbasis keterbukaan informasi publik.'],
            ['seq' => 2, 'title' => 'Pelayanan Publik Digital Cepat & Ramah', 'desc' => '[DEMO] Meningkatkan kualitas pelayanan administrasi warga secara online dan terintegrasi.'],
            ['seq' => 3, 'title' => 'Penguatan Ekonomi Pertanian, Perkebunan & UMKM', 'desc' => '[DEMO] Mengembangkan potensi komoditas unggulan desa serta mengoptimalkan peran BUMDesa.'],
            ['seq' => 4, 'title' => 'Pelestarian Budaya Lokal & Pemberdayaan Warga', 'desc' => '[DEMO] Menjaga kearifan lokal Bugis serta memberdayakan pemuda, perempuan, dan kelompok tani.'],
        ];
        foreach ($missions as $m) {
            VillageMission::firstOrCreate(
                ['village_id' => $village->id, 'sequence_number' => $m['seq']],
                [
                    'village_vision_id' => $vision->id,
                    'title' => $m['title'],
                    'description' => $m['desc'],
                    'is_active' => true,
                    'is_demo' => true,
                ]
            );
        }

        // Batas Wilayah
        $boundaries = [
            ['direction' => 'Utara', 'adjacent_area' => '[DEMO] Wilayah Berbatasan Utara Kec. Balusu (Verifikasi Admin)', 'notes' => 'Perlu verifikasi batas resmi sesuai Perbup Barru.'],
            ['direction' => 'Selatan', 'adjacent_area' => '[DEMO] Wilayah Berbatasan Selatan Kec. Balusu (Verifikasi Admin)', 'notes' => 'Perlu verifikasi batas resmi sesuai Perbup Barru.'],
            ['direction' => 'Timur', 'adjacent_area' => '[DEMO] Wilayah Berbatasan Timur Kab. Barru (Verifikasi Admin)', 'notes' => 'Perlu verifikasi batas resmi sesuai Perbup Barru.'],
            ['direction' => 'Barat', 'adjacent_area' => '[DEMO] Wilayah Berbatasan Barat Kec. Balusu (Verifikasi Admin)', 'notes' => 'Perlu verifikasi batas resmi sesuai Perbup Barru.'],
        ];
        foreach ($boundaries as $b) {
            VillageBoundary::firstOrCreate(
                ['village_id' => $village->id, 'direction' => $b['direction']],
                [
                    'adjacent_area' => $b['adjacent_area'],
                    'notes' => $b['notes'],
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
        }

        // Aparatur Desa (tanpa NIK/NIP publik, tanpa nama palsu seolah nyata)
        $kades = VillageOfficial::firstOrCreate(
            ['village_id' => $village->id, 'position' => 'Kepala Desa Kamiri'],
            [
                'name' => '[DEMO] Nama Kepala Desa (Diisi Admin)',
                'department' => 'Pimpinan Pemerintah Desa',
                'show_nip_public' => false,
                'term_period' => 'Periode Berjalan',
                'duties_description' => 'Memimpin penyelenggaraan Pemerintahan Desa, pelaksanaan pembangunan, pembinaan kemasyarakatan, dan pemberdayaan masyarakat.',
                'display_order' => 1,
                'is_active' => true,
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );
        $sekdes = VillageOfficial::firstOrCreate(
            ['village_id' => $village->id, 'position' => 'Sekretaris Desa'],
            [
                'parent_id' => $kades->id,
                'name' => '[DEMO] Nama Sekretaris Desa (Diisi Admin)',
                'department' => 'Sekretariat Desa',
                'show_nip_public' => false,
                'term_period' => 'Aktif',
                'duties_description' => 'Membantu Kepala Desa dalam bidang administrasi pemerintahan, perencanaan, dan pengelolaan keuangan desa.',
                'display_order' => 2,
                'is_active' => true,
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );
        $subOfficials = [
            ['pos' => 'Kaur Keuangan', 'dept' => 'Sekretariat Desa', 'order' => 3, 'duty' => 'Mengelola administrasi keuangan, APBDes, dan pelaporan realisasi anggaran desa.'],
            ['pos' => 'Kaur Perencanaan & Umum', 'dept' => 'Sekretariat Desa', 'order' => 4, 'duty' => 'Menyusun dokumen perencanaan RPJMDes, RKPDes, dan tata usaha desa.'],
            ['pos' => 'Kasi Pemerintahan', 'dept' => 'Pelaksana Teknis', 'order' => 5, 'duty' => 'Mengelola administrasi kependudukan, pertanahan, dan ketentraman desa.'],
            ['pos' => 'Kasi Kesejahteraan & Pelayanan', 'dept' => 'Pelaksana Teknis', 'order' => 6, 'duty' => 'Menyelenggarakan pelayanan publik, pembangunan sarana prasarana, dan sosial kemasyarakatan.'],
        ];
        foreach ($subOfficials as $so) {
            VillageOfficial::firstOrCreate(
                ['village_id' => $village->id, 'position' => $so['pos']],
                [
                    'parent_id' => $sekdes->id,
                    'name' => "[DEMO] Pejabat {$so['pos']} (Diisi Admin)",
                    'department' => $so['dept'],
                    'show_nip_public' => false,
                    'term_period' => 'Aktif',
                    'duties_description' => $so['duty'],
                    'display_order' => $so['order'],
                    'is_active' => true,
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
        }

        // BPD & Lembaga Desa
        $institutions = [
            ['name' => 'Badan Permusyawaratan Desa (BPD) Kamiri', 'short' => 'BPD', 'type' => 'BPD', 'desc' => '[DEMO] Lembaga perwujudan demokrasi dalam penyelenggaraan pemerintahan desa bersama Kepala Desa.'],
            ['name' => 'Lembaga Pemberdayaan Masyarakat Desa (LPMD)', 'short' => 'LPMD', 'type' => 'LPMD', 'desc' => '[DEMO] Mitra pemerintah desa dalam menampung dan menyalurkan aspirasi pembangunan masyarakat.'],
            ['name' => 'Tim Penggerak PKK Desa Kamiri', 'short' => 'TP-PKK', 'type' => 'PKK', 'desc' => '[DEMO] Organisasi pemberdayaan kesejahteraan keluarga dan ketahanan pangan rumah tangga.'],
            ['name' => 'Karang Taruna Desa Kamiri', 'short' => 'Karang Taruna', 'type' => 'Karang Taruna', 'desc' => '[DEMO] Wadah pengembangan kreativitas, kepemudaan, olahraga, dan bakti sosial pemuda desa.'],
        ];
        foreach ($institutions as $inst) {
            VillageInstitution::firstOrCreate(
                ['village_id' => $village->id, 'name' => $inst['name']],
                [
                    'short_name' => $inst['short'],
                    'type' => $inst['type'],
                    'leader_name' => '[DEMO] Ketua Lembaga (Diisi Admin)',
                    'description' => $inst['desc'],
                    'is_active' => true,
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
        }

        // 2. Statistik Penduduk & SID (Ditandai DEMO untuk pengujian grafik)
        $popStats = [
            [
                'year' => 2025,
                'total_population' => 2380,
                'male_count' => 1175,
                'female_count' => 1205,
                'household_count' => 645,
                'age_groups' => [
                    ['label' => '0-14 Tahun', 'count' => 560],
                    ['label' => '15-24 Tahun', 'count' => 390],
                    ['label' => '25-44 Tahun', 'count' => 710],
                    ['label' => '45-64 Tahun', 'count' => 510],
                    ['label' => '65+ Tahun', 'count' => 210],
                ],
                'education_levels' => [
                    ['label' => 'Belum/Tidak Sekolah', 'count' => 210],
                    ['label' => 'SD / Sederajat', 'count' => 690],
                    ['label' => 'SMP / Sederajat', 'count' => 480],
                    ['label' => 'SMA / Sederajat', 'count' => 740],
                    ['label' => 'Diploma / Sarjana', 'count' => 260],
                ],
                'occupations' => [
                    ['label' => 'Petani & Pekebun', 'count' => 680],
                    ['label' => 'Wiraswasta / UMKM', 'count' => 240],
                    ['label' => 'Pelajar / Mahasiswa', 'count' => 510],
                    ['label' => 'Ibu Rumah Tangga', 'count' => 490],
                    ['label' => 'ASN / Honorer / Lainnya', 'count' => 460],
                ],
                'economic_conditions' => [
                    ['label' => 'Keluarga Sejahtera Mandiri', 'count' => 410],
                    ['label' => 'Keluarga Berkembang', 'count' => 165],
                    ['label' => 'Penerima Program Perlindungan Sosial', 'count' => 70],
                ],
                'health_indicators' => [
                    ['label' => 'Posyandu Aktif', 'value' => 4, 'unit' => 'Unit'],
                    ['label' => 'Kepesertaan JKN/BPJS (%)', 'value' => 86, 'unit' => '%'],
                    ['label' => 'Akses Air Bersih (%)', 'value' => 92, 'unit' => '%'],
                ],
            ],
            [
                'year' => 2026,
                'total_population' => 2425,
                'male_count' => 1198,
                'female_count' => 1227,
                'household_count' => 662,
                'age_groups' => [
                    ['label' => '0-14 Tahun', 'count' => 565],
                    ['label' => '15-24 Tahun', 'count' => 405],
                    ['label' => '25-44 Tahun', 'count' => 725],
                    ['label' => '45-64 Tahun', 'count' => 515],
                    ['label' => '65+ Tahun', 'count' => 215],
                ],
                'education_levels' => [
                    ['label' => 'Belum/Tidak Sekolah', 'count' => 200],
                    ['label' => 'SD / Sederajat', 'count' => 680],
                    ['label' => 'SMP / Sederajat', 'count' => 495],
                    ['label' => 'SMA / Sederajat', 'count' => 770],
                    ['label' => 'Diploma / Sarjana', 'count' => 280],
                ],
                'occupations' => [
                    ['label' => 'Petani & Pekebun', 'count' => 690],
                    ['label' => 'Wiraswasta / UMKM', 'count' => 265],
                    ['label' => 'Pelajar / Mahasiswa', 'count' => 520],
                    ['label' => 'Ibu Rumah Tangga', 'count' => 495],
                    ['label' => 'ASN / Honorer / Lainnya', 'count' => 455],
                ],
                'economic_conditions' => [
                    ['label' => 'Keluarga Sejahtera Mandiri', 'count' => 430],
                    ['label' => 'Keluarga Berkembang', 'count' => 168],
                    ['label' => 'Penerima Program Perlindungan Sosial', 'count' => 64],
                ],
                'health_indicators' => [
                    ['label' => 'Posyandu Aktif', 'value' => 4, 'unit' => 'Unit'],
                    ['label' => 'Kepesertaan JKN/BPJS (%)', 'value' => 89, 'unit' => '%'],
                    ['label' => 'Akses Air Bersih (%)', 'value' => 94, 'unit' => '%'],
                ],
            ],
        ];
        foreach ($popStats as $ps) {
            PopulationStatistic::updateOrCreate(
                ['year' => $ps['year']],
                array_merge($ps, [
                    'village_id' => $village->id,
                    'source' => '[DEMO] Contoh struktur statistik SID — ganti dengan data agregat Dukcapil/SID resmi melalui Admin',
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ])
            );
        }

        // Village Statistics summary
        $statItems = [
            ['year' => 2026, 'cat' => 'pertanian', 'label' => 'Luas Lahan Pertanian Pangan', 'value' => 185, 'unit' => 'Ha'],
            ['year' => 2026, 'cat' => 'pertanian', 'label' => 'Luas Lahan Perkebunan Rakyat', 'value' => 240, 'unit' => 'Ha'],
            ['year' => 2026, 'cat' => 'peternakan', 'label' => 'Kelompok Peternak Terdaftar', 'value' => 6, 'unit' => 'Kelompok'],
            ['year' => 2026, 'cat' => 'kesehatan', 'label' => 'Fasilitas Kesehatan Desa (Poskesdes/Posyandu)', 'value' => 5, 'unit' => 'Unit'],
        ];
        foreach ($statItems as $idx => $si) {
            VillageStatistic::firstOrCreate(
                ['village_id' => $village->id, 'year' => $si['year'], 'label' => $si['label']],
                [
                    'category' => $si['cat'],
                    'value' => $si['value'],
                    'unit' => $si['unit'],
                    'source' => '[DEMO] Placeholder data — perbarui melalui Admin',
                    'sort_order' => $idx + 1,
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
        }

        // Indeks Desa (IDM)
        $idm = VillageIndex::firstOrCreate(
            ['year' => 2026, 'index_type' => 'IDM'],
            [
                'score' => 0.7420,
                'status_label' => 'Maju [DEMO]',
                'iks_score' => 0.7850,
                'ike_score' => 0.6910,
                'ikl_score' => 0.7500,
                'notes' => '[DEMO] Nilai Indeks Desa Membangun (IDM) contoh pengujian. Operator Data wajib memasukkan skor SK Kemendes resmi.',
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );
        foreach ([
            ['dim' => 'IKS (Ketahanan Sosial)', 'name' => 'Akses Pendidikan & Kesehatan Dasar', 'score' => 4.2, 'max' => 5.0],
            ['dim' => 'IKE (Ketahanan Ekonomi)', 'name' => 'Keberadaan UMKM & BUMDesa Aktif', 'score' => 3.8, 'max' => 5.0],
            ['dim' => 'IKL (Ketahanan Lingkungan)', 'name' => 'Kualitas Lingkungan & Tanggap Bencana', 'score' => 4.0, 'max' => 5.0],
        ] as $ind) {
            VillageIndexIndicator::firstOrCreate(
                ['village_index_id' => $idm->id, 'indicator_name' => $ind['name']],
                ['dimension' => $ind['dim'], 'score' => $ind['score'], 'max_score' => $ind['max']]
            );
        }

        // Dusun & SID Data Categories
        foreach ([1, 2, 3, 4] as $dNum) {
            VillageGroup::firstOrCreate(
                ['name' => "Dusun {$dNum} Desa Kamiri [DEMO]"],
                [
                    'code' => "DSN-0{$dNum}",
                    'group_type' => 'Dusun',
                    'leader_name' => '[DEMO] Kepala Dusun (Diisi Admin)',
                    'household_count' => 160 + ($dNum * 3),
                    'population_count' => 580 + ($dNum * 15),
                    'description' => 'Data wilayah dusun contoh pengujian. Sesuaikan nama dusun asli Desa Kamiri melalui Admin.',
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
        }

        $sidCat = VillageDataCategory::firstOrCreate(
            ['slug' => 'monev-dana-desa'],
            ['name' => 'Monitoring & Evaluasi Dana Desa', 'module_group' => 'Monev', 'description' => 'Data pencapaian penyaluran dan output Dana Desa.', 'sort_order' => 1]
        );
        VillageDataRecord::firstOrCreate(
            ['village_data_category_id' => $sidCat->id, 'year' => 2026, 'metric_key' => 'serapan_dana_desa_tahap_1'],
            [
                'title' => '[DEMO] Penyerapan Dana Desa Tahap I Tahun 2026',
                'metric_value' => 62.50,
                'unit' => '%',
                'source' => '[DEMO] Placeholder Monev — perbarui data aktual melalui Admin',
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        // 3. Keuangan & APBDes 2026 + 2025 (Untuk grafik perbandingan tahunan)
        $sources = [
            'DDS' => BudgetFundingSource::firstOrCreate(['code' => 'DDS'], ['name' => 'Dana Desa (DDS)']),
            'ADD' => BudgetFundingSource::firstOrCreate(['code' => 'ADD'], ['name' => 'Alokasi Dana Desa (ADD)']),
            'PAD' => BudgetFundingSource::firstOrCreate(['code' => 'PAD'], ['name' => 'Pendapatan Asli Desa (PADes)']),
            'PBK' => BudgetFundingSource::firstOrCreate(['code' => 'PBK'], ['name' => 'Bantuan Keuangan Provinsi/Kabupaten']),
        ];

        $this->seedBudgetYear(2025, $sources, 0.94);
        $this->seedBudgetYear(2026, $sources, 0.58);

        // 4. Dokumen Perencanaan & Pembangunan
        $planningDocs = [
            ['type' => 'RPJM_DESA', 'title' => '[DEMO] Dokumen RPJM Desa Kamiri 2024-2030', 'num' => 'PERDES/01/RPJM/DEMO', 'year' => 2025],
            ['type' => 'RKP_DESA', 'title' => '[DEMO] Rencana Kerja Pemerintah Desa (RKPDes) Tahun 2026', 'num' => 'PERDES/02/RKP/2026-DEMO', 'year' => 2026],
            ['type' => 'APBDES', 'title' => '[DEMO] Peraturan Desa tentang APBDes Tahun Anggaran 2026', 'num' => 'PERDES/03/APBDES/2026-DEMO', 'year' => 2026],
            ['type' => 'LAPORAN_KINERJA', 'title' => '[DEMO] Laporan Keterangan Penyelenggaraan Pemerintahan Desa (LKPPD)', 'num' => 'LKPPD/2025-DEMO', 'year' => 2025],
        ];
        foreach ($planningDocs as $doc) {
            PlanningDocument::firstOrCreate(
                ['title' => $doc['title']],
                [
                    'document_type' => $doc['type'],
                    'document_number' => $doc['num'],
                    'year' => $doc['year'],
                    'published_date' => now()->toDateString(),
                    'description' => '[DEMO] Slot dokumen perencanaan resmi. Admin wajib mengunggah file PDF resmi yang telah disahkan.',
                    'is_published' => true,
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
        }

        $projects = [
            [
                'slug' => 'pembangunan-jalan-tani-kamiri-demo',
                'name' => '[DEMO] Peningkatan Jalan Usaha Tani Menuju Lahan Perkebunan',
                'location' => 'Wilayah Pertanian Desa Kamiri',
                'funding_source' => 'Dana Desa (DDS) 2026',
                'budget_amount' => 185000000,
                'execution_year' => 2026,
                'executor' => 'TPK Desa Kamiri',
                'work_target' => 'Pengerasan jalan tani sepanjang 450 meter',
                'progress_percentage' => 65,
                'status' => 'berjalan',
            ],
            [
                'slug' => 'rehabilitasi-saluran-irigasi-desa-demo',
                'name' => '[DEMO] Rehabilitasi Saluran Irigasi Tersier Lahan Sawah',
                'location' => 'Area Persawahan Desa Kamiri',
                'funding_source' => 'Dana Desa (DDS) 2026',
                'budget_amount' => 120000000,
                'execution_year' => 2026,
                'executor' => 'TPK & P3A Desa Kamiri',
                'work_target' => 'Normalisasi & pasangan batu 300 meter',
                'progress_percentage' => 100,
                'status' => 'selesai',
            ],
        ];
        foreach ($projects as $pr) {
            DevelopmentProject::firstOrCreate(
                ['slug' => $pr['slug']],
                array_merge($pr, [
                    'description' => '[DEMO] Data proyek pembangunan contoh. Perbarui dengan proyek fisik & non-fisik aktual beserta foto sebelum-sesudah resmi.',
                    'latitude' => -4.3545000,
                    'longitude' => 119.6360000,
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ])
            );
        }

        // 5. Layanan Publik (9 Jenis Surat Lengkap dengan Persyaratan & SOP)
        $servicesData = [
            ['code' => 'SKD', 'slug' => 'surat-keterangan-domisili', 'name' => 'Surat Keterangan Domisili', 'cat' => 'Kependudukan', 'icon' => 'Home'],
            ['code' => 'SKU', 'slug' => 'surat-keterangan-usaha', 'name' => 'Surat Keterangan Usaha', 'cat' => 'Ekonomi & UMKM', 'icon' => 'Briefcase'],
            ['code' => 'SKTM', 'slug' => 'surat-keterangan-tidak-mampu', 'name' => 'Surat Keterangan Tidak Mampu (SKTM)', 'cat' => 'Sosial', 'icon' => 'HeartHandshake'],
            ['code' => 'SKCK', 'slug' => 'surat-pengantar-skck', 'name' => 'Surat Pengantar SKCK', 'cat' => 'Ketertiban', 'icon' => 'ShieldCheck'],
            ['code' => 'SKL', 'slug' => 'surat-keterangan-kelahiran', 'name' => 'Surat Keterangan Kelahiran', 'cat' => 'Kependudukan', 'icon' => 'Baby'],
            ['code' => 'SKM', 'slug' => 'surat-keterangan-kematian', 'name' => 'Surat Keterangan Kematian', 'cat' => 'Kependudukan', 'icon' => 'FileText'],
            ['code' => 'SPN', 'slug' => 'surat-pengantar-nikah', 'name' => 'Surat Pengantar Nikah (N1-N4)', 'cat' => 'Kependudukan', 'icon' => 'Users'],
            ['code' => 'SKP', 'slug' => 'surat-keterangan-pindah', 'name' => 'Surat Keterangan Pindah', 'cat' => 'Kependudukan', 'icon' => 'ArrowRightLeft'],
            ['code' => 'SKAW', 'slug' => 'surat-keterangan-ahli-waris', 'name' => 'Surat Keterangan Ahli Waris', 'cat' => 'Pertanahan & Hukum', 'icon' => 'Scale'],
        ];
        foreach ($servicesData as $idx => $s) {
            $svc = Service::firstOrCreate(
                ['slug' => $s['slug']],
                [
                    'code' => $s['code'],
                    'name' => $s['name'],
                    'category' => $s['cat'],
                    'summary' => "Layanan penerbitan {$s['name']} resmi oleh Pemerintah Desa Kamiri tanpa pungutan biaya sesuai ketentuan desa.",
                    'sop_description' => 'Pemohon mengisi formulir online dan mengunggah berkas persyaratan. Operator Pelayanan memverifikasi berkas maksimal 1 hari kerja, kemudian diteruskan untuk pengesahan Kepala Desa / Sekretaris Desa.',
                    'official_fee' => 'Gratis (Rp 0) sesuai ketentuan desa',
                    'estimated_duration' => '1 Hari Kerja (Verifikasi & Pengesahan)',
                    'icon_name' => $s['icon'],
                    'is_online_enabled' => true,
                    'is_active' => true,
                    'sort_order' => $idx + 1,
                    'is_demo' => false,
                ]
            );
            ServiceRequirement::firstOrCreate(
                ['service_id' => $svc->id, 'requirement_name' => 'Fotokopi / Scan KTP Pemohon'],
                ['is_mandatory' => true, 'requires_file_upload' => true, 'sort_order' => 1]
            );
            ServiceRequirement::firstOrCreate(
                ['service_id' => $svc->id, 'requirement_name' => 'Fotokopi / Scan Kartu Keluarga (KK)'],
                ['is_mandatory' => true, 'requires_file_upload' => true, 'sort_order' => 2]
            );
            ServiceRequirement::firstOrCreate(
                ['service_id' => $svc->id, 'requirement_name' => 'Surat Pengantar RT / Kepala Dusun'],
                ['is_mandatory' => false, 'requires_file_upload' => true, 'sort_order' => 3]
            );

            $steps = [
                [1, 'Pengajuan Online / Mandiri', 'Pemohon memilih layanan, mengisi formulir, dan mengunggah berkas ke penyimpanan privat terenkripsi.', 'Pemohon'],
                [2, 'Verifikasi Berkas', 'Operator Pelayanan memeriksa kelengkapan data dan kesesuaian dokumen.', 'Operator Pelayanan'],
                [3, 'Pengesahan Pejabat Desa', 'Kepala Desa atau pejabat berwenang melakukan pengesahan dan penomoran surat.', 'Kepala Desa'],
                [4, 'Surat Siap Diunduh / Diambil', 'Pemohon melacak nomor registrasi + PIN dan mengunduh surat yang telah disahkan.', 'Sistem / Pemohon'],
            ];
            foreach ($steps as $st) {
                ServiceProcedure::firstOrCreate(
                    ['service_id' => $svc->id, 'step_number' => $st[0]],
                    ['title' => $st[1], 'description' => $st[2], 'actor' => $st[3]]
                );
            }
        }

        // Integrasi Layanan Publik (Section 7.5)
        $externalLinks = [
            ['name' => 'Disdukcapil Kabupaten Barru', 'cat' => 'Kependudukan', 'url' => 'https://barrukab.go.id', 'desc' => 'Informasi layanan administrasi kependudukan Kabupaten Barru.'],
            ['name' => 'BPJS Kesehatan (Mobile JKN)', 'cat' => 'Kesehatan', 'url' => 'https://www.bpjs-kesehatan.go.id', 'desc' => 'Layanan kepesertaan Jaminan Kesehatan Nasional.'],
            ['name' => 'Pemerintah Kabupaten Barru', 'cat' => 'Pemerintah Daerah', 'url' => 'https://barrukab.go.id', 'desc' => 'Portal resmi Pemerintah Kabupaten Barru.'],
            ['name' => 'Kecamatan Balusu', 'cat' => 'Pemerintah Kecamatan', 'url' => 'https://barrukab.go.id', 'desc' => 'Tautan koordinasi pemerintahan Kecamatan Balusu (perbarui URL resmi via Admin).'],
            ['name' => 'Kementerian Desa PDTT', 'cat' => 'Kementerian', 'url' => 'https://kemendesa.go.id', 'desc' => 'Portal informasi SID, IDM, dan program pembangunan desa Kemendes PDTT.'],
            ['name' => 'Dinas Sosial / Cek Bansos Kemensos', 'cat' => 'Sosial', 'url' => 'https://cekbansos.kemensos.go.id', 'desc' => 'Pengecekan data penerima bantuan sosial resmi Kementerian Sosial.'],
        ];
        foreach ($externalLinks as $idx => $el) {
            ExternalServiceLink::firstOrCreate(
                ['name' => $el['name']],
                ['category' => $el['cat'], 'url' => $el['url'], 'description' => $el['desc'], 'sort_order' => $idx + 1, 'is_active' => true]
            );
        }

        // 6. PPID Categories & Documents
        $ppidCats = [
            'berkala' => PublicInformationCategory::firstOrCreate(['slug' => 'informasi-berkala'], ['name' => 'Informasi Berkala', 'classification' => 'berkala', 'description' => 'Informasi yang wajib disediakan dan diumumkan secara berkala (APBDes, LKPJ, Profil).', 'sort_order' => 1]),
            'setiap_saat' => PublicInformationCategory::firstOrCreate(['slug' => 'informasi-setiap-saat'], ['name' => 'Informasi Tersedia Setiap Saat', 'classification' => 'setiap_saat', 'description' => 'Peraturan Desa, SOP Pelayanan, daftar aset, dan dokumen perencanaan.', 'sort_order' => 2]),
            'serta_merta' => PublicInformationCategory::firstOrCreate(['slug' => 'informasi-serta-merta'], ['name' => 'Informasi Serta-Merta', 'classification' => 'serta_merta', 'description' => 'Informasi darurat bencana, peringatan dini, dan pengumuman mendesak warga.', 'sort_order' => 3]),
        ];
        PpidDocument::firstOrCreate(
            ['title' => '[DEMO] Daftar Informasi Publik (DIP) PPID Desa Kamiri 2026'],
            [
                'public_information_category_id' => $ppidCats['berkala']->id,
                'document_number' => 'DIP/PPID/2026-DEMO',
                'year' => 2026,
                'published_at' => now()->toDateString(),
                'summary' => '[DEMO] Ringkasan Daftar Informasi Publik Pemerintah Desa Kamiri. Unggah dokumen PDF DIP resmi melalui Admin.',
                'is_published' => true,
                'is_demo' => true,
            ]
        );

        // 7. Berita, Agenda, Galeri
        $newsCats = [
            'desa' => NewsCategory::firstOrCreate(['slug' => 'berita-desa'], ['name' => 'Berita Desa', 'sort_order' => 1]),
            'pemerintahan' => NewsCategory::firstOrCreate(['slug' => 'pemerintahan'], ['name' => 'Pemerintahan', 'sort_order' => 2]),
            'pembangunan' => NewsCategory::firstOrCreate(['slug' => 'pembangunan'], ['name' => 'Pembangunan', 'sort_order' => 3]),
            'pertanian' => NewsCategory::firstOrCreate(['slug' => 'pertanian'], ['name' => 'Pertanian', 'sort_order' => 4]),
            'sosial' => NewsCategory::firstOrCreate(['slug' => 'sosial'], ['name' => 'Sosial', 'sort_order' => 5]),
            'budaya' => NewsCategory::firstOrCreate(['slug' => 'budaya'], ['name' => 'Budaya', 'sort_order' => 6]),
        ];

        $demoNews = [
            [
                'slug' => 'peluncuran-portal-smart-village-desa-kamiri-demo',
                'cat' => $newsCats['pemerintahan']->id,
                'title' => '[DEMO] Pengembangan Portal Smart Village Pemerintah Desa Kamiri Menuju Pelayanan Publik Digital',
                'excerpt' => '[DEMO] Pemerintah Desa Kamiri menghadirkan sistem informasi desa terintegrasi untuk transparansi APBDes, layanan surat online, dan promosi komoditas unggulan.',
                'featured' => true,
            ],
            [
                'slug' => 'optimalisasi-komoditas-gula-merah-dan-kemiri-demo',
                'cat' => $newsCats['pertanian']->id,
                'title' => '[DEMO] Penguatan Direktori Komoditas Pertanian & Perkebunan Desa Kamiri',
                'excerpt' => '[DEMO] Pendataan komoditas unggulan seperti gula merah, kemiri, lada, padi, dan madu hutan disiapkan untuk memperluas akses pasar petani.',
                'featured' => true,
            ],
            [
                'slug' => 'musyawarah-perencanaan-pembangunan-partisipatif-demo',
                'cat' => $newsCats['pembangunan']->id,
                'title' => '[DEMO] Ruang Partisipasi Warga dan Transparansi Realisasi Pembangunan Desa',
                'excerpt' => '[DEMO] Warga kini dapat menyampaikan aspirasi, memantau progres pembangunan desa, dan mengakses dokumen publik melalui kanal PPID.',
                'featured' => false,
            ],
        ];
        foreach ($demoNews as $n) {
            News::firstOrCreate(
                ['slug' => $n['slug']],
                [
                    'news_category_id' => $n['cat'],
                    'author_name' => 'Tim Redaksi Desa Kamiri',
                    'title' => $n['title'],
                    'excerpt' => $n['excerpt'],
                    'content' => $n['excerpt']."\n\n[DEMO] Artikel ini merupakan contoh konten pengujian struktur CMS berita Desa Kamiri. Tim Redaksi / Editor wajib mengganti dengan liputan resmi kegiatan Pemerintah Desa Kamiri beserta foto dokumentasi asli.",
                    'status' => 'published',
                    'is_featured' => $n['featured'],
                    'published_at' => now(),
                    'is_demo' => true,
                ]
            );
        }

        $demoAgendas = [
            ['slug' => 'musyawarah-desa-evaluasi-pembangunan-demo', 'title' => '[DEMO] Musyawarah Desa Evaluasi Pelaksanaan Pembangunan', 'days' => 5, 'loc' => 'Aula Kantor Desa Kamiri'],
            ['slug' => 'pelayanan-posyandu-terpadu-dusun-demo', 'title' => '[DEMO] Kegiatan Posyandu Terpadu & Edukasi Kesehatan Ibu Anak', 'days' => 12, 'loc' => 'Poskesdes Desa Kamiri'],
            ['slug' => 'gotong-royong-kebersihan-lingkungan-demo', 'title' => '[DEMO] Kerja Bakti Jumat Bersih & Pemeliharaan Saluran Air', 'days' => 19, 'loc' => 'Seluruh Dusun Desa Kamiri'],
        ];
        foreach ($demoAgendas as $ag) {
            Agenda::firstOrCreate(
                ['slug' => $ag['slug']],
                [
                    'title' => $ag['title'],
                    'event_date' => now()->addDays($ag['days'])->toDateString(),
                    'start_time' => '09:00:00',
                    'end_time' => '12:00:00',
                    'location' => $ag['loc'],
                    'description' => '[DEMO] Jadwal agenda contoh pengujian. Admin dapat memperbarui agenda resmi kegiatan Desa Kamiri.',
                    'organizer' => 'Pemerintah Desa Kamiri',
                    'status' => 'terjadwal',
                    'is_demo' => true,
                ]
            );
        }

        $galCat = GalleryCategory::firstOrCreate(['slug' => 'kegiatan-desa'], ['name' => 'Kegiatan Desa']);
        Gallery::firstOrCreate(
            ['title' => '[DEMO] Slot Galeri Foto Resmi Desa Kamiri'],
            [
                'gallery_category_id' => $galCat->id,
                'media_type' => 'foto',
                'caption' => '[DEMO] Belum ada foto resmi yang diunggah. Sesuai kebijakan integritas konten, foto desa lain tidak digunakan. Unggah foto asli Desa Kamiri melalui Admin.',
                'captured_at' => now()->toDateString(),
                'is_official_village_media' => false,
                'is_published' => true,
                'is_demo' => true,
            ]
        );
        Gallery::firstOrCreate(
            ['title' => '[DEMO] Slot Galeri Video Profil & Kegiatan Desa Kamiri'],
            [
                'gallery_category_id' => $galCat->id,
                'media_type' => 'video',
                'caption' => '[DEMO] Tautkan URL video resmi dokumentasi Desa Kamiri melalui panel admin.',
                'captured_at' => now()->toDateString(),
                'is_official_village_media' => false,
                'is_published' => true,
                'is_demo' => true,
            ]
        );

        // 8. Potensi Desa & 10 Komoditas Unggulan (Tanpa mengasumsikan volume produksi fiktif)
        $potCatPertanian = PotentialCategory::firstOrCreate(['slug' => 'pertanian-perkebunan'], ['name' => 'Pertanian & Perkebunan', 'sector' => 'Pertanian', 'sort_order' => 1]);
        $potCatPeternakan = PotentialCategory::firstOrCreate(['slug' => 'peternakan-perikanan'], ['name' => 'Peternakan & Perikanan', 'sector' => 'Peternakan', 'sort_order' => 2]);

        $commodities = [
            ['name' => 'Gula Merah', 'slug' => 'gula-merah', 'sector' => 'Perkebunan'],
            ['name' => 'Kemiri', 'slug' => 'kemiri', 'sector' => 'Perkebunan'],
            ['name' => 'Cengkeh', 'slug' => 'cengkeh', 'sector' => 'Perkebunan'],
            ['name' => 'Lada', 'slug' => 'lada', 'sector' => 'Perkebunan'],
            ['name' => 'Padi', 'slug' => 'padi', 'sector' => 'Pertanian'],
            ['name' => 'Madu', 'slug' => 'madu', 'sector' => 'Hasil Hutan'],
            ['name' => 'Cabai', 'slug' => 'cabai', 'sector' => 'Pertanian'],
            ['name' => 'Jagung', 'slug' => 'jagung', 'sector' => 'Pertanian'],
            ['name' => 'Porang', 'slug' => 'porang', 'sector' => 'Pertanian'],
            ['name' => 'Produk Lokal Lainnya', 'slug' => 'produk-lokal-lainnya', 'sector' => 'Pertanian'],
        ];
        $agriGroup = AgricultureGroup::firstOrCreate(
            ['name' => '[DEMO] Kelompok Tani Kamiri Sejahtera'],
            [
                'sector' => 'Pertanian',
                'leader_name' => '[DEMO] Ketua Kelompok Tani (Diisi Admin)',
                'hamlet' => 'Desa Kamiri',
                'focus_commodity' => 'Padi, Jagung, Kemiri, dan Gula Merah',
                'empowerment_program' => 'Pendampingan budidaya berkelanjutan dan pengemasan hasil panen.',
                'is_demo' => true,
            ]
        );
        foreach ($commodities as $idx => $c) {
            AgricultureCommodity::firstOrCreate(
                ['slug' => $c['slug']],
                [
                    'agriculture_group_id' => $agriGroup->id,
                    'name' => $c['name'],
                    'sector' => $c['sector'],
                    'planting_season' => 'Menyesuaikan kalender tanam lokal',
                    'harvest_period' => 'Diisi data aktual oleh Admin',
                    'production_volume_note' => 'Data jumlah/volume produksi aktual sedang disiapkan Pemerintah Desa Kamiri',
                    'description' => "Kategori komoditas {$c['name']} Desa Kamiri. Data produksi aktual, musim panen, dan foto resmi diisi oleh Operator Data melalui dashboard admin.",
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
            if ($idx < 6) {
                Potential::firstOrCreate(
                    ['slug' => 'potensi-'.$c['slug']],
                    [
                        'potential_category_id' => $potCatPertanian->id,
                        'title' => $c['name'],
                        'summary' => "Kategori komoditas unggulan {$c['name']} Desa Kamiri (Data produksi aktual diisi Admin).",
                        'description' => "Komoditas {$c['name']} merupakan bagian dari potensi sektor {$c['sector']} di Desa Kamiri, Kecamatan Balusu, Kabupaten Barru. Data detail luas lahan dan kapasitas produksi wajib diisi sesuai pendataan resmi desa.",
                        'location' => 'Desa Kamiri, Kec. Balusu',
                        'production_note' => 'Data aktual sedang disiapkan Pemerintah Desa Kamiri',
                        'is_featured' => true,
                        'verification_status' => 'demo',
                        'is_demo' => true,
                    ]
                );
            }
        }
        Potential::firstOrCreate(
            ['slug' => 'peternakan-sapi-kambing-unggas-demo'],
            [
                'potential_category_id' => $potCatPeternakan->id,
                'title' => '[DEMO] Pengembangan Peternakan Rakyat',
                'summary' => '[DEMO] Potensi peternakan sapi, kambing, dan unggas warga Desa Kamiri.',
                'location' => 'Desa Kamiri',
                'production_note' => 'Data populasi ternak aktual diisi oleh Operator Data.',
                'is_featured' => false,
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        // UMKM & BUMDesa
        $umkm = Umkm::firstOrCreate(
            ['slug' => 'umkm-gula-merah-kamiri-demo'],
            [
                'business_name' => '[DEMO] Usaha Pengolahan Gula Merah & Hasil Kebun Kamiri',
                'owner_name' => '[DEMO] Pelaku UMKM Desa Kamiri (Diisi Admin)',
                'category' => 'Pangan & Olahan',
                'description' => '[DEMO] Contoh entri direktori UMKM Desa Kamiri. Operator Data dapat menambahkan profil UMKM asli beserta kontak WhatsApp pemesanan yang telah disetujui pemilik usaha.',
                'location' => 'Desa Kamiri, Kec. Balusu, Kab. Barru',
                'business_contact' => '0811-0000-0000 [DEMO]',
                'whatsapp_number' => '628110000000',
                'contact_approved' => true,
                'is_active' => true,
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );
        UmkmProduct::firstOrCreate(
            ['slug' => 'gula-merah-aren-kamiri-demo'],
            [
                'umkm_id' => $umkm->id,
                'name' => '[DEMO] Gula Merah Tradisional Kamiri',
                'commodity_category' => 'Gula Merah',
                'price' => 25000,
                'price_unit' => 'Kg / Kemasan [DEMO]',
                'description' => '[DEMO] Contoh halaman detail produk UMKM. Harga, deskripsi, dan foto asli produk diinput oleh Admin.',
                'is_available' => true,
                'is_demo' => true,
            ]
        );

        $bumdes = Bumdes::firstOrCreate(
            ['name' => 'BUMDesa Kamiri Mandiri [DEMO]'],
            [
                'legal_number' => 'AHU-BUMDES-KAMIRI [DEMO]',
                'director_name' => '[DEMO] Direktur BUMDesa (Diisi Admin)',
                'established_year' => 2022,
                'description' => '[DEMO] Badan Usaha Milik Desa Kamiri yang mengelola unit usaha produktif desa untuk mendukung kemandirian ekonomi dan PADes.',
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );
        BumdesUnit::firstOrCreate(
            ['bumdes_id' => $bumdes->id, 'unit_name' => '[DEMO] Unit Perdagangan Komoditas & Hasil Pertanian'],
            ['sector' => 'Agribisnis', 'manager_name' => '[DEMO] Pengelola Unit', 'description' => 'Menampung dan memasarkan komoditas petani Desa Kamiri.', 'status' => 'aktif', 'is_demo' => true]
        );

        // Wisata, Budaya Bugis & Kelompok Pemberdayaan
        Tourism::firstOrCreate(
            ['slug' => 'panorama-perbukitan-kamiri-demo'],
            [
                'name' => '[DEMO] Kawasan Panorama Alam & Agrowisata Desa Kamiri',
                'category' => 'Wisata Alam',
                'location' => 'Desa Kamiri, Kec. Balusu, Kab. Barru',
                'description' => '[DEMO] Potensi wisata alam perbukitan, persawahan, dan edukasi perkebunan lokal di Desa Kamiri. Lengkapi informasi rute, fasilitas, dan foto asli melalui Admin.',
                'facilities' => 'Area parkir, titik pandang alam (Lengkapi data resmi)',
                'opening_hours' => 'Setiap Hari 07.00 - 17.30 WITA',
                'latitude' => -4.3532000,
                'longitude' => 119.6345000,
                'is_demo' => true,
            ]
        );

        CulturalActivity::firstOrCreate(
            ['slug' => 'budaya-mappadendang-gotong-royong-bugis-demo'],
            [
                'name' => '[DEMO] Tradisi Gotong Royong & Budaya Bugis (Sipakatau, Sipakalebbi, Sipakainge)',
                'category' => 'Budaya Lokal',
                'schedule_info' => 'Musiman / Pasca Panen & Hari Besar Desa',
                'location' => 'Desa Kamiri, Kec. Balusu',
                'description' => '[DEMO] Pelestarian tradisi musyawarah masyarakat Bugis, syukuran panen, serta kuliner tradisional khas lokal Desa Kamiri.',
                'is_demo' => true,
            ]
        );

        CommunityGroup::firstOrCreate(
            ['name' => 'Forum Pemuda & Karang Taruna Kamiri [DEMO]'],
            ['category' => 'Pemuda', 'leader_name' => '[DEMO] Ketua Forum', 'activities' => 'Pelatihan digital desa, olahraga, dan aksi sosial.', 'is_active' => true, 'is_demo' => true]
        );
        CommunityGroup::firstOrCreate(
            ['name' => 'Kelompok Pemberdayaan Perempuan & PKK Kamiri [DEMO]'],
            ['category' => 'Perempuan', 'leader_name' => '[DEMO] Ketua Kelompok', 'activities' => 'Pengolahan produk UMKM pangan lokal dan ketahanan keluarga.', 'is_active' => true, 'is_demo' => true]
        );

        // 9. Peta Digital Desa (Kategori + Lokasi + Poligon Batas Demo)
        $mapCats = [
            'pemerintahan' => MapCategory::firstOrCreate(['slug' => 'kantor-pemerintahan'], ['name' => 'Kantor Pemerintahan', 'color_hex' => '#14532D', 'icon_name' => 'Landmark', 'sort_order' => 1]),
            'pendidikan' => MapCategory::firstOrCreate(['slug' => 'pendidikan'], ['name' => 'Sekolah / Pendidikan', 'color_hex' => '#2563EB', 'icon_name' => 'GraduationCap', 'sort_order' => 2]),
            'ibadah' => MapCategory::firstOrCreate(['slug' => 'tempat-ibadah'], ['name' => 'Tempat Ibadah', 'color_hex' => '#0D9488', 'icon_name' => 'Building2', 'sort_order' => 3]),
            'kesehatan' => MapCategory::firstOrCreate(['slug' => 'kesehatan'], ['name' => 'Fasilitas Kesehatan', 'color_hex' => '#DC2626', 'icon_name' => 'HeartPulse', 'sort_order' => 4]),
            'umkm' => MapCategory::firstOrCreate(['slug' => 'umkm'], ['name' => 'Lokasi UMKM', 'color_hex' => '#D4A853', 'icon_name' => 'Store', 'sort_order' => 5]),
            'pertanian' => MapCategory::firstOrCreate(['slug' => 'pertanian-perkebunan'], ['name' => 'Pertanian & Perkebunan', 'color_hex' => '#2E7D32', 'icon_name' => 'Sprout', 'sort_order' => 6]),
            'wisata' => MapCategory::firstOrCreate(['slug' => 'wisata'], ['name' => 'Lokasi Wisata', 'color_hex' => '#7C3AED', 'icon_name' => 'Mountain', 'sort_order' => 7]),
            'pembangunan' => MapCategory::firstOrCreate(['slug' => 'pembangunan'], ['name' => 'Lokasi Pembangunan', 'color_hex' => '#EA580C', 'icon_name' => 'HardHat', 'sort_order' => 8]),
        ];

        $mapPins = [
            ['cat' => 'pemerintahan', 'name' => '[DEMO] Kantor Pemerintah Desa Kamiri', 'lat' => -4.3550000, 'lng' => 119.6350000, 'desc' => 'Pusat pelayanan administrasi Pemerintah Desa Kamiri, Kec. Balusu, Kab. Barru. (Verifikasi koordinat GPS resmi melalui Admin).', 'url' => '/layanan'],
            ['cat' => 'kesehatan', 'name' => '[DEMO] Poskesdes / Puskesmas Pembantu Desa Kamiri', 'lat' => -4.3561000, 'lng' => 119.6362000, 'desc' => 'Fasilitas pelayanan kesehatan masyarakat desa.', 'url' => '/data/statistik'],
            ['cat' => 'pendidikan', 'name' => '[DEMO] Sekolah Dasar Wilayah Desa Kamiri', 'lat' => -4.3541000, 'lng' => 119.6338000, 'desc' => 'Fasilitas pendidikan dasar warga Kamiri.', 'url' => '/data/statistik'],
            ['cat' => 'ibadah', 'name' => '[DEMO] Masjid Jami Desa Kamiri', 'lat' => -4.3554000, 'lng' => 119.6347000, 'desc' => 'Sarana ibadah dan kegiatan keagamaan masyarakat.', 'url' => '/profil/geografis'],
            ['cat' => 'umkm', 'name' => '[DEMO] Sentra UMKM Gula Merah Kamiri', 'lat' => -4.3538000, 'lng' => 119.6371000, 'desc' => 'Lokasi pelaku usaha pengolahan produk lokal Desa Kamiri.', 'url' => '/potensi/umkm'],
            ['cat' => 'pertanian', 'name' => '[DEMO] Hamparan Pertanian & Perkebunan Kemiri', 'lat' => -4.3522000, 'lng' => 119.6328000, 'desc' => 'Kawasan komoditas pangan dan perkebunan rakyat.', 'url' => '/potensi/pertanian-perkebunan'],
            ['cat' => 'wisata', 'name' => '[DEMO] Titik Pandang Alam Kamiri', 'lat' => -4.3532000, 'lng' => 119.6345000, 'desc' => 'Potensi wisata alam perbukitan Desa Kamiri.', 'url' => '/potensi/wisata-budaya'],
            ['cat' => 'pembangunan', 'name' => '[DEMO] Proyek Jalan Usaha Tani 2026', 'lat' => -4.3545000, 'lng' => 119.6360000, 'desc' => 'Lokasi kegiatan pembangunan infrastruktur pertanian.', 'url' => '/transparansi/pembangunan'],
        ];
        foreach ($mapPins as $pin) {
            MapLocation::firstOrCreate(
                ['name' => $pin['name']],
                [
                    'map_category_id' => $mapCats[$pin['cat']]->id,
                    'address' => 'Desa Kamiri, Kec. Balusu, Kab. Barru',
                    'description' => $pin['desc'],
                    'latitude' => $pin['lat'],
                    'longitude' => $pin['lng'],
                    'related_url' => $pin['url'],
                    'is_active' => true,
                    'verification_status' => 'demo',
                    'is_demo' => true,
                ]
            );
        }

        MapBoundary::firstOrCreate(
            ['name' => '[DEMO] Batas Wilayah Indikatif Desa Kamiri (Ganti dengan GeoJSON Resmi)'],
            [
                'boundary_type' => 'desa',
                'geojson_coordinates' => [
                    [-4.3490, 119.6290],
                    [-4.3490, 119.6420],
                    [-4.3610, 119.6420],
                    [-4.3610, 119.6290],
                ],
                'stroke_color' => '#14532D',
                'fill_color' => '#2E7D32',
                'fill_opacity' => 0.14,
                'is_active' => true,
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        // 10. Partisipasi Masyarakat (Aspirasi Termoderasi, Survei, Musyawarah)
        CitizenAspiration::firstOrCreate(
            ['title' => '[DEMO] Usulan Peningkatan Penerangan Jalan Dusun'],
            [
                'sender_name' => 'Warga Desa Kamiri [DEMO]',
                'hamlet' => 'Dusun 1',
                'type' => 'usulan_pembangunan',
                'content' => '[DEMO] Contoh aspirasi warga yang telah lolos moderasi admin untuk dipublikasikan pada halaman Partisipasi Masyarakat.',
                'proposed_location' => 'Poros Jalan Desa Kamiri',
                'moderation_status' => 'approved',
                'admin_response' => 'Terima kasih atas masukannya. Usulan dicatat untuk pembahasan RKPDes berikutnya.',
                'moderated_at' => now(),
                'is_demo' => true,
            ]
        );

        $survey = PublicSurvey::firstOrCreate(
            ['slug' => 'indeks-kepuasan-pelayanan-kamiri-2026'],
            [
                'title' => '[DEMO] Survei Kepuasan Layanan Digital Pemerintah Desa Kamiri 2026',
                'survey_type' => 'survei',
                'description' => 'Partisipasi warga dalam menilai kemudahan layanan publik dan keterbukaan informasi desa.',
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->addDays(60)->toDateString(),
                'is_active' => true,
                'is_demo' => true,
            ]
        );
        SurveyQuestion::firstOrCreate(
            ['public_survey_id' => $survey->id, 'question_text' => 'Bagaimana kemudahan akses informasi dan layanan administrasi di Website Desa Kamiri?'],
            ['question_type' => 'choice', 'options' => ['Sangat Mudah', 'Mudah', 'Cukup', 'Perlu Perbaikan'], 'sort_order' => 1]
        );

        VillageMeeting::firstOrCreate(
            ['slug' => 'musyawarah-desa-rkpdes-2026-demo'],
            [
                'title' => '[DEMO] Musyawarah Desa Penetapan Prioritas Pembangunan',
                'meeting_date' => now()->addDays(14)->toDateString(),
                'start_time' => '09:30:00',
                'location' => 'Balai Kantor Desa Kamiri',
                'agenda_summary' => 'Pembahasan prioritas pembangunan infrastruktur tani, pemberdayaan UMKM, dan layanan publik digital.',
                'status' => 'terjadwal',
                'registration_open' => true,
                'is_demo' => true,
            ]
        );

        // 11. Chatbot Asisten Digital Desa Kamiri
        $knowledgeSeeds = [
            [
                'topic' => 'Profil & Identitas Desa Kamiri',
                'category' => 'Profil Desa',
                'keywords' => 'profil, identitas, alamat, kantor desa, kecamatan, kabupaten, kamiri, balusu, barru',
                'answer' => 'Desa Kamiri berada di Kecamatan Balusu, Kabupaten Barru, Provinsi Sulawesi Selatan, Indonesia. Website resmi Pemerintah Desa Kamiri mengusung konsep Smart Village: Desa Digital, Maju, Mandiri, Transparan, dan Berbudaya.',
                'source_reference' => 'Profil Resmi Desa Kamiri',
                'related_url' => '/profil/geografis',
            ],
            [
                'topic' => 'Sejarah & Asal-Usul Desa Kamiri',
                'category' => 'Sejarah',
                'keywords' => 'sejarah, asal-usul, asal usul, budaya, bugis, tradisi',
                'answer' => 'Informasi sejarah, asal-usul penamaan Desa Kamiri, serta kearifan lokal Bugis (Sipakatau, Sipakalebbi, Sipakainge) dapat dibaca lengkap pada halaman Sejarah Desa.',
                'source_reference' => 'Arsip Sejarah Desa Kamiri',
                'related_url' => '/profil/sejarah',
            ],
            [
                'topic' => 'Cara Mengajukan Surat Online & Melacak Permohonan',
                'category' => 'Pelayanan Publik',
                'keywords' => 'ajukan, daftar surat, cara buat surat, lacak, tracking, pin, registrasi',
                'answer' => 'Untuk mengajukan surat online: buka menu Layanan Publik -> Pengajuan Surat Online, pilih jenis surat, baca persyaratan & SOP, isi formulir, dan unggah dokumen. Anda akan memperoleh Nomor Registrasi dan PIN Verifikasi 6 digit untuk melacak status permohonan secara aman.',
                'source_reference' => 'SOP Pelayanan Publik Desa Kamiri',
                'related_url' => '/layanan/ajukan',
            ],
            [
                'topic' => 'PPID & Pengaduan Masyarakat',
                'category' => 'Transparansi & Pengaduan',
                'keywords' => 'ppid, pengaduan, lapor, aduan, keberatan, informasi publik, aspirasi',
                'answer' => 'Warga dapat mengakses Daftar Informasi Publik serta mengajukan Permohonan Informasi atau Keberatan melalui modul PPID Desa. Laporan keluhan maupun aspirasi dapat dikirim melalui menu Pengaduan Masyarakat (mendukung opsi identitas rahasia).',
                'source_reference' => 'PPID & Layanan Pengaduan Desa Kamiri',
                'related_url' => '/transparansi/ppid',
            ],
            [
                'topic' => 'Peta Digital & Lokasi Fasilitas Desa',
                'category' => 'Inovasi Digital',
                'keywords' => 'peta, lokasi, koordinat, batas wilayah, kantor, sekolah, masjid, puskesmas',
                'answer' => 'Peta Digital interaktif Desa Kamiri menampilkan titik lokasi kantor desa, fasilitas pendidikan, tempat ibadah, kesehatan, sentra UMKM, lahan pertanian/perkebunan, destinasi wisata, serta lokasi proyek pembangunan.',
                'source_reference' => 'Peta Spasial Desa Kamiri',
                'related_url' => '/peta-desa',
            ],
        ];
        foreach ($knowledgeSeeds as $k) {
            ChatbotKnowledge::firstOrCreate(
                ['topic' => $k['topic']],
                array_merge($k, ['is_active' => true, 'is_demo' => false])
            );
        }

        ChatbotFaq::firstOrCreate(
            ['question' => 'Apakah pengurusan surat keterangan di Desa Kamiri dikenakan biaya?'],
            ['answer' => 'Seluruh layanan penerbitan surat administrasi dasar desa sesuai ketentuan Pemerintah Desa Kamiri tidak dipungut biaya (Gratis Rp 0).', 'category' => 'Pelayanan', 'related_url' => '/layanan', 'sort_order' => 1]
        );
        ChatbotFaq::firstOrCreate(
            ['question' => 'Bagaimana cara melacak status permohonan surat?'],
            ['answer' => 'Gunakan Nomor Registrasi dan PIN 6 digit yang diberikan saat pengajuan pada halaman Lacak Permohonan agar privasi dokumen Anda tetap terlindungi.', 'category' => 'Pelayanan', 'related_url' => '/layanan/lacak', 'sort_order' => 2]
        );

        // 12. Pengaturan Website & Identitas Pengelola / Kebijakan Privasi
        $settings = [
            ['key' => 'editorial_team', 'group' => 'about', 'label' => 'Tim Redaksi & Pengelola Website', 'value' => 'Tim Pengelola Smart Village Pemerintah Desa Kamiri (Sekretariat Desa, Operator SID, Operator Pelayanan, PPID, dan Tim Redaksi Desa Kamiri), Kecamatan Balusu, Kabupaten Barru, Sulawesi Selatan.'],
            ['key' => 'privacy_policy', 'group' => 'legal', 'label' => 'Kebijakan Privasi & Perlindungan Data Pribadi', 'value' => 'Pemerintah Desa Kamiri berkomitmen melindungi data pribadi warga sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP) dan UU Keterbukaan Informasi Publik. Nomor Induk Kependudukan (NIK), Kartu Keluarga, foto KTP, dokumen persyaratan, serta nomor kontak pribadi pemohon disimpan dalam penyimpanan privat terenkripsi dan tidak pernah ditampilkan ke publik.'],
            ['key' => 'ppid_profile', 'group' => 'ppid', 'label' => 'Profil PPID Desa Kamiri', 'value' => 'Pejabat Pengelola Informasi dan Dokumentasi (PPID) Desa Kamiri bertugas mengelola, menyimpan, mendokumentasikan, dan melayani permohonan informasi publik secara cepat, tepat, dan transparan sesuai prinsip keterbukaan informasi publik desa.'],
            ['key' => 'social_facebook', 'group' => 'social', 'label' => 'Facebook Resmi Desa', 'value' => '#'],
            ['key' => 'social_instagram', 'group' => 'social', 'label' => 'Instagram Resmi Desa', 'value' => '#'],
            ['key' => 'social_youtube', 'group' => 'social', 'label' => 'YouTube Resmi Desa', 'value' => '#'],
        ];
        foreach ($settings as $st) {
            WebsiteSetting::firstOrCreate(
                ['key' => $st['key']],
                ['group' => $st['group'], 'label' => $st['label'], 'value' => $st['value'], 'type' => 'textarea', 'is_public' => true]
            );
        }
    }

    private function seedBudgetYear(int $year, array $sources, float $realizationRatio): void
    {
        $budget = Budget::firstOrCreate(
            ['fiscal_year' => $year],
            [
                'title' => "[DEMO] APBDes Desa Kamiri Tahun Anggaran {$year}",
                'regulation_number' => "PERDES/APBDes/{$year}-DEMO",
                'approved_at' => "{$year}-01-15",
                'summary' => "[DEMO] Data contoh struktur APBDes Tahun {$year} untuk demonstrasi dashboard transparansi dan perhitungan otomatis. Operator Keuangan wajib mengganti dengan angka resmi sesuai Perdes APBDes.",
                'status' => 'approved',
                'verification_status' => 'demo',
                'is_demo' => true,
            ]
        );

        // Pendapatan
        $catPendapatan = BudgetCategory::firstOrCreate(
            ['budget_id' => $budget->id, 'code' => '4.1'],
            ['type' => 'pendapatan', 'name' => 'Pendapatan Transfer & Asli Desa', 'sort_order' => 1]
        );
        $pendapatanItems = [
            ['desc' => 'Dana Desa (DDS) [DEMO]', 'source' => $sources['DDS']->id, 'amount' => 850000000],
            ['desc' => 'Alokasi Dana Desa (ADD) [DEMO]', 'source' => $sources['ADD']->id, 'amount' => 420000000],
            ['desc' => 'Pendapatan Asli Desa (PADes) [DEMO]', 'source' => $sources['PAD']->id, 'amount' => 35000000],
            ['desc' => 'Bantuan Keuangan Kabupaten/Provinsi [DEMO]', 'source' => $sources['PBK']->id, 'amount' => 75000000],
        ];
        foreach ($pendapatanItems as $pi) {
            $detail = BudgetDetail::firstOrCreate(
                ['budget_category_id' => $catPendapatan->id, 'description' => $pi['desc']],
                ['budget_funding_source_id' => $pi['source'], 'budget_amount' => $pi['amount'], 'is_demo' => true]
            );
            if ($detail->realizations()->count() === 0) {
                BudgetRealization::create([
                    'budget_detail_id' => $detail->id,
                    'realization_date' => "{$year}-03-20",
                    'quarter' => 1,
                    'amount' => round($pi['amount'] * $realizationRatio, 2),
                    'reference_number' => "DEMO-INC-{$year}-{$detail->id}",
                    'description' => '[DEMO] Pencairan pendapatan tahap berjalan',
                    'is_demo' => true,
                ]);
            }
        }

        // Belanja 5 Bidang Resmi
        $sectors = [
            ['code' => '5.1', 'sector' => 'Pemerintahan', 'name' => 'Bidang Penyelenggaraan Pemerintahan Desa', 'amount' => 440000000, 'source' => $sources['ADD']->id],
            ['code' => '5.2', 'sector' => 'Pembangunan', 'name' => 'Bidang Pelaksanaan Pembangunan Desa', 'amount' => 520000000, 'source' => $sources['DDS']->id],
            ['code' => '5.3', 'sector' => 'Pembinaan', 'name' => 'Bidang Pembinaan Kemasyarakatan', 'amount' => 145000000, 'source' => $sources['ADD']->id],
            ['code' => '5.4', 'sector' => 'Pemberdayaan', 'name' => 'Bidang Pemberdayaan Masyarakat', 'amount' => 195000000, 'source' => $sources['DDS']->id],
            ['code' => '5.5', 'sector' => 'Penanggulangan Bencana', 'name' => 'Bidang Penanggulangan Bencana, Darurat & Mendesak', 'amount' => 80000000, 'source' => $sources['DDS']->id],
        ];
        foreach ($sectors as $idx => $sec) {
            $cat = BudgetCategory::firstOrCreate(
                ['budget_id' => $budget->id, 'code' => $sec['code']],
                ['type' => 'belanja', 'name' => $sec['name'], 'sector' => $sec['sector'], 'sort_order' => $idx + 2]
            );
            $detail = BudgetDetail::firstOrCreate(
                ['budget_category_id' => $cat->id, 'description' => "[DEMO] Belanja {$sec['sector']}"],
                ['budget_funding_source_id' => $sec['source'], 'budget_amount' => $sec['amount'], 'is_demo' => true]
            );
            if ($detail->realizations()->count() === 0) {
                $totalReal = round($sec['amount'] * $realizationRatio, 2);
                BudgetRealization::create([
                    'budget_detail_id' => $detail->id,
                    'realization_date' => "{$year}-02-15",
                    'quarter' => 1,
                    'amount' => round($totalReal * 0.45, 2),
                    'reference_number' => "DEMO-EXP-{$year}-{$detail->id}-Q1",
                    'description' => '[DEMO] Realisasi Triwulan I',
                    'is_demo' => true,
                ]);
                BudgetRealization::create([
                    'budget_detail_id' => $detail->id,
                    'realization_date' => "{$year}-05-18",
                    'quarter' => 2,
                    'amount' => round($totalReal * 0.55, 2),
                    'reference_number' => "DEMO-EXP-{$year}-{$detail->id}-Q2",
                    'description' => '[DEMO] Realisasi Triwulan II',
                    'is_demo' => true,
                ]);
            }
        }

        // Pembiayaan
        $catPembiayaan = BudgetCategory::firstOrCreate(
            ['budget_id' => $budget->id, 'code' => '6.1'],
            ['type' => 'pembiayaan', 'name' => 'Pembiayaan Desa (SiLPA / Penyertaan Modal)', 'sort_order' => 7]
        );
        BudgetDetail::firstOrCreate(
            ['budget_category_id' => $catPembiayaan->id, 'description' => '[DEMO] Penyertaan Modal BUMDesa'],
            ['budget_funding_source_id' => $sources['PAD']->id, 'budget_amount' => 30000000, 'is_demo' => true]
        );

        BudgetDocument::firstOrCreate(
            ['budget_id' => $budget->id, 'title' => "[DEMO] Lampiran Ringkasan APBDes {$year}"],
            [
                'document_number' => "APBDES-{$year}-DEMO",
                'document_date' => "{$year}-01-20",
                'description' => '[DEMO] Unggah file PDF resmi APBDes melalui Dashboard Admin.',
                'is_demo' => true,
            ]
        );
    }
}
