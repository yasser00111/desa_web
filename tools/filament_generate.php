<?php

/**
 * Generator resource Filament untuk Website Desa Kamiri.
 *
 * Menghasilkan resource CRUD + halaman list (create/edit via modal) yang
 * konsisten untuk seluruh modul admin. Jalankan:
 *
 *     php tools/filament_generate.php
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$base = __DIR__.'/../app/Filament/Resources';

/**
 * Konfigurasi navigasi + hak akses per model.
 *
 * group      : grup navigasi Filament
 * label      : label menu
 * icon       : heroicon
 * permission : permission Spatie yang dibutuhkan
 * sort       : urutan menu
 * readonly   : benar jika hanya boleh dibaca
 * no_create  : sembunyikan tombol tambah
 */
$config = [
    // Profil & Pemerintahan
    'Village' => ['group' => 'Profil & Pemerintahan', 'label' => 'Identitas Desa', 'icon' => 'heroicon-o-building-office-2', 'permission' => 'manage_village_profile', 'sort' => 1],
    'VillageProfile' => ['group' => 'Profil & Pemerintahan', 'label' => 'Profil & Sambutan', 'icon' => 'heroicon-o-home-modern', 'permission' => 'manage_village_profile', 'sort' => 2],
    'VillageHistory' => ['group' => 'Profil & Pemerintahan', 'label' => 'Sejarah Desa', 'icon' => 'heroicon-o-book-open', 'permission' => 'manage_village_history', 'sort' => 3],
    'VillageVision' => ['group' => 'Profil & Pemerintahan', 'label' => 'Visi Desa', 'icon' => 'heroicon-o-eye', 'permission' => 'manage_village_profile', 'sort' => 4],
    'VillageMission' => ['group' => 'Profil & Pemerintahan', 'label' => 'Misi Desa', 'icon' => 'heroicon-o-list-bullet', 'permission' => 'manage_village_profile', 'sort' => 5],
    'VillageOfficial' => ['group' => 'Profil & Pemerintahan', 'label' => 'Aparatur Desa', 'icon' => 'heroicon-o-user-group', 'permission' => 'manage_village_officials', 'sort' => 6],
    'VillageInstitution' => ['group' => 'Profil & Pemerintahan', 'label' => 'Lembaga Desa', 'icon' => 'heroicon-o-building-library', 'permission' => 'manage_village_institutions', 'sort' => 7],
    'VillageBoundary' => ['group' => 'Profil & Pemerintahan', 'label' => 'Batas Wilayah', 'icon' => 'heroicon-o-map', 'permission' => 'manage_village_profile', 'sort' => 8],

    // Data Desa & SID
    'VillageStatistic' => ['group' => 'Data Desa & SID', 'label' => 'Statistik Desa', 'icon' => 'heroicon-o-chart-bar', 'permission' => 'manage_statistics', 'sort' => 1],
    'PopulationStatistic' => ['group' => 'Data Desa & SID', 'label' => 'Statistik Penduduk', 'icon' => 'heroicon-o-users', 'permission' => 'manage_statistics', 'sort' => 2],
    'VillageDataCategory' => ['group' => 'Data Desa & SID', 'label' => 'Kategori Data SID', 'icon' => 'heroicon-o-folder', 'permission' => 'manage_sid_data', 'sort' => 3],
    'VillageDataRecord' => ['group' => 'Data Desa & SID', 'label' => 'Data SID', 'icon' => 'heroicon-o-circle-stack', 'permission' => 'manage_sid_data', 'sort' => 4],
    'VillageGroup' => ['group' => 'Data Desa & SID', 'label' => 'Dusun & Kelompok', 'icon' => 'heroicon-o-home', 'permission' => 'manage_sid_data', 'sort' => 5],
    'VillageIndex' => ['group' => 'Data Desa & SID', 'label' => 'Indeks Desa', 'icon' => 'heroicon-o-chart-pie', 'permission' => 'manage_village_indexes', 'sort' => 6],
    'VillageIndexIndicator' => ['group' => 'Data Desa & SID', 'label' => 'Indikator Indeks Desa', 'icon' => 'heroicon-o-adjustments-horizontal', 'permission' => 'manage_village_indexes', 'sort' => 7],

    // Transparansi & Pembangunan
    'Budget' => ['group' => 'Transparansi & Pembangunan', 'label' => 'APBDes', 'icon' => 'heroicon-o-banknotes', 'permission' => 'manage_budgets', 'sort' => 1],
    'BudgetCategory' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Kategori Anggaran', 'icon' => 'heroicon-o-rectangle-group', 'permission' => 'manage_budgets', 'sort' => 2],
    'BudgetDetail' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Rincian Anggaran', 'icon' => 'heroicon-o-list-bullet', 'permission' => 'manage_budgets', 'sort' => 3],
    'BudgetRealization' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Realisasi Anggaran', 'icon' => 'heroicon-o-arrow-trending-up', 'permission' => 'manage_realizations', 'sort' => 4],
    'BudgetFundingSource' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Sumber Dana', 'icon' => 'heroicon-o-banknotes', 'permission' => 'manage_budgets', 'sort' => 5],
    'BudgetDocument' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Dokumen APBDes', 'icon' => 'heroicon-o-document-text', 'permission' => 'manage_budgets', 'sort' => 6],
    'PlanningDocument' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Dokumen Perencanaan', 'icon' => 'heroicon-o-document-chart-bar', 'permission' => 'manage_planning_documents', 'sort' => 7],
    'DevelopmentProject' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Proyek Pembangunan', 'icon' => 'heroicon-o-wrench-screwdriver', 'permission' => 'manage_development_projects', 'sort' => 8],
    'DevelopmentProgress' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Progres Pembangunan', 'icon' => 'heroicon-o-chart-bar-square', 'permission' => 'manage_development_projects', 'sort' => 9],
    'DevelopmentDocument' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Dokumen Pembangunan', 'icon' => 'heroicon-o-document', 'permission' => 'manage_development_projects', 'sort' => 10],
    'DevelopmentPhoto' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Foto Pembangunan', 'icon' => 'heroicon-o-photo', 'permission' => 'manage_development_projects', 'sort' => 11],
    'PublicInformationCategory' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Kategori Informasi PPID', 'icon' => 'heroicon-o-folder-open', 'permission' => 'manage_ppid_documents', 'sort' => 12],
    'PpidDocument' => ['group' => 'Transparansi & Pembangunan', 'label' => 'Dokumen PPID', 'icon' => 'heroicon-o-document-arrow-down', 'permission' => 'manage_ppid_documents', 'sort' => 13],

    // Pelayanan & PPID
    'Service' => ['group' => 'Pelayanan & PPID', 'label' => 'Layanan Publik', 'icon' => 'heroicon-o-clipboard-document-list', 'permission' => 'manage_services', 'sort' => 1],
    'ServiceRequirement' => ['group' => 'Pelayanan & PPID', 'label' => 'Persyaratan Layanan', 'icon' => 'heroicon-o-check-badge', 'permission' => 'manage_services', 'sort' => 2],
    'ServiceProcedure' => ['group' => 'Pelayanan & PPID', 'label' => 'SOP Layanan', 'icon' => 'heroicon-o-numbered-list', 'permission' => 'manage_services', 'sort' => 3],
    'ServiceTemplate' => ['group' => 'Pelayanan & PPID', 'label' => 'Template Surat', 'icon' => 'heroicon-o-document-text', 'permission' => 'manage_services', 'sort' => 4],
    'ServiceRequest' => ['group' => 'Pelayanan & PPID', 'label' => 'Permohonan Surat', 'icon' => 'heroicon-o-inbox-arrow-down', 'permission' => 'process_service_requests', 'sort' => 5],
    'ServiceRequestFile' => ['group' => 'Pelayanan & PPID', 'label' => 'Berkas Permohonan', 'icon' => 'heroicon-o-paper-clip', 'permission' => 'process_service_requests', 'sort' => 6],
    'ServiceStatusHistory' => ['group' => 'Pelayanan & PPID', 'label' => 'Riwayat Status Permohonan', 'icon' => 'heroicon-o-clock', 'permission' => 'process_service_requests', 'sort' => 7],
    'Complaint' => ['group' => 'Pelayanan & PPID', 'label' => 'Pengaduan Masyarakat', 'icon' => 'heroicon-o-megaphone', 'permission' => 'manage_complaints', 'sort' => 8],
    'ComplaintResponse' => ['group' => 'Pelayanan & PPID', 'label' => 'Tanggapan Pengaduan', 'icon' => 'heroicon-o-chat-bubble-left-right', 'permission' => 'manage_complaints', 'sort' => 9],
    'PpidRequest' => ['group' => 'Pelayanan & PPID', 'label' => 'Permohonan Informasi PPID', 'icon' => 'heroicon-o-envelope-open', 'permission' => 'process_ppid_requests', 'sort' => 10],
    'PpidRequestHistory' => ['group' => 'Pelayanan & PPID', 'label' => 'Riwayat PPID', 'icon' => 'heroicon-o-clock', 'permission' => 'process_ppid_requests', 'sort' => 11],

    // Potensi & Ekonomi Desa
    'PotentialCategory' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Kategori Potensi', 'icon' => 'heroicon-o-tag', 'permission' => 'manage_potentials', 'sort' => 1],
    'Potential' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Potensi Desa', 'icon' => 'heroicon-o-sparkles', 'permission' => 'manage_potentials', 'sort' => 2],
    'AgricultureGroup' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Kelompok Tani', 'icon' => 'heroicon-o-user-group', 'permission' => 'manage_agriculture', 'sort' => 3],
    'AgricultureCommodity' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Komoditas Pertanian', 'icon' => 'heroicon-o-beaker', 'permission' => 'manage_agriculture', 'sort' => 4],
    'Umkm' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'UMKM', 'icon' => 'heroicon-o-shopping-bag', 'permission' => 'manage_umkm_bumdes', 'sort' => 5],
    'UmkmProduct' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Produk UMKM', 'icon' => 'heroicon-o-cube', 'permission' => 'manage_umkm_bumdes', 'sort' => 6],
    'Bumdes' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'BUMDesa', 'icon' => 'heroicon-o-building-storefront', 'permission' => 'manage_umkm_bumdes', 'sort' => 7],
    'BumdesUnit' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Unit Usaha BUMDesa', 'icon' => 'heroicon-o-squares-2x2', 'permission' => 'manage_umkm_bumdes', 'sort' => 8],
    'Tourism' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Wisata Desa', 'icon' => 'heroicon-o-map-pin', 'permission' => 'manage_tourism_culture', 'sort' => 9],
    'CulturalActivity' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Budaya & Tradisi', 'icon' => 'heroicon-o-musical-note', 'permission' => 'manage_tourism_culture', 'sort' => 10],
    'CommunityGroup' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Kelompok Masyarakat', 'icon' => 'heroicon-o-users', 'permission' => 'manage_tourism_culture', 'sort' => 11],
    'MapCategory' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Kategori Peta', 'icon' => 'heroicon-o-map', 'permission' => 'manage_digital_maps', 'sort' => 12],
    'MapLocation' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Lokasi Peta Digital', 'icon' => 'heroicon-o-map-pin', 'permission' => 'manage_digital_maps', 'sort' => 13],
    'MapBoundary' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Batas Wilayah Peta', 'icon' => 'heroicon-o-globe-alt', 'permission' => 'manage_digital_maps', 'sort' => 14],
    'ExternalServiceLink' => ['group' => 'Potensi & Ekonomi Desa', 'label' => 'Integrasi Layanan', 'icon' => 'heroicon-o-link', 'permission' => 'manage_settings', 'sort' => 15],

    // Berita, Agenda & Multimedia
    'News' => ['group' => 'Berita, Agenda & Multimedia', 'label' => 'Berita', 'icon' => 'heroicon-o-newspaper', 'permission' => 'manage_news', 'sort' => 1],
    'NewsCategory' => ['group' => 'Berita, Agenda & Multimedia', 'label' => 'Kategori Berita', 'icon' => 'heroicon-o-tag', 'permission' => 'manage_news', 'sort' => 2],
    'Agenda' => ['group' => 'Berita, Agenda & Multimedia', 'label' => 'Agenda Desa', 'icon' => 'heroicon-o-calendar-days', 'permission' => 'manage_agendas', 'sort' => 3],
    'Gallery' => ['group' => 'Berita, Agenda & Multimedia', 'label' => 'Galeri', 'icon' => 'heroicon-o-photo', 'permission' => 'manage_galleries', 'sort' => 4],
    'GalleryCategory' => ['group' => 'Berita, Agenda & Multimedia', 'label' => 'Kategori Galeri', 'icon' => 'heroicon-o-tag', 'permission' => 'manage_galleries', 'sort' => 5],
    'MediaFile' => ['group' => 'Berita, Agenda & Multimedia', 'label' => 'Berkas Media', 'icon' => 'heroicon-o-folder', 'permission' => 'manage_galleries', 'sort' => 6],

    // Partisipasi & Asisten
    'CitizenAspiration' => ['group' => 'Partisipasi & Asisten', 'label' => 'Aspirasi Warga', 'icon' => 'heroicon-o-chat-bubble-bottom-center-text', 'permission' => 'moderate_aspirations', 'sort' => 1],
    'PublicSurvey' => ['group' => 'Partisipasi & Asisten', 'label' => 'Survei Masyarakat', 'icon' => 'heroicon-o-clipboard-document-check', 'permission' => 'manage_surveys_meetings', 'sort' => 2],
    'SurveyQuestion' => ['group' => 'Partisipasi & Asisten', 'label' => 'Pertanyaan Survei', 'icon' => 'heroicon-o-question-mark-circle', 'permission' => 'manage_surveys_meetings', 'sort' => 3],
    'SurveyAnswer' => ['group' => 'Partisipasi & Asisten', 'label' => 'Jawaban Survei', 'icon' => 'heroicon-o-chart-bar', 'permission' => 'manage_surveys_meetings', 'sort' => 4, 'readonly' => true],
    'VillageMeeting' => ['group' => 'Partisipasi & Asisten', 'label' => 'Musyawarah Desa', 'icon' => 'heroicon-o-user-group', 'permission' => 'manage_surveys_meetings', 'sort' => 5],
    'MeetingParticipant' => ['group' => 'Partisipasi & Asisten', 'label' => 'Peserta Musyawarah', 'icon' => 'heroicon-o-identification', 'permission' => 'manage_surveys_meetings', 'sort' => 6],
    'MeetingDocument' => ['group' => 'Partisipasi & Asisten', 'label' => 'Dokumen Musyawarah', 'icon' => 'heroicon-o-document', 'permission' => 'manage_surveys_meetings', 'sort' => 7],
    'ChatbotKnowledge' => ['group' => 'Partisipasi & Asisten', 'label' => 'Basis Pengetahuan Chatbot', 'icon' => 'heroicon-o-cpu-chip', 'permission' => 'manage_chatbot', 'sort' => 8],
    'ChatbotFaq' => ['group' => 'Partisipasi & Asisten', 'label' => 'FAQ Chatbot', 'icon' => 'heroicon-o-question-mark-circle', 'permission' => 'manage_chatbot', 'sort' => 9],
    'ChatbotConversation' => ['group' => 'Partisipasi & Asisten', 'label' => 'Percakapan Chatbot', 'icon' => 'heroicon-o-chat-bubble-left-right', 'permission' => 'manage_chatbot', 'sort' => 10, 'readonly' => true],
    'ChatbotMessage' => ['group' => 'Partisipasi & Asisten', 'label' => 'Pesan Chatbot', 'icon' => 'heroicon-o-chat-bubble-left', 'permission' => 'manage_chatbot', 'sort' => 11, 'readonly' => true, 'no_create' => true],

    // Sistem & Evaluasi Lomba
    'AuditLog' => ['group' => 'Sistem & Evaluasi Lomba', 'label' => 'Audit Log', 'icon' => 'heroicon-o-shield-check', 'permission' => 'view_audit_logs', 'sort' => 3, 'readonly' => true, 'no_create' => true],
    'LoginHistory' => ['group' => 'Sistem & Evaluasi Lomba', 'label' => 'Riwayat Login', 'icon' => 'heroicon-o-key', 'permission' => 'view_audit_logs', 'sort' => 4, 'readonly' => true, 'no_create' => true],
    'BackupLog' => ['group' => 'Sistem & Evaluasi Lomba', 'label' => 'Backup Database', 'icon' => 'heroicon-o-circle-stack', 'permission' => 'manage_backups', 'sort' => 5, 'readonly' => true, 'no_create' => true],
    'WebsiteSetting' => ['group' => 'Sistem & Evaluasi Lomba', 'label' => 'Pengaturan Website', 'icon' => 'heroicon-o-cog-6-tooth', 'permission' => 'manage_settings', 'sort' => 6],
    'CompetitionAspect' => ['group' => 'Sistem & Evaluasi Lomba', 'label' => 'Aspek Evaluasi Lomba', 'icon' => 'heroicon-o-trophy', 'permission' => 'manage_competition_evaluation', 'sort' => 7],
    'CompetitionIndicator' => ['group' => 'Sistem & Evaluasi Lomba', 'label' => 'Indikator Evaluasi', 'icon' => 'heroicon-o-clipboard-document-list', 'permission' => 'manage_competition_evaluation', 'sort' => 8],
    'CompetitionEvaluation' => ['group' => 'Sistem & Evaluasi Lomba', 'label' => 'Hasil Evaluasi Lomba', 'icon' => 'heroicon-o-check-circle', 'permission' => 'manage_competition_evaluation', 'sort' => 9],
];

