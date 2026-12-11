# DOKUMEN PERENCANAAN, ANALISIS, ERD, UI/UX, DAN ARSITEKTUR
## WEBSITE SMART VILLAGE – PEMERINTAH DESA KAMIRI
**Kecamatan Balusu, Kabupaten Barru, Provinsi Sulawesi Selatan**

---

## 1. ANALISIS KEBUTUHAN (REQUIREMENT ANALYSIS)

### 1.1 Identitas & Tujuan Sistem
- **Nama Sistem**: Website Resmi Pemerintah Desa Kamiri (*Smart Village – Desa Digital, Maju, Mandiri, Transparan, dan Berbudaya*).
- **Lokasi Administratif**: Desa Kamiri, Kecamatan Balusu, Kabupaten Barru, Provinsi Sulawesi Selatan, Indonesia.
- **Sasaran Pengguna**:
  1. **Masyarakat Desa Kamiri**: Mengakses informasi resmi, mengajukan surat online, melacak status permohonan, menyampaikan pengaduan/aspirasi, mengakses informasi PPID, berpartisipasi dalam survei/musyawarah, serta mempromosikan/mencari produk UMKM & pertanian.
  2. **Pemerintah Desa (Admin & Operator)**: Mengelola CMS profil desa, statistik SID, APBDes & realisasi, proyek pembangunan, verifikasi & pengesahan permohonan surat, penanganan pengaduan & PPID, moderasi aspirasi, knowledge base chatbot, serta memantau dashboard kesiapan lomba desa.
  3. **Pemerintah Kecamatan, Kabupaten & Tim Juri Lomba**: Menilai kelengkapan informasi, transparansi anggaran (Jaga Desa), layanan publik digital, aktualitas konten, inovasi digital, partisipasi masyarakat, dan kepatuhan keamanan/UU PDP.
  4. **Masyarakat Umum / Wisatawan / Investor**: Mengenal potensi wisata, budaya Bugis Desa Kamiri, komoditas unggulan, UMKM, dan peta digital desa.

### 1.2 Kebutuhan Fungsional Utama
1. **Profil & Identitas Desa**: Sejarah, asal-usul, visi-misi, geografis, batas wilayah, demografi, struktur organisasi visual, aparatur (tanpa mengekspos NIK/NIP/HP pribadi), BPD, dan lembaga desa.
2. **Data Desa & SID**: Statistik kependudukan, pendidikan, pekerjaan, kesehatan, ekonomi, pertanian, peternakan, BUMDesa, Indeks Desa, data SID, dan Monev Dana Desa dengan filter tahun serta grafik dinamis dari MySQL.
3. **Transparansi & Jaga Desa**: APBDes 2026 & tahunan, realisasi per bidang (Pemerintahan, Pembangunan, Pembinaan, Pemberdayaan, Penanggulangan Bencana) dengan rumus otomatis `(Total Realisasi / Total Anggaran) * 100%`, dokumen perencanaan (RPJM, RKP, APBDes, Perdes, Perkades, LKPJ), progres pembangunan (before-after), dan PPID (berkala, setiap saat, serta-merta, permohonan informasi, keberatan).
4. **Pelayanan Publik Digital**: Katalog layanan, persyaratan, SOP, biaya & estimasi resmi, pengajuan surat online + unggah dokumen privat, nomor registrasi & pelacakan terverifikasi (membutuhkan kode verifikasi/PIN pelacakan agar data pribadi tidak bocor), alur status 7 tahap, pengaduan bertiket (opsi anonim/rahasia), dan tautan instansi publik.
5. **Berita, Agenda & Multimedia**: CMS berita ber-SEO, slug otomatis, kategori, galeri foto/video, dan kalender kegiatan bulanan.
6. **Inovasi Digital**: Peta digital interaktif Leaflet + OpenStreetMap dengan filter kategori & batas wilayah, Chatbot *Asisten Digital Desa Kamiri* berbasis database & dokumen resmi, Direktori UMKM & BUMDesa dengan halaman detail produk & tombol WhatsApp bisnis, Wisata & Budaya Bugis, Pertanian & Perkebunan, serta Partisipasi Masyarakat (aspirasi termoderasi, survei/polling, musyawarah desa).
7. **Admin Filament & Evaluasi Lomba**: 34 menu terstruktur, RBAC 7 role Spatie Permission, MFA administrator, audit log, manajemen backup database, serta **Dashboard Kesiapan Lomba Website Desa Kamiri** (8 aspek berbobot total 100%, dengan verifikasi terpisah untuk indikator eksternal seperti SSL, PageSpeed, dan pengujian keamanan).

