<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Service;
use App\Models\UmkmProduct;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            url('/'),
            url('/profil/sejarah'),
            url('/profil/visi-misi'),
            url('/profil/geografis'),
            url('/profil/pemerintahan'),
            url('/profil/lembaga'),
            url('/data/statistik'),
            url('/data/pertanian-peternakan'),
            url('/data/bumdes'),
            url('/data/indeks-desa'),
            url('/data/sid-monev'),
            url('/transparansi/apbdes'),
            url('/transparansi/perencanaan'),
            url('/transparansi/pembangunan'),
            url('/transparansi/ppid'),
            url('/layanan'),
            url('/layanan/ajukan'),
            url('/layanan/lacak'),
            url('/layanan/pengaduan'),
            url('/layanan/partisipasi'),
            url('/layanan/kontak'),
            url('/potensi'),
            url('/potensi/pertanian-perkebunan'),
            url('/potensi/umkm'),
            url('/potensi/bumdes'),
            url('/potensi/wisata-budaya'),
            url('/peta-desa'),
            url('/berita'),
            url('/agenda'),
            url('/galeri'),
            url('/asisten'),
            url('/tentang/redaksi'),
            url('/tentang/privasi'),
        ];

        foreach (News::where('status', 'published')->get(['slug']) as $n) {
            $urls[] = url("/berita/{$n->slug}");
        }
        foreach (Service::where('is_active', true)->get(['slug']) as $s) {
            $urls[] = url("/layanan/ajukan?jenis={$s->slug}");
        }
        foreach (UmkmProduct::where('is_available', true)->get(['slug']) as $p) {
            $urls[] = url("/potensi/umkm/produk/{$p->slug}");
        }

        $xml = view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /storage/private',
            'Sitemap: '.url('/sitemap.xml'),
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