// Kolom yang tidak boleh muncul di form/table karena sensitif.
$sensitive = [
    'tracking_pin_hash', 'password', 'remember_token', 'two_factor_secret',
    'two_factor_recovery_codes', 'two_factor_confirmed_at',
    'app_authentication_secret', 'app_authentication_recovery_codes',
    'email_verified_at', 'old_values', 'new_values',
];

$skipAlways = ['id', 'created_at', 'updated_at', 'deleted_at'];

$booleanColumns = [
    'is_demo', 'is_active', 'is_public', 'is_published', 'is_featured',
    'is_online_enabled', 'contact_approved', 'show_nip_public',
    'requires_external_verification', 'external_verified', 'registration_open',
    'requires_file_upload', 'is_mandatory', 'is_anonymous', 'is_available',
    'is_official_village_media', 'is_public_to_reporter', 'is_available',
];

$richColumns = [
    'content', 'description', 'summary', 'answer', 'sop_description', 'tasks',
    'duties_description', 'about_summary', 'head_greeting', 'vision_text',
    'elaboration', 'geographic_condition', 'demographic_summary', 'climate_info',
    'agenda_summary', 'result_summary', 'admin_response', 'response_text',
    'decision_notes', 'activities', 'empowerment_program', 'production_note',
    'information_requested', 'purpose',
];