### 1.3 Kebutuhan Non-Fungsional & Kepatuhan
- **Keamanan & UU PDP**: CSRF, XSS escaping, prepared statement Eloquent, rate limiting form publik, validasi upload MIME/size, private storage (`storage/app/private`) untuk KTP/KK/berkas permohonan, larangan menampilkan NIK/KK/foto KTP/HP pribadi di halaman publik, password hashing bcrypt/argon2, MFA admin, session security, audit log.
- **Performa & SEO**: Meta title/description, Open Graph, `sitemap.xml` dinamis, `robots.txt`, breadcrumb, lazy loading gambar, optimasi query (eager loading, indexing), caching agregasi ringan, minifikasi aset Vite.
- **Integritas Data & Status Demo**: Seluruh data awal/contoh ditandai eksplisit sebagai `DEMO` (`is_demo = true`), tanpa mengklaim foto desa lain atau angka fiktif sebagai data resmi, dan menyediakan empty state profesional `"Data sedang disiapkan oleh Pemerintah Desa Kamiri"`.

---

## 2. SITEMAP WEBSITE

```
/ (Beranda - 15 Seksi Terpadu)
├── /profil
│   ├── /profil/sejarah (Sejarah & Asal-Usul Desa)
│   ├── /profil/visi-misi (Visi dan Misi)
│   ├── /profil/geografis (Kondisi Geografis, Batas Wilayah & Demografi)
│   ├── /profil/pemerintahan (Struktur Organisasi & Aparatur Desa)
│   └── /profil/lembaga (BPD & Lembaga Kemasyarakatan Desa)
├── /data
│   ├── /data/statistik (Penduduk, Pendidikan, Pekerjaan, Kesehatan, Ekonomi)
│   ├── /data/pertanian-peternakan (Data Pertanian & Peternakan)
│   ├── /data/bumdes (Data BUMDesa)
│   ├── /data/indeks-desa (Indeks Desa & Indikator)
│   └── /data/sid-monev (Data SID & Monev Dana Desa)
├── /transparansi
│   ├── /transparansi/apbdes (APBDes 2026, Realisasi & Dana Desa)
│   ├── /transparansi/perencanaan (RPJM Desa, RKP Desa, Perdes, Laporan Kinerja, Dokumen Publik)
│   ├── /transparansi/pembangunan (Program & Progres Pembangunan + Dokumentasi Before/After)
│   └── /transparansi/ppid (Profil PPID, Daftar Informasi Publik, Permohonan & Keberatan)
├── /layanan
│   ├── /layanan (Daftar Layanan, Persyaratan, SOP, Integrasi Instansi)
│   ├── /layanan/ajukan (Pengajuan Surat Online)
│   ├── /layanan/lacak (Lacak Permohonan Surat - Verifikasi Kode Registrasi + PIN)
│   ├── /layanan/pengaduan (Pengaduan Masyarakat & Lacak Tiket)
│   ├── /layanan/partisipasi (Aspirasi Warga, Survei/Polling, Jadwal Musyawarah)
│   └── /layanan/kontak (Kontak Resmi & Integrasi Layanan Publik)
├── /potensi
│   ├── /potensi (Ringkasan Potensi & Komoditas Unggulan)
│   ├── /potensi/pertanian-perkebunan (Pertanian, Perkebunan, Peternakan, Perikanan)
│   ├── /potensi/umkm (Direktori UMKM & Produk + Detail Produk)
│   ├── /potensi/bumdes (Profil & Unit Usaha BUMDesa)
│   ├── /potensi/wisata-budaya (Wisata Desa, Budaya & Tradisi Bugis)
│   └── /peta-desa (Peta Digital & Peta Potensi Desa Leaflet OSM)
├── /berita (Berita Desa + Kategori: Pemerintahan, Pembangunan, Pertanian, Sosial, Budaya)
│   └── /berita/{slug}
├── /agenda (Agenda Desa & Kalender Kegiatan Bulanan)
├── /galeri (Galeri Foto & Galeri Video)
├── /asisten (Asisten Digital Desa Kamiri - Halaman Chatbot Penuh + Widget Mengambang)
├── /tentang
│   ├── /tentang/redaksi (Tim Redaksi & Pengelola Website)
│   ├── /tentang/privasi (Kebijakan Privasi & Perlindungan Data)
│   └── /tentang/ppid (Informasi PPID & Kontak)
└── /admin (Filament Admin Panel + Fortify Auth + MFA)
```

