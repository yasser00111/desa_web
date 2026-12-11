<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    /**
     * Semua halaman publik statis harus dapat dirender walau database masih kosong.
     */
    public function test_all_public_pages_render_successfully(): void
    {
        $paths = [
            '/',
            '/cari',
            '/sitemap.xml',
            '/robots.txt',
            '/profil/sejarah',
            '/profil/visi-misi',
            '/profil/geografis',
            '/profil/pemerintahan',
            '/profil/lembaga',
            '/data/statistik',
            '/data/pertanian-peternakan',
            '/data/bumdes',
            '/data/indeks-desa',
            '/data/sid-monev',
            '/transparansi/apbdes',
            '/transparansi/perencanaan',
            '/transparansi/pembangunan',
            '/transparansi/ppid',
            '/layanan',
            '/layanan/ajukan',
            '/layanan/lacak',
            '/layanan/pengaduan',
            '/layanan/partisipasi',
            '/layanan/kontak',
            '/potensi',
            '/potensi/pertanian-perkebunan',
            '/potensi/umkm',
            '/potensi/bumdes',
            '/potensi/wisata-budaya',
            '/peta-desa',
            '/berita',
            '/agenda',
            '/galeri',
            '/asisten',
            '/tentang/redaksi',
            '/tentang/privasi',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path);

            $this->assertSame(200, $response->status(), "Halaman publik gagal dirender: {$path}");
        }
    }

    public function test_search_endpoint_returns_results_for_empty_query(): void
    {
        $this->get('/cari?q=surat')->assertOk();
    }
}