$jsonColumns = [
    'gallery_paths', 'form_payload', 'age_groups', 'education_levels',
    'occupations', 'economic_conditions', 'health_indicators', 'metadata',
    'options', 'references', 'facilities', 'geojson_coordinates',
    'old_values', 'new_values',
];

$statusOptions = [
    'News.status' => ['draft' => 'Draft', 'published' => 'Dipublikasikan'],
    'Agenda.status' => ['terjadwal' => 'Terjadwal', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'],
    'Budget.status' => ['draft' => 'Draft', 'approved' => 'Disahkan', 'revised' => 'Direvisi', 'final' => 'Final'],
    'ServiceRequest.status' => ['menunggu' => 'Menunggu', 'diverifikasi' => 'Diverifikasi', 'perlu_perbaikan' => 'Perlu Perbaikan', 'diproses' => 'Diproses', 'disetujui' => 'Disetujui', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'],
    'Complaint.status' => ['diterima' => 'Diterima', 'diverifikasi' => 'Diverifikasi', 'ditindaklanjuti' => 'Ditindaklanjuti', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'],
    'PpidRequest.status' => ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'],
    'CitizenAspiration.moderation_status' => ['pending' => 'Menunggu Moderasi', 'approved' => 'Dipublikasikan', 'rejected' => 'Ditolak'],
    'DevelopmentProject.status' => ['direncanakan' => 'Direncanakan', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'ditunda' => 'Ditunda'],
    'PlanningDocument.document_type' => [
        'RPJM_DESA' => 'RPJM Desa', 'RKP_DESA' => 'RKP Desa', 'APBDES' => 'APBDes',
        'PERDES' => 'Peraturan Desa', 'PERKADES' => 'Peraturan Kepala Desa',
        'LAPORAN_REALISASI' => 'Laporan Realisasi', 'LAPORAN_KINERJA' => 'Laporan Kinerja',
        'DOKUMEN_MUSYAWARAH' => 'Dokumen Musyawarah', 'LAINNYA' => 'Dokumen Lainnya',
    ],
    'SurveyQuestion.question_type' => ['choice' => 'Pilihan', 'rating' => 'Rating', 'text' => 'Teks'],
    'WebsiteSetting.type' => ['text' => 'Teks', 'textarea' => 'Teks Panjang', 'boolean' => 'Boolean', 'json' => 'JSON'],
    'PublicInformationCategory.classification' => ['berkala' => 'Berkala', 'serta_merta' => 'Serta-Merta', 'setiap_saat' => 'Setiap Saat', 'dikecualikan' => 'Dikecualikan'],
    'MapBoundary.boundary_type' => ['desa' => 'Desa', 'dusun' => 'Dusun', 'zona' => 'Zona'],
    'VillageDataRecord.verification_status' => ['demo' => 'DEMO', 'draft' => 'Draft', 'verified' => 'Terverifikasi'],
    'CompetitionEvaluation.status' => ['belum_tersedia' => 'Belum Tersedia', 'belum_lengkap' => 'Belum Lengkap', 'lengkap' => 'Lengkap', 'perlu_verifikasi' => 'Perlu Verifikasi'],
];

$verificationStatus = ['demo' => 'DEMO', 'draft' => 'Draft', 'verified' => 'Terverifikasi'];

$usedForm = [];
$usedTable = [];

function headline(string $column): string
{
    // Label Indonesia eksplisit per kolom agar panel admin konsisten dan mudah
    // dipahami oleh aparatur desa.
    $labels = [
        'about_summary' => 'Ringkasan Profil',
        'activities' => 'Aktivitas',
        'actor' => 'Pelaku',
        'actor_id' => 'Pelaku',
        'address' => 'Alamat',
        'adjacent_area' => 'Wilayah Berbatasan',
        'admin_response' => 'Tanggapan Admin',
        'age_groups' => 'Kelompok Usia',
        'agenda_summary' => 'Ringkasan Agenda',
        'agriculture_group_id' => 'Kelompok Tani',
        'amount' => 'Jumlah',
        'annual_revenue' => 'Pendapatan Tahunan',
        'answer' => 'Jawaban',
        'answer_value' => 'Nilai Jawaban',
        'applicant_address' => 'Alamat Pemohon',
        'applicant_contact_encrypted' => 'Kontak Pemohon (terenkripsi)',
        'applicant_email' => 'Email Pemohon',
        'applicant_name' => 'Nama Pemohon',
        'applicant_nik_encrypted' => 'NIK Pemohon (terenkripsi)',
        'applicant_phone_encrypted' => 'Telepon Pemohon (terenkripsi)',
        'approved_at' => 'Disetujui Pada',
        'approved_by' => 'Disetujui Oleh',
        'area_hectares' => 'Luas (ha)',
        'assigned_to' => 'Ditugaskan Kepada',
        'attendance_status' => 'Status Kehadiran',
        'auditable_type' => 'Jenis Objek',
        'author' => 'Penulis',
        'author_id' => 'Penulis',
        'author_name' => 'Nama Penulis',
        'auto_check_key' => 'Kunci Pemeriksaan Otomatis',
        'backed_up_at' => 'Waktu Backup',
        'boundary_type' => 'Jenis Batas',
        'budget_amount' => 'Jumlah Anggaran',
        'budget_category_id' => 'Kategori Anggaran',
        'budget_detail_id' => 'Rincian Anggaran',
        'budget_funding_source_id' => 'Sumber Dana',
        'budget_id' => 'APBDes',
        'bumdes_id' => 'BUMDesa',
        'business_contact' => 'Kontak Usaha',
        'business_name' => 'Nama Usaha',
        'capital_amount' => 'Jumlah Modal',
        'caption' => 'Keterangan Foto',
        'captured_at' => 'Waktu Diambil',
        'category' => 'Kategori',
        'category_id' => 'Kategori',
        'changed_at' => 'Diubah Pada',
        'changed_by' => 'Diubah Oleh',
        'chatbot_conversation_id' => 'Percakapan Chatbot',
        'classification' => 'Klasifikasi',
        'climate_info' => 'Kondisi Iklim',
        'code' => 'Kode',
        'color_hex' => 'Kode Warna (Hex)',
        'commodity_category' => 'Kategori Komoditas',
        'competition_aspect_id' => 'Aspek Lomba',
        'competition_indicator_id' => 'Indikator Lomba',
        'complaint_id' => 'Pengaduan',
        'completed_at' => 'Selesai Pada',
        'contact_approved' => 'Kontak Disetujui',
        'contact_encrypted' => 'Kontak (terenkripsi)',
        'content' => 'Konten',
        'country' => 'Negara',
        'created_by' => 'Dibuat Oleh',
        'decision_notes' => 'Catatan Keputusan',
        'decree_number' => 'Nomor SK',
        'delivery_method' => 'Metode Penyampaian',
        'demographic_summary' => 'Ringkasan Demografi',
        'department' => 'Departemen',
        'description' => 'Deskripsi',
        'development_project_id' => 'Proyek Pembangunan',
        'dimension' => 'Dimensi',
        'direction' => 'Arah',
        'director_name' => 'Nama Direktur',
        'disk' => 'Disk Penyimpanan',
        'display_order' => 'Urutan Tampil',
        'district' => 'Kecamatan',
        'document_date' => 'Tanggal Dokumen',
        'document_label' => 'Label Dokumen',
        'document_number' => 'Nomor Dokumen',
        'document_type' => 'Jenis Dokumen',
        'documentation_path' => 'Berkas Dokumentasi',
        'download_count' => 'Jumlah Unduhan',
        'duties_description' => 'Uraian Tugas',
        'economic_conditions' => 'Kondisi Ekonomi',
        'education_levels' => 'Tingkat Pendidikan',
        'elaboration' => 'Penjabaran',
        'elevation_mdpl' => 'Ketinggian (mdpl)',
        'email' => 'Email',
        'empowerment_program' => 'Program Pemberdayaan',
        'end_date' => 'Tanggal Selesai',
        'end_time' => 'Waktu Selesai',
        'established_year' => 'Tahun Berdiri',
        'estimated_duration' => 'Estimasi Durasi',
        'event' => 'Acara',
        'event_date' => 'Tanggal Acara',
        'evidence_disk' => 'Disk Bukti',
        'evidence_file_path' => 'Berkas Bukti',
        'evidence_notes' => 'Catatan Bukti',
        'excerpt' => 'Ringkasan',
        'execution_year' => 'Tahun Pelaksanaan',
        'executor' => 'Pelaksana',
        'external_verified' => 'Terverifikasi Eksternal',
        'facilities' => 'Fasilitas',
        'female_count' => 'Jumlah Perempuan',
        'file_name' => 'Nama Berkas',
        'file_path' => 'Berkas',
        'file_size' => 'Ukuran Berkas',
        'file_size_bytes' => 'Ukuran Berkas (byte)',
        'fill_color' => 'Warna Isi',
        'fill_opacity' => 'Opasitas Isi',
        'financial_percentage' => 'Persentase Keuangan',
        'fiscal_year' => 'Tahun Anggaran',
        'focus_commodity' => 'Komoditas Unggulan',
        'form_payload' => 'Data Formulir',
        'funding_source' => 'Sumber Dana',
        'gallery_category_id' => 'Kategori Galeri',
        'gallery_paths' => 'Daftar Foto Galeri',
        'generated_letter_path' => 'Surat Terbit',
        'geographic_condition' => 'Kondisi Geografis',
        'geojson_coordinates' => 'Koordinat GeoJSON',
        'group' => 'Kelompok',
        'group_id' => 'Kelompok',
        'group_type' => 'Jenis Kelompok',
        'guard_name' => 'Guard',
        'hamlet' => 'Dusun',
        'hamlet_count' => 'Jumlah Dusun',
        'handled_by' => 'Ditangani Oleh',
        'harvest_period' => 'Masa Panen',
        'head_greeting' => 'Sambutan Kepala Desa',
        'head_name' => 'Nama Kepala Desa',
        'head_photo_path' => 'Foto Kepala Desa',
        'head_title' => 'Jabatan Kepala Desa',
        'health_indicators' => 'Indikator Kesehatan',
        'hero_description' => 'Deskripsi Hero',
        'hero_image_path' => 'Gambar Hero',
        'hero_subtitle' => 'Subjudul Hero',
        'hero_title' => 'Judul Hero',
        'household_count' => 'Jumlah KK',
        'html_template' => 'Template HTML',
        'icon_name' => 'Nama Ikon',
        'ike_score' => 'Skor IKE',
        'ikl_score' => 'Skor IKL',
        'iks_score' => 'Skor IKS',
        'image_path' => 'Gambar',
        'index_type' => 'Jenis Indeks',
        'indicator_id' => 'Indikator',
        'indicator_name' => 'Nama Indikator',
        'information_requested' => 'Informasi yang Diminta',
        'institution_or_role' => 'Lembaga / Jabatan',
        'ip_address' => 'Alamat IP',
        'is_active' => 'Aktif',
        'is_anonymous' => 'Anonim',
        'is_available' => 'Tersedia',
        'is_demo' => 'Data DEMO',
        'is_featured' => 'Unggulan',
        'is_mandatory' => 'Wajib',
        'is_official_village_media' => 'Media Resmi Desa',
        'is_online_enabled' => 'Layanan Online Aktif',
        'is_public' => 'Publik',
        'is_public_to_reporter' => 'Dapat Dilihat Pelapor',
        'is_published' => 'Dipublikasikan',
        'key' => 'Kunci',
        'keywords' => 'Kata Kunci',
        'label' => 'Label',
        'land_area_ha' => 'Luas Lahan (ha)',
        'last_checked_at' => 'Terakhir Diperiksa',
        'last_message_at' => 'Pesan Terakhir',
        'latitude' => 'Lintang',
        'leader_name' => 'Nama Ketua',
        'legal_number' => 'Nomor Legalitas',
        'letter_number_format' => 'Format Nomor Surat',
        'location' => 'Lokasi',
        'logged_in_at' => 'Waktu Login',
        'login_histories_count' => 'Jumlah Riwayat Login',
        'logo_path' => 'Logo',
        'longitude' => 'Bujur',
        'male_count' => 'Jumlah Laki-laki',
        'manager_name' => 'Nama Pengelola',
        'map_category_id' => 'Kategori Peta',
        'matched_official_source' => 'Sumber Resmi yang Cocok',
        'max_score' => 'Skor Maksimal',
        'media_type' => 'Jenis Media',
        'meeting_date' => 'Tanggal Musyawarah',
        'meeting_id' => 'Musyawarah',
        'member_count' => 'Jumlah Anggota',
        'message' => 'Pesan',
        'metadata' => 'Metadata',
        'metric_key' => 'Kunci Metrik',
        'metric_value' => 'Nilai Metrik',
        'mfa_used' => 'Menggunakan MFA',
        'mime_type' => 'Tipe MIME',
        'moderated_at' => 'Dimoderasi Pada',
        'moderated_by' => 'Dimoderasi Oleh',
        'moderation_status' => 'Status Moderasi',
        'module_group' => 'Grup Modul',
        'name' => 'Nama',
        'news_category_id' => 'Kategori Berita',
        'nip_nik_internal' => 'NIP/NIK Internal',
        'note' => 'Catatan',
        'notes' => 'Catatan',
        'occupations' => 'Pekerjaan',
        'office_address' => 'Alamat Kantor',
        'official_fee' => 'Biaya Resmi',
        'official_letter_number' => 'Nomor Surat Resmi',
        'opening_hours' => 'Jam Operasional',
        'operator_notes' => 'Catatan Operator',
        'options' => 'Pilihan',
        'organizer' => 'Penyelenggara',
        'original_filename' => 'Nama Berkas Asli',
        'owner_name' => 'Nama Pemilik',
        'pad_contribution' => 'Kontribusi PAD',
        'parent_id' => 'Induk',
        'participant_name' => 'Nama Peserta',
        'password' => 'Kata Sandi',
        'period' => 'Periode',
        'period_year' => 'Tahun Periode',
        'permissions' => 'Hak Akses',
        'phone' => 'Telepon',
        'photo_path' => 'Foto',
        'photographer' => 'Fotografer',
        'physical_percentage' => 'Persentase Fisik',
        'planting_season' => 'Musim Tanam',
        'population_count' => 'Jumlah Penduduk',
        'position' => 'Jabatan',
        'postal_code' => 'Kode Pos',
        'potential_category_id' => 'Kategori Potensi',
        'ppid_request_id' => 'Permohonan PPID',
        'price' => 'Harga',
        'price_unit' => 'Satuan Harga',
        'production_note' => 'Catatan Produksi',
        'production_volume_note' => 'Catatan Volume Produksi',
        'program_code' => 'Kode Program',
        'progress_percentage' => 'Persentase Progres',
        'project_id' => 'Proyek',
        'proposed_location' => 'Usulan Lokasi',
        'province' => 'Provinsi',
        'public_information_category_id' => 'Kategori Informasi PPID',
        'public_survey_id' => 'Survei',
        'published_at' => 'Dipublikasikan Pada',
        'published_date' => 'Tanggal Terbit',
        'purpose' => 'Tujuan',
        'quarter' => 'Triwulan',
        'question' => 'Pertanyaan',
        'question_id' => 'Pertanyaan',
        'question_text' => 'Teks Pertanyaan',
        'question_type' => 'Jenis Pertanyaan',
        'realization_date' => 'Tanggal Realisasi',
        'recommendation' => 'Rekomendasi',
        'recorded_at' => 'Waktu Pencatatan',
        'recorded_by' => 'Dicatat Oleh',
        'reference_number' => 'Nomor Referensi',
        'references' => 'Referensi',
        'regency' => 'Kabupaten',
        'registration_number' => 'Nomor Registrasi',
        'registration_open' => 'Pendaftaran Dibuka',
        'regulation_number' => 'Nomor Peraturan',
        'related_url' => 'URL Terkait',
        'report_date' => 'Tanggal Laporan',
        'reported_by' => 'Dilaporkan Oleh',
        'reporter_contact_encrypted' => 'Kontak Pelapor (terenkripsi)',
        'reporter_name' => 'Nama Pelapor',
        'request_number' => 'Nomor Permohonan',
        'request_type' => 'Jenis Permohonan',
        'requirement_name' => 'Nama Persyaratan',
        'requires_external_verification' => 'Perlu Verifikasi Eksternal',
        'requires_file_upload' => 'Perlu Unggah Berkas',
        'responded_at' => 'Ditanggapi Pada',
        'respondent_token' => 'Token Responden',
        'responder_id' => 'Penanggap',
        'response_file_path' => 'Berkas Tanggapan',
        'response_text' => 'Teks Tanggapan',
        'responsible_unit' => 'Unit Penanggung Jawab',
        'result_summary' => 'Ringkasan Hasil',
        'roles' => 'Role',
        'schedule_info' => 'Informasi Jadwal',
        'score' => 'Skor',
        'sector' => 'Sektor',
        'sender' => 'Pengirim',
        'sender_name' => 'Nama Pengirim',
        'seo_description' => 'Deskripsi SEO',
        'seo_title' => 'Judul SEO',
        'sequence_number' => 'Nomor Urut',
        'service_id' => 'Layanan',
        'service_request_id' => 'Permohonan Surat',
        'session_token' => 'Token Sesi',
        'short_name' => 'Nama Singkat',
        'show_nip_public' => 'Tampilkan NIP Publik',
        'size_bytes' => 'Ukuran (byte)',
        'slug' => 'Slug',
        'sop_description' => 'Deskripsi SOP',
        'sort_order' => 'Urutan',
        'source' => 'Sumber',
        'source_reference' => 'Referensi Sumber',
        'stage' => 'Tahap',
        'start_date' => 'Tanggal Mulai',
        'start_time' => 'Waktu Mulai',
        'started_at' => 'Dimulai Pada',
        'status' => 'Status',
        'status_label' => 'Label Status',
        'status_snapshot' => 'Cuplikan Status',
        'step_number' => 'Nomor Langkah',
        'storage_disk' => 'Disk Penyimpanan',
        'stroke_color' => 'Warna Garis',
        'summary' => 'Ringkasan',
        'survey_id' => 'Survei',
        'survey_question_id' => 'Pertanyaan Survei',
        'survey_type' => 'Jenis Survei',
        'tagline' => 'Tagline',
        'taken_at' => 'Waktu Pengambilan',
        'tasks' => 'Tugas',
        'template_name' => 'Nama Template',
        'term_period' => 'Masa Jabatan',
        'thumbnail_path' => 'Gambar Mini',
        'ticket_info' => 'Info Tiket',
        'ticket_number' => 'Nomor Tiket',
        'title' => 'Judul',
        'topic' => 'Topik',
        'total_population' => 'Total Penduduk',
        'type' => 'Tipe',
        'umkm_id' => 'UMKM',
        'unit' => 'Unit',
        'unit_label' => 'Label Unit',
        'unit_name' => 'Nama Unit',
        'uploaded_by' => 'Diunggah Oleh',
        'url' => 'URL',
        'user_agent' => 'User Agent',
        'user_id' => 'Pengguna',
        'users_count' => 'Jumlah Pengguna',
        'value' => 'Nilai',
        'verification_guidance' => 'Panduan Verifikasi',
        'verification_status' => 'Status Verifikasi',
        'verified_at' => 'Diverifikasi Pada',
        'verified_by' => 'Diverifikasi Oleh',
        'video_url' => 'URL Video',
        'view_count' => 'Jumlah Dilihat',
        'village_id' => 'Desa',
        'village_data_category_id' => 'Kategori Data SID',
        'village_index_id' => 'Indeks Desa',
        'village_meeting_id' => 'Musyawarah Desa',
        'village_vision_id' => 'Visi Desa',
        'vision_text' => 'Teks Visi',
        'visitor_ip' => 'IP Pengunjung',
        'weight_percentage' => 'Bobot (%)',
        'whatsapp' => 'WhatsApp',
        'whatsapp_number' => 'Nomor WhatsApp',
        'work_target' => 'Target Kerja',
        'year' => 'Tahun',
    ];

    if (isset($labels[$column])) {
        return $labels[$column];
    }

    $map = [
        'id' => 'ID', 'nik' => 'NIK', 'nip' => 'NIP', 'umkm' => 'UMKM',
        'bumdes' => 'BUMDesa', 'ppid' => 'PPID', 'rt' => 'RT', 'rw' => 'RW',
        'apbdes' => 'APBDes', 'sid' => 'SID', 'mfa' => 'MFA', 'url' => 'URL',
        'seo' => 'SEO', 'json' => 'JSON', 'geojson' => 'GeoJSON', 'sop' => 'SOP',
    ];

    $words = explode('_', $column);
    $words = array_map(function ($word) use ($map) {
        return $map[$word] ?? ucfirst($word);
    }, $words);

    return implode(' ', $words);
}

function relationTitleColumn($related): string
{
    $columns = Schema::getColumnListing($related->getTable());
    foreach (['name', 'title', 'business_name', 'label', 'question', 'topic', 'indicator_name', 'file_name', 'key', 'code', 'request_number', 'registration_number', 'document_type'] as $candidate) {
        if (in_array($candidate, $columns, true)) {
            return $candidate;
        }
    }

    return 'id';
}

function buildBelongsToMap($model): array
{
    $map = [];
    $reflection = new ReflectionClass($model);

    foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
        if ($method->class !== get_class($model)) {
            continue;
        }
        $return = $method->getReturnType();
        if (! $return instanceof ReflectionNamedType) {
            continue;
        }
        if (! is_a($return->getName(), BelongsTo::class, true)) {
            continue;
        }
        try {
            $relation = $model->{$method->getName()}();
        } catch (Throwable) {
            continue;
        }
        if ($relation instanceof BelongsTo) {
            $map[$relation->getForeignKeyName()] = [
                'name' => $method->getName(),
                'related' => $relation->getRelated(),
            ];
        }
    }

    return $map;
}

function renderComponent(string $model, string $table, string $column, string $type, array $belongsTo, array $statusOptions, array $verificationStatus, array $booleanColumns, array $richColumns, array $jsonColumns, array &$used, string $disk = 'public'): string
{
    $label = headline($column);

    // Foreign key relationship
    if (isset($belongsTo[$column])) {
        $relName = $belongsTo[$column]['name'];
        $related = $belongsTo[$column]['related'];
        $titleCol = relationTitleColumn($related);
        $used['Select'] = true;
        $lines = [
            "Select::make('{$column}')",
            "    ->label('{$label}')",
            "    ->relationship('{$relName}', '{$titleCol}')",
            '    ->searchable()',
            '    ->preload()',
        ];
        if (in_array($column, ['created_by', 'updated_by', 'uploaded_by', 'recorded_by', 'verified_by', 'approved_by', 'changed_by', 'assigned_to', 'moderated_by', 'handled_by', 'actor_id', 'responder_id', 'reporter_id', 'verified_by', 'author_id'], true)) {
            $lines[] = '    ->default(fn () => auth()->id())';
        }

        return implode("\n", $lines).',';
    }

    if (in_array($column, $booleanColumns, true) || str_starts_with($column, 'is_') || str_starts_with($column, 'has_')) {
        $used['Toggle'] = true;

        return "Toggle::make('{$column}')\n    ->label('{$label}'),";
    }

    if (str_ends_with($column, '_at')) {
        $used['DateTimePicker'] = true;

        return "DateTimePicker::make('{$column}')\n    ->label('{$label}'),";
    }

    if (str_ends_with($column, '_date')) {
        $used['DatePicker'] = true;

        return "DatePicker::make('{$column}')\n    ->label('{$label}'),";
    }

    if (str_ends_with($column, '_path') || in_array($column, ['file_path', 'logo_path', 'image_path', 'photo_path', 'thumbnail_path'], true)) {
        $used['FileUpload'] = true;
        $isImage = str_contains($column, 'photo') || str_contains($column, 'image') || str_contains($column, 'logo') || str_contains($column, 'thumbnail');

        return "FileUpload::make('{$column}')\n    ->label('{$label}')\n    ->disk('{$disk}')\n    ->directory('uploads/{$table}')\n    ->downloadable()\n    ->openable()".($isImage ? "\n    ->image()" : '').',';
    }

    if (in_array($column, ['video_url', 'related_url', 'url'], true)) {
        $used['TextInput'] = true;

        return "TextInput::make('{$column}')\n    ->label('{$label}')\n    ->url(),";
    }

    if (in_array($column, ['latitude', 'longitude'], true)) {
        $used['TextInput'] = true;

        return "TextInput::make('{$column}')\n    ->label('{$label}')\n    ->numeric()\n    ->step('0.0000001'),";
    }

    if (in_array($column, $jsonColumns, true)) {
        $used['Textarea'] = true;

        return "Textarea::make('{$column}')\n    ->label('{$label} (JSON)')\n    ->rows(4)\n    ->json(),";
    }

    if (in_array($column, $richColumns, true)) {
        $used['RichEditor'] = true;

        return "RichEditor::make('{$column}')\n    ->label('{$label}')\n    ->columnSpanFull(),";
    }

    if ($column === 'status') {
        if (isset($statusOptions["{$model}.status"])) {
            $used['Select'] = true;
            $options = var_export($statusOptions["{$model}.status"], true);

            return "Select::make('status')\n    ->label('Status')\n    ->options({$options})\n    ->required(),";
        }
        $used['TextInput'] = true;

        return "TextInput::make('status')\n    ->label('Status')\n    ->maxLength(50),";
    }

    if ($column === 'verification_status') {
        $used['Select'] = true;
        $options = var_export($verificationStatus, true);

        return "Select::make('verification_status')\n    ->label('Status Verifikasi')\n    ->options({$options})\n    ->default('demo'),";
    }

    if (isset($statusOptions["{$model}.{$column}"])) {
        $used['Select'] = true;
        $options = var_export($statusOptions["{$model}.{$column}"], true);

        return "Select::make('{$column}')\n    ->label('{$label}')\n    ->options({$options}),";
    }

    $moneyHints = ['budget_amount', 'amount', 'official_fee', 'capital_amount', 'annual_revenue', 'pad_contribution', 'price', 'file_size', 'file_size_bytes', 'value'];
    if (in_array($column, $moneyHints, true) || str_contains($column, 'amount') || str_contains($column, '_fee')) {
        $used['TextInput'] = true;
        $prefix = in_array($column, ['budget_amount', 'amount', 'official_fee', 'capital_amount', 'annual_revenue', 'pad_contribution', 'price'], true) ? "\n    ->prefix('Rp')" : '';

        return "TextInput::make('{$column}')\n    ->label('{$label}')\n    ->numeric(){$prefix},";
    }

    if ($type === 'text' || $type === 'mediumtext' || $type === 'longtext') {
        $used['Textarea'] = true;

        return "Textarea::make('{$column}')\n    ->label('{$label}')\n    ->rows(3),";
    }

    if (in_array($type, ['integer', 'bigint', 'smallint', 'tinyint', 'decimal', 'double', 'float'], true)) {
        $used['TextInput'] = true;

        return "TextInput::make('{$column}')\n    ->label('{$label}')\n    ->numeric(),";
    }

    $used['TextInput'] = true;

    return "TextInput::make('{$column}')\n    ->label('{$label}')\n    ->maxLength(255),";
}

function renderTableColumn(string $model, string $column, string $type, ?array $belongs = null): string
{
    if ($belongs !== null) {
        $titleCol = relationTitleColumn($belongs['related']);

        return "TextColumn::make('{$belongs['name']}.{$titleCol}')\n    ->label('".headline($column)."')\n    ->searchable()\n    ->sortable()\n    ->toggleable(),";
    }

    $label = headline($column);

    if (str_starts_with($column, 'is_') || str_starts_with($column, 'has_') || in_array($column, ['contact_approved'], true)) {
        return "IconColumn::make('{$column}')\n    ->label('{$label}')\n    ->boolean()\n    ->toggleable(),";
    }

    if ($column === 'status' || $column === 'verification_status' || $column === 'moderation_status' || $column === 'classification') {
        return "TextColumn::make('{$column}')\n    ->label('{$label}')\n    ->badge()\n    ->searchable(),";
    }

    if (str_ends_with($column, '_at') || str_ends_with($column, '_date')) {
        return "TextColumn::make('{$column}')\n    ->label('{$label}')\n    ->dateTime('d M Y H:i')\n    ->sortable()\n    ->toggleable(),";
    }

    if (in_array($column, ['year', 'fiscal_year', 'total_population', 'male_count', 'female_count', 'household_count', 'member_count', 'progress_percentage', 'score', 'weight_percentage', 'amount'], true)) {
        return "TextColumn::make('{$column}')\n    ->label('{$label}')\n    ->numeric()\n    ->sortable()\n    ->toggleable(),";
    }

    return "TextColumn::make('{$column}')\n    ->label('{$label}')\n    ->searchable()\n    ->sortable()\n    ->toggleable(isToggledHiddenByDefault: true),";
}

function plural(string $name): string
{
    return Str::pluralStudly($name);
}

foreach ($config as $model => $meta) {
    $class = "App\\Models\\{$model}";
    if (! class_exists($class)) {
        echo "SKIP (model tidak ada): {$model}\n";

        continue;
    }

    $instance = new $class;
    $table = $instance->getTable();
    $columns = Schema::getColumnListing($table);
    $belongsTo = buildBelongsToMap($instance);
    $plural = plural($model);
    $label = $meta['label'];
    $group = $meta['group'];
    $icon = $meta['icon'];
    $permission = $meta['permission'];
    $sort = $meta['sort'];
    $readonly = $meta['readonly'] ?? false;
    $noCreate = $meta['no_create'] ?? $readonly;

    $usedForm = [];
    $usedTable = [];
    $formLines = [];
    $tableLines = [];

    foreach ($columns as $column) {
        if (in_array($column, $skipAlways, true) || in_array($column, $sensitive, true)) {
            continue;
        }
        // Jangan tampilkan FK yang tidak memiliki relasi Eloquent agar admin
        // tidak memasukkan ID mentah.
        if (str_ends_with($column, '_id') && ! isset($belongsTo[$column])) {
            continue;
        }

        $type = Schema::getColumnType($table, $column);
        $privateModels = ['ServiceRequest', 'ServiceRequestFile', 'Complaint', 'PpidRequest', 'ComplaintResponse'];
        $disk = in_array($model, $privateModels, true) ? 'private' : 'public';
        $formLines[] = '                '.str_replace("\n", "\n                ", renderComponent($model, $table, $column, $type, $belongsTo, $statusOptions, $verificationStatus, $booleanColumns, $richColumns, $jsonColumns, $usedForm, $disk));
    }

    // Tabel: kolom judul, relasi utama, status, tanggal, boolean.
    $titleColumn = null;
    foreach (['title', 'name', 'business_name', 'label', 'question', 'request_number', 'registration_number', 'ticket_number', 'file_name', 'key', 'topic', 'indicator_name', 'document_type', 'code'] as $candidate) {
        if (in_array($candidate, $columns, true)) {
            $titleColumn = $candidate;
            break;
        }
    }

    if ($titleColumn) {
        $tableLines[] = "                TextColumn::make('{$titleColumn}')\n                    ->label('".headline($titleColumn)."')\n                    ->searchable()\n                    ->sortable()\n                    ->limit(50),";
    }

    $relationCount = 0;
    foreach ($belongsTo as $fk => $relation) {
        if ($relationCount >= 2) {
            break;
        }
        if (! in_array($fk, $columns, true) || in_array($fk, ['created_by', 'updated_by', 'uploaded_by', 'recorded_by', 'verified_by', 'approved_by', 'changed_by', 'assigned_to', 'moderated_by', 'handled_by', 'author_id', 'actor_id', 'responder_id'], true)) {
            continue;
        }
        $tableLines[] = '                '.str_replace("\n", "\n                ", renderTableColumn($model, $fk, 'string', $relation));
        $relationCount++;
    }

    foreach (['status', 'verification_status', 'moderation_status', 'classification', 'is_featured', 'is_active', 'is_published', 'is_demo'] as $candidate) {
        if (in_array($candidate, $columns, true)) {
            $tableLines[] = '                '.str_replace("\n", "\n                ", renderTableColumn($model, $candidate, 'string'));
        }
    }

    foreach ($columns as $column) {
        if (str_ends_with($column, '_at') && ! in_array($column, ['created_at', 'updated_at', 'deleted_at'], true)) {
            $tableLines[] = '                '.str_replace("\n", "\n                ", renderTableColumn($model, $column, 'string'));
            break;
        }
    }

    $tableLines[] = "                TextColumn::make('created_at')\n                    ->label('Dibuat')\n                    ->dateTime('d M Y H:i')\n                    ->sortable()\n                    ->toggleable(isToggledHiddenByDefault: true),";

    // Susun use statements form.
    $formUses = ['Filament\\Schemas\\Schema'];
    $map = [
        'Select' => 'Filament\\Forms\\Components\\Select',
        'Toggle' => 'Filament\\Forms\\Components\\Toggle',
        'TextInput' => 'Filament\\Forms\\Components\\TextInput',
        'Textarea' => 'Filament\\Forms\\Components\\Textarea',
        'DateTimePicker' => 'Filament\\Forms\\Components\\DateTimePicker',
        'DatePicker' => 'Filament\\Forms\\Components\\DatePicker',
        'FileUpload' => 'Filament\\Forms\\Components\\FileUpload',
        'RichEditor' => 'Filament\\Forms\\Components\\RichEditor',
    ];
    foreach (array_keys($usedForm) as $key) {
        if (isset($map[$key])) {
            $formUses[] = $map[$key];
        }
    }
    sort($formUses);

    $tableUses = [
        'Filament\\Actions\\BulkActionGroup',
        'Filament\\Actions\\DeleteBulkAction',
        'Filament\\Actions\\EditAction',
        'Filament\\Tables\\Columns\\IconColumn',
        'Filament\\Tables\\Columns\\TextColumn',
    ];

    $softDeletes = in_array(SoftDeletes::class, class_uses_recursive($class), true);
    $sortColumn = $titleColumn ?? 'id';

    $dir = $base.'/'.$plural;
    $pagesDir = $dir.'/Pages';
    @mkdir($pagesDir, 0777, true);

    $formBody = implode("\n", $formLines);
    $tableBody = implode("\n", $tableLines);
    $formUseBlock = implode("\n", array_map(fn ($u) => "use {$u};", $formUses));
    $tableUseBlock = implode("\n", array_map(fn ($u) => "use {$u};", array_unique($tableUses)));

    $defaultSort = "->defaultSort('{$sortColumn}', 'desc')";
    if ($titleColumn) {
        $defaultSort = "->defaultSort('{$titleColumn}')";
    }

    $recordTitle = $titleColumn ? "\n    protected static ?string \$recordTitleAttribute = '{$titleColumn}';" : '';

    $toolbarActions = $readonly ? '' : "->toolbarActions([\n                BulkActionGroup::make([\n                    DeleteBulkAction::make(),\n                ]),\n            ])";
    $recordActions = $readonly ? '' : "->recordActions([\n                EditAction::make(),\n            ])";
    $resourceUses = "use App\\Filament\\Resources\\BaseResource;\nuse App\\Models\\{$model};\nuse BackedEnum;\n{$formUseBlock}\n{$tableUseBlock}\nuse Filament\\Tables\\Table;\nuse Illuminate\\Database\\Eloquent\\SoftDeletingScope;\nuse Illuminate\\Database\\Eloquent\\Builder;";

    $resourceCode = <<<PHP
<?php

namespace App\\Filament\\Resources\\{$plural};

use App\\Filament\\Resources\\{$plural}\\Pages\\List{$plural};
{$resourceUses}

class {$model}Resource extends BaseResource
{
    protected static ?string \$model = {$model}::class;

    protected static string|BackedEnum|null \$navigationIcon = '{$icon}';

    protected static string|\\UnitEnum|null \$navigationGroup = '{$group}';

    protected static ?string \$navigationLabel = '{$label}';

    protected static ?int \$navigationSort = {$sort};

    protected static ?string \$permission = '{$permission}';

    protected static ?string \$modelLabel = '{$label}';

    protected static ?string \$pluralModelLabel = '{$label}';{$recordTitle}

    public static function form(Schema \$schema): Schema
    {
        return \$schema->components([
{$formBody}
        ]);
    }

    public static function table(Table \$table): Table
    {
        return \$table
            ->columns([
{$tableBody}
            ])
            {$defaultSort}
            {$recordActions}
            {$toolbarActions};
    }

    public static function getPages(): array
    {
        return [
            'index' => List{$plural}::route('/'),
        ];
    }
}

PHP;

    file_put_contents($dir.'/'.$model.'Resource.php', $resourceCode);

    $createAction = $noCreate ? '' : "\n            CreateAction::make(),";
    $createUse = $noCreate ? '' : "use Filament\\Actions\\CreateAction;\n";

    // Aksi kustom "Buat Backup Sekarang" disisipkan langsung oleh generator agar
    // hasilnya idempotent dan tidak hilang saat resource dibuat ulang.
    $extraUses = '';
    $headerAction = $createAction;

    if ($model === 'BackupLog') {
        $extraUses = "use App\\Services\\BackupService;\nuse Filament\\Actions\\Action;\nuse Filament\\Notifications\\Notification;\nuse Throwable;\n";
        $headerAction = <<<'ACTION'

            Action::make('createBackup')
                ->label('Buat Backup Sekarang')
                ->icon('heroicon-o-arrow-down-tray')
                ->requiresConfirmation()
                ->modalHeading('Buat backup database')
                ->modalDescription('Seluruh tabel pada database aplikasi akan diekspor ke penyimpanan privat (JSON).')
                ->action(function (BackupService $service): void {
                    try {
                        $log = $service->createBackup(
                            auth()->user(),
                            'manual',
                            'Backup manual dibuat dari panel admin.',
                        );

                        Notification::make()
                            ->title('Backup berhasil dibuat')
                            ->body($log->file_name)
                            ->success()
                            ->send();
                    } catch (Throwable $exception) {
                        report($exception);

                        Notification::make()
                            ->title('Backup gagal dibuat')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
            ACTION;
    }

    $pageCode = <<<PHP
<?php

namespace App\\Filament\\Resources\\{$plural}\\Pages;

use App\\Filament\\Resources\\{$plural}\\{$model}Resource;
{$createUse}{$extraUses}use Filament\\Resources\\Pages\\ListRecords;

class List{$plural} extends ListRecords
{
    protected static string \$resource = {$model}Resource::class;

    protected function getHeaderActions(): array
    {
        return [{$headerAction}
        ];
    }
}

PHP;

    file_put_contents($pagesDir.'/List'.$plural.'.php', $pageCode);

    echo "OK: {$model} -> {$plural}\n";
}

echo "\nSelesai.\n";