---

## 3. USER FLOW UTAMA

### 3.1 Alur Pelayanan Surat Online & Pelacakan Aman
```mermaid
flowchart LR
    A[Warga Buka /layanan] --> B[Pilih Jenis Surat & Baca Syarat/SOP]
    B --> C[Isi Formulir & Unggah Berkas ke Private Storage]
    C --> D[Sistem Buat No. Registrasi + PIN Verifikasi]
    D --> E[Status: Menunggu]
    E --> F[Operator Pelayanan Verifikasi Berkas]
    F -->|Kurang| G[Status: Perlu Perbaikan]
    F -->|Lengkap| H[Status: Diverifikasi -> Diproses]
    H --> I[Kepala Desa / Berwenang Sahkan]
    I --> J[Status: Disetujui -> Selesai & Surat PDF Tersedia]
    D --> K[Warga Lacak di /layanan/lacak dengan No.Reg + PIN]
```

### 3.2 Alur Pengaduan & PPID
1. **Pengaduan**: Warga mengisi kategori, isi laporan, lokasi, kontak, opsi identitas rahasia, dan bukti foto -> sistem menerbitkan nomor tiket + PIN pantau -> Operator Pelayanan menindaklanjuti & mencatat riwayat tanggapan -> warga melacak status tiket secara privat.
2. **PPID**: Warga mengakses daftar informasi berkala/setiap saat/serta-merta atau mengajukan permohonan informasi / keberatan -> Operator PPID memproses & mencatat riwayat tindak lanjut.

### 3.3 Alur Chatbot Asisten Digital Desa Kamiri
1. Warga mengetik pertanyaan di widget mengambang atau `/asisten`.
2. Backend mencocokkan intent dengan `chatbot_knowledge`, `chatbot_faqs`, serta query terstruktur ke tabel `services`, `agendas`, `news`, `budgets`, `potentials`, `village_profiles`.
3. Jawaban menyertakan sumber resmi & tautan halaman terkait, dicatat di `chatbot_conversations` dan `chatbot_messages`.
4. Jika topik tidak ditemukan di database resmi, asisten secara eksplisit menyarankan menghubungi Pemerintah Desa Kamiri tanpa mengarang data.

---

## 4. ENTITY RELATIONSHIP DIAGRAM (ERD)

```mermaid
erDiagram
    villages ||--o{ village_profiles : has
    villages ||--o{ village_histories : has
    villages ||--o{ village_visions : has
    villages ||--o{ village_missions : has
    villages ||--o{ village_boundaries : has
    villages ||--o{ village_officials : employs
    villages ||--o{ village_institutions : has
    villages ||--o{ village_statistics : tracks
    villages ||--o{ population_statistics : tracks

    village_indexes ||--o{ village_index_indicators : contains
    village_data_categories ||--o{ village_data_records : groups

    budgets ||--o{ budget_categories : divides
    budget_categories ||--o{ budget_details : contains
    budget_funding_sources ||--o{ budget_details : funds
    budget_details ||--o{ budget_realizations : records
    budgets ||--o{ budget_documents : attaches

    development_projects ||--o{ development_progress : tracks
    development_projects ||--o{ development_documents : attaches
    development_projects ||--o{ development_photos : documents

    services ||--o{ service_requirements : requires
    services ||--o{ service_procedures : defines
    services ||--o{ service_templates : formats
    services ||--o{ service_requests : receives
    service_requests ||--o{ service_request_files : uploads
    service_requests ||--o{ service_status_histories : logs

    complaints ||--o{ complaint_responses : receives
    public_information_categories ||--o{ ppid_documents : classifies
    ppid_requests ||--o{ ppid_request_histories : logs

    news_categories ||--o{ news : categorizes
    gallery_categories ||--o{ galleries : categorizes

    potential_categories ||--o{ potentials : groups
    umkms ||--o{ umkm_products : sells
    bumdes ||--o{ bumdes_units : operates
    agriculture_groups ||--o{ agriculture_commodities : produces

    map_categories ||--o{ map_locations : pins

    public_surveys ||--o{ survey_questions : asks
    survey_questions ||--o{ survey_answers : collects
    village_meetings ||--o{ meeting_participants : registers
    village_meetings ||--o{ meeting_documents : archives

    chatbot_conversations ||--o{ chatbot_messages : stores

    competition_aspects ||--o{ competition_indicators : evaluates
    competition_indicators ||--o{ competition_evaluations : records

    users ||--o{ audit_logs : performs
    users ||--o{ login_histories : logs
```

