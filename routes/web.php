<?php

use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\AssistantController;
use App\Http\Controllers\Public\DataController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsMediaController;
use App\Http\Controllers\Public\PotentialController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\SeoController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\TransparencyController;
use Illuminate\Support\Facades\Route;

// A. BERANDA & PENCARIAN
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari', [HomeController::class, 'search'])->name('search');

// SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// B. PROFIL DESA
Route::prefix('profil')->name('profile.')->group(function () {
    Route::get('/sejarah', [ProfileController::class, 'history'])->name('history');
    Route::get('/visi-misi', [ProfileController::class, 'visionMission'])->name('vision-mission');
    Route::get('/geografis', [ProfileController::class, 'geography'])->name('geography');
    Route::get('/pemerintahan', [ProfileController::class, 'governance'])->name('governance');
    Route::get('/lembaga', [ProfileController::class, 'institutions'])->name('institutions');
});

// C. DATA DESA & SID
Route::prefix('data')->name('data.')->group(function () {
    Route::get('/statistik', [DataController::class, 'statistics'])->name('statistics');
    Route::get('/pertanian-peternakan', [DataController::class, 'agriculture'])->name('agriculture');
    Route::get('/bumdes', [DataController::class, 'bumdes'])->name('bumdes');
    Route::get('/indeks-desa', [DataController::class, 'index'])->name('index');
    Route::get('/sid-monev', [DataController::class, 'sidMonev'])->name('sid-monev');
});

// D. TRANSPARANSI DESA & PPID
Route::prefix('transparansi')->name('transparency.')->group(function () {
    Route::get('/apbdes', [TransparencyController::class, 'apbdes'])->name('apbdes');
    Route::get('/apbdes/unduh/{document}', [TransparencyController::class, 'downloadBudgetDocument'])->name('apbdes.download');
    Route::get('/perencanaan', [TransparencyController::class, 'planning'])->name('planning');
    Route::get('/perencanaan/unduh/{document}', [TransparencyController::class, 'downloadPlanning'])->name('planning.download');
    Route::get('/pembangunan', [TransparencyController::class, 'development'])->name('development');
    Route::get('/ppid', [TransparencyController::class, 'ppid'])->name('ppid');
    Route::post('/ppid/permohonan', [TransparencyController::class, 'submitPpidRequest'])
        ->middleware('throttle:10,1')
        ->name('ppid.submit');
    Route::post('/ppid/lacak', [TransparencyController::class, 'trackPpidRequest'])
        ->middleware('throttle:20,1')
        ->name('ppid.track');
    Route::get('/ppid/unduh/{document}', [TransparencyController::class, 'downloadPpidDocument'])->name('ppid.download');
});

// E. LAYANAN PUBLIK, PENGADUAN & PARTISIPASI WARGA
Route::prefix('layanan')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/ajukan', [ServiceController::class, 'createRequest'])->name('apply');
    Route::post('/ajukan', [ServiceController::class, 'storeRequest'])
        ->middleware('throttle:10,1')
        ->name('store');
    Route::get('/lacak', [ServiceController::class, 'trackPage'])->name('track');
    Route::post('/lacak', [ServiceController::class, 'trackLookup'])
        ->middleware('throttle:20,1')
        ->name('track.lookup');
    Route::post('/lacak/unduh-surat', [ServiceController::class, 'downloadApprovedLetter'])
        ->middleware('throttle:10,1')
        ->name('track.download');
    Route::get('/pengaduan', [ServiceController::class, 'complaints'])->name('complaints');
    Route::post('/pengaduan', [ServiceController::class, 'storeComplaint'])
        ->middleware('throttle:10,1')
        ->name('complaints.store');
    Route::post('/pengaduan/lacak', [ServiceController::class, 'trackComplaint'])
        ->middleware('throttle:20,1')
        ->name('complaints.track');
    Route::get('/partisipasi', [ServiceController::class, 'participation'])->name('participation');
    Route::post('/partisipasi/aspirasi', [ServiceController::class, 'storeAspiration'])
        ->middleware('throttle:10,1')
        ->name('aspiration.store');
    Route::post('/partisipasi/survei/{survey}', [ServiceController::class, 'submitSurvey'])
        ->middleware('throttle:20,1')
        ->name('survey.submit');
    Route::post('/partisipasi/musyawarah/{meeting}/daftar', [ServiceController::class, 'registerMeeting'])
        ->middleware('throttle:15,1')
        ->name('meeting.register');
    Route::get('/kontak', [ServiceController::class, 'contact'])->name('contact');
});

// F. POTENSI DESA & PETA DIGITAL
Route::prefix('potensi')->name('potential.')->group(function () {
    Route::get('/', [PotentialController::class, 'index'])->name('index');
    Route::get('/pertanian-perkebunan', [PotentialController::class, 'agriculture'])->name('agriculture');
    Route::get('/umkm', [PotentialController::class, 'umkm'])->name('umkm');
    Route::get('/umkm/produk/{slug}', [PotentialController::class, 'umkmProduct'])->name('umkm.product');
    Route::get('/bumdes', [PotentialController::class, 'bumdes'])->name('bumdes');
    Route::get('/wisata-budaya', [PotentialController::class, 'tourismCulture'])->name('tourism-culture');
});
Route::get('/peta-desa', [PotentialController::class, 'map'])->name('map');

// G. BERITA, AGENDA & GALERI
Route::get('/berita', [NewsMediaController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [NewsMediaController::class, 'newsShow'])->name('news.show');
Route::get('/agenda', [NewsMediaController::class, 'agendas'])->name('agendas.index');
Route::get('/galeri', [NewsMediaController::class, 'gallery'])->name('gallery.index');

// H. ASISTEN DIGITAL DESA
Route::get('/asisten', [AssistantController::class, 'index'])->name('assistant.index');
Route::post('/asisten/tanya', [AssistantController::class, 'ask'])
    ->middleware('throttle:30,1')
    ->name('assistant.ask');

// I. TENTANG WEBSITE
Route::prefix('tentang')->name('about.')->group(function () {
    Route::get('/redaksi', [AboutController::class, 'editorial'])->name('editorial');
    Route::get('/privasi', [AboutController::class, 'privacy'])->name('privacy');
});