---

## 5. STRUKTUR DATABASE (MYSQL NORMALIZED)

Seluruh tabel menggunakan engine `InnoDB`, `utf8mb4_unicode_ci`, timestamps standar, foreign key berindeks, dan `softDeletes` pada entitas transaksional/konten utama:

| Kelompok | Daftar Tabel | Keterangan Kunci |
|---|---|---|
| **A. Identitas & Profil** | `villages`, `village_profiles`, `village_histories`, `village_visions`, `village_missions`, `village_boundaries`, `village_officials`, `village_institutions`, `village_statistics`, `population_statistics` | `village_officials` menyimpan flag `show_nip_public=false` default; tidak pernah menampilkan NIK/HP pribadi. |
| **B. Data Desa & SID** | `village_indexes`, `village_index_indicators`, `village_data_categories`, `village_data_records`, `village_groups` | Mendukung filter tahun (`year`) & status verifikasi data (`demo`/`draft`/`verified`). |
| **C. Keuangan** | `budgets`, `budget_categories`, `budget_details`, `budget_realizations`, `budget_funding_sources`, `budget_documents` | Persentase realisasi dihitung dinamis dari agregasi `budget_realizations` vs `budget_details`. |
| **D. Perencanaan & Pembangunan** | `planning_documents`, `development_projects`, `development_progress`, `development_documents`, `development_photos` | `development_photos` membedakan fase `before`, `progress`, `after`. |
| **E. Pelayanan** | `services`, `service_requirements`, `service_procedures`, `service_requests`, `service_request_files`, `service_status_histories`, `service_templates` | `service_requests` menyimpan `registration_number` unik & `tracking_pin_hash`; file di disk `private`. |
| **F. Pengaduan & PPID** | `complaints`, `complaint_responses`, `ppid_requests`, `ppid_request_histories`, `ppid_documents`, `public_information_categories` | Mendukung opsi `is_anonymous` & `ticket_number` + `tracking_pin_hash`. |
| **G. Konten** | `news`, `news_categories`, `agendas`, `galleries`, `gallery_categories`, `media_files` | Slug unik, SEO meta title/description, `status` (`draft`/`published`), `is_featured`. |
| **H. Potensi Desa** | `potentials`, `potential_categories`, `umkms`, `umkm_products`, `bumdes`, `bumdes_units`, `agriculture_groups`, `agriculture_commodities`, `tourism`, `cultural_activities`, `community_groups` | Menyediakan 10 kategori komoditas unggulan (Gula merah, Kemiri, Cengkeh, Lada, Padi, Madu, Cabai, Jagung, Porang, Lainnya) tanpa asumsi produksi fiktif. |
| **I. Peta Digital** | `map_categories`, `map_locations`, `map_boundaries` | Koordinat `latitude`/`longitude` presisi & GeoJSON polygon untuk batas wilayah desa/dusun. |
| **J. Partisipasi** | `citizen_aspirations`, `public_surveys`, `survey_questions`, `survey_answers`, `village_meetings`, `meeting_participants`, `meeting_documents` | `citizen_aspirations` berstatus `pending_moderation` sebelum dipublikasikan. |
| **K. Chatbot** | `chatbot_knowledge`, `chatbot_conversations`, `chatbot_messages`, `chatbot_faqs` | Basis pengetahuan terkurasi admin + riwayat percakapan. |
| **L. Sistem & Lomba** | `users`, `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `notifications`, `audit_logs`, `backup_logs`, `website_settings`, `login_histories`, `competition_aspects`, `competition_indicators`, `competition_evaluations` | RBAC Spatie, MFA Fortify, Audit Log, Backup Log, dan Evaluasi Kesiapan Lomba 8 Aspek. |

---

## 6. RANCANGAN UI/UX & IDENTITAS VISUAL

- **Konsep**: *Natural Village + Bugis Cultural Identity + Modern Government Website*.
- **Palet Warna Resmi**:
  - Forest Green: `#14532D` (Header utama, tombol primer, footer)
  - Nature Green: `#2E7D32` (Aksen interaktif, ikon, badge aktif)
  - Light Green: `#DCFCE7` (Highlight kartu, status selesai, latar ringan)
  - Cream: `#F5F0E2` (Latar seksi bergantian bernuansa alami)
  - Gold: `#D4A853` (Aksen budaya Bugis, garis pemisah halus, lencana unggulan)
  - White: `#FFFFFF` (Permukaan kartu & keterbacaan optimal)
  - Dark Text: `#26352A` (Teks utama kontras tinggi WCAG AA/AAA)
- **Tipografi**:
  - `Playfair Display`: Judul hero, kutipan sambutan, aksen tajuk budaya.
  - `Plus Jakarta Sans`: Judul seksi, navigasi, label UI.
  - `Inter`: Teks isi, tabel keuangan, formulir pelayanan.
- **Ornamen Budaya Bugis**: Pola geometris SVG *Lipak Sabbe / Lontara Diamond* dengan opasitas rendah (4–8%) pada tepi hero, pemisah antarbagian, dan bingkai kartu sambutan.
- **Integritas Visual**: Tidak menggunakan foto desa lain sebagai foto Desa Kamiri. Slot gambar yang belum memiliki foto resmi menampilkan ilustrasi vektor tematik Desa Kamiri atau placeholder terstruktur berlabel *"Menunggu Foto Resmi Desa Kamiri"*.

---

## 7. ARSITEKTUR APLIKASI

```
app/
├── Actions/Fortify/        # Autentikasi, Reset Password, 2FA/MFA
├── Filament/
│   ├── Pages/              # Dashboard, EvaluasiLomba, ManajemenBackup, Pengaturan
│   ├── Resources/          # Resource CRUD untuk 34 menu admin
│   └── Widgets/            # Grafik APBDes, Permohonan Surat, Skor Kesiapan Lomba
├── Http/
│   ├── Controllers/
│   │   ├── Public/         # Home, Profile, Statistics, Transparency, Service, Potential, News, Map, Assistant, About
│   │   └── Api/            # Endpoint peta GeoJSON, statistik filter tahun, chatbot, tracking
│   ├── Middleware/         # HandleInertiaRequests, SecurityHeaders, RoleAccess
│   └── Requests/           # FormRequest validasi ketat (upload, layanan, pengaduan, PPID, aspirasi)
├── Models/                 # Eloquent Models + Relasi + SoftDeletes + Auditable trait
├── Policies/               # Authorization policies per modul berbasis Spatie Permission
└── Services/               # BudgetCalculationService, ServiceRequestWorkflowService, ChatbotService,
                            # CompetitionReadinessService, AuditLoggerService, BackupService
```

---

## 8. DAFTAR MODUL & TAHAPAN IMPLEMENTASI

| Fase | Ruang Lingkup | Status Target |
|---|---|---|
| **Fase 1 & 2** | Perencanaan, Sitemap, User Flow, ERD, Skema DB, Desain UI/UX, Arsitektur | Dokumentasi selesai sebelum coding |
| **Fase 3** | Setup Laravel, Inertia React TypeScript, Tailwind, Filament 3, Fortify MFA, Spatie Permission, seluruh 60+ tabel migrasi, Model, Policy, Seeder berlabel `[DEMO]` | Backend & DB siap pakai |
| **Fase 4 & 5** | Pembangunan seluruh halaman publik React/Inertia (Beranda 15 seksi, Profil, Data & Statistik Recharts, Transparansi APBDes & Pembangunan, Layanan Publik + Lacak Aman, Pengaduan, PPID, Potensi & UMKM, Peta Leaflet OSM, Berita/Agenda/Galeri, Chatbot Asisten Digital, Partisipasi Warga) | Frontend & Integrasi penuh |
| **Fase 6** | Filament Admin 34 Menu + RBAC 7 Role + Audit Log + Backup DB + Halaman Evaluasi Kesiapan Lomba 8 Aspek | Sistem Admin lengkap |
| **Fase 7 & 8** | Security Hardening (CSP/Headers, Rate Limit, Private Disk, UU PDP), SEO (`sitemap.xml`, `robots.txt`, Open Graph), Automated Feature/Unit Tests, Panduan Instalasi & Admin | Siap uji & deploy produksi |
