import { useState, type ReactNode } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    ChevronDown,
    FileCheck2,
    Mail,
    MapPin,
    Menu,
    Phone,
    Search,
    ShieldCheck,
    X,
} from 'lucide-react';
import { KamiriEmblem } from '@/Components/KamiriEmblem';
import ChatbotWidget from '@/Components/ChatbotWidget';
import type { SharedProps } from '@/types';

interface NavGroup {
    label: string;
    href?: string;
    children?: { label: string; href: string }[];
}

const navGroups: NavGroup[] = [
    { label: 'Beranda', href: '/' },
    {
        label: 'Profil Desa',
        children: [
            { label: 'Sejarah & Asal-Usul', href: '/profil/sejarah' },
            { label: 'Visi & Misi', href: '/profil/visi-misi' },
            { label: 'Geografis & Batas Wilayah', href: '/profil/geografis' },
            { label: 'Struktur & Aparatur', href: '/profil/pemerintahan' },
            { label: 'BPD & Lembaga Desa', href: '/profil/lembaga' },
        ],
    },
    {
        label: 'Data Desa',
        children: [
            { label: 'Statistik Penduduk & Sosial', href: '/data/statistik' },
            { label: 'Pertanian & Peternakan', href: '/data/pertanian-peternakan' },
            { label: 'Data BUMDesa', href: '/data/bumdes' },
            { label: 'Indeks Desa (IDM)', href: '/data/indeks-desa' },
            { label: 'Data SID & Monev Dana Desa', href: '/data/sid-monev' },
        ],
    },
    {
        label: 'Transparansi',
        children: [
            { label: 'APBDes & Realisasi 2026', href: '/transparansi/apbdes' },
            { label: 'RPJM, RKP & Dokumen Publik', href: '/transparansi/perencanaan' },
            { label: 'Program & Progres Pembangunan', href: '/transparansi/pembangunan' },
            { label: 'PPID Desa & Permohonan Informasi', href: '/transparansi/ppid' },
        ],
    },
    {
        label: 'Layanan Publik',
        children: [
            { label: 'Daftar Layanan & SOP', href: '/layanan' },
            { label: 'Pengajuan Surat Online', href: '/layanan/ajukan' },
            { label: 'Lacak Permohonan Surat', href: '/layanan/lacak' },
            { label: 'Pengaduan Masyarakat', href: '/layanan/pengaduan' },
            { label: 'Aspirasi, Survei & Musyawarah', href: '/layanan/partisipasi' },
            { label: 'Kontak & Integrasi Instansi', href: '/layanan/kontak' },
        ],
    },
    {
        label: 'Potensi & Peta',
        children: [
            { label: 'Potensi & Komoditas Unggulan', href: '/potensi' },
            { label: 'Pertanian & Perkebunan', href: '/potensi/pertanian-perkebunan' },
            { label: 'Direktori UMKM', href: '/potensi/umkm' },
            { label: 'BUMDesa Kamiri', href: '/potensi/bumdes' },
            { label: 'Wisata & Budaya Bugis', href: '/potensi/wisata-budaya' },
            { label: 'Peta Digital Desa', href: '/peta-desa' },
        ],
    },
    {
        label: 'Berita & Galeri',
        children: [
            { label: 'Berita Desa', href: '/berita' },
            { label: 'Agenda & Kalender Kegiatan', href: '/agenda' },
            { label: 'Galeri Foto & Video', href: '/galeri' },
            { label: 'Asisten Digital Desa', href: '/asisten' },
            { label: 'Tim Redaksi & Kebijakan Privasi', href: '/tentang/redaksi' },
        ],
    },
];

export default function MainLayout({
    title,
    description,
    children,
}: {
    title?: string;
    description?: string;
    children: ReactNode;
}) {
    const { village, settings, flash } = usePage<SharedProps>().props;
    const [mobileOpen, setMobileOpen] = useState(false);
    const [searchText, setSearchText] = useState('');

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        if (searchText.trim()) {
            router.get('/cari', { q: searchText.trim() });
            setMobileOpen(false);
        }
    };

    return (
        <div className="min-h-screen flex flex-col bg-white text-[#26352A]">
            <Head title={title}>
                {description && <meta name="description" content={description} />}
                <meta property="og:title" content={title ? `${title} - Smart Village Desa Kamiri` : 'Smart Village Desa Kamiri'} />
                <meta
                    property="og:description"
                    content={
                        description ||
                        'Website Resmi Pemerintah Desa Kamiri, Kecamatan Balusu, Kabupaten Barru, Provinsi Sulawesi Selatan.'
                    }
                />
                <meta property="og:type" content="website" />
            </Head>

            {/* Top Info Strip */}
            <div className="bugis-border-top h-1.5 w-full" />
            <div className="bg-[#14532D] text-white text-xs">
                <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6">
                    <div className="flex flex-wrap items-center gap-4">
                        <span className="inline-flex items-center gap-1.5 font-medium text-[#DCFCE7]">
                            <MapPin className="h-3.5 w-3.5 text-[#D4A853]" />
                            Kec. {village?.district ?? 'Balusu'}, Kab. {village?.regency ?? 'Barru'}, Prov. {village?.province ?? 'Sulawesi Selatan'}
                        </span>
                        {village?.email && (
                            <span className="hidden md:inline-flex items-center gap-1.5 text-white/90">
                                <Mail className="h-3.5 w-3.5 text-[#D4A853]" />
                                {village.email}
                            </span>
                        )}
                    </div>
                    <div className="flex items-center gap-3">
                        <Link href="/transparansi/ppid" className="hover:text-[#D4A853] transition">
                            PPID Desa
                        </Link>
                        <span className="text-white/30">|</span>
                        <Link href="/layanan/lacak" className="hover:text-[#D4A853] transition">
                            Lacak Surat
                        </Link>
                        <span className="text-white/30">|</span>
                        <a href="/admin" className="inline-flex items-center gap-1 text-[#D4A853] hover:underline font-medium">
                            <ShieldCheck className="h-3.5 w-3.5" />
                            Portal Admin
                        </a>
                    </div>
                </div>
            </div>

            {/* Sticky Main Header */}
            <header className="sticky top-0 z-40 border-b border-[#14532D]/10 bg-white/95 backdrop-blur-md">
                <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
                    <Link href="/" className="flex items-center gap-3 shrink-0">
                        <KamiriEmblem className="h-11 w-11 shrink-0" />
                        <div>
                            <div className="text-base font-extrabold tracking-tight text-[#14532D] leading-tight">
                                Pemerintah {village?.name ?? 'Desa Kamiri'}
                            </div>
                            <div className="text-[11px] font-medium text-[#4B5E50]">
                                Kec. {village?.district ?? 'Balusu'} &bull; Kab. {village?.regency ?? 'Barru'}
                            </div>
                        </div>
                    </Link>

                    {/* Desktop Navigation */}
                    <nav className="hidden xl:flex items-center gap-1" aria-label="Navigasi Utama">
                        {navGroups.map((group) =>
                            group.children ? (
                                <div key={group.label} className="group relative">
                                    <button
                                        type="button"
                                        className="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 text-[13px] font-semibold text-[#26352A] transition hover:bg-[#DCFCE7]/60 hover:text-[#14532D]"
                                    >
                                        {group.label}
                                        <ChevronDown className="h-3.5 w-3.5 opacity-70" />
                                    </button>
                                    <div className="invisible absolute left-0 top-full w-60 pt-1.5 opacity-0 transition-all group-hover:visible group-hover:opacity-100">
                                        <div className="rounded-xl border border-[#14532D]/10 bg-white p-1.5 shadow-xl">
                                            {group.children.map((sub) => (
                                                <Link
                                                    key={sub.href}
                                                    href={sub.href}
                                                    className="block rounded-lg px-3 py-2 text-xs font-medium text-[#26352A] transition hover:bg-[#DCFCE7]/70 hover:text-[#14532D]"
                                                >
                                                    {sub.label}
                                                </Link>
                                            ))}
                                        </div>
                                    </div>
                                </div>
                            ) : (
                                <Link
                                    key={group.label}
                                    href={group.href!}
                                    className="rounded-lg px-2.5 py-2 text-[13px] font-semibold text-[#26352A] transition hover:bg-[#DCFCE7]/60 hover:text-[#14532D]"
                                >
                                    {group.label}
                                </Link>
                            ),
                        )}
                    </nav>

                    {/* Search & Online Service CTA */}
                    <div className="hidden lg:flex items-center gap-2.5">
                        <form onSubmit={handleSearch} className="relative">
                            <input
                                type="search"
                                value={searchText}
                                onChange={(e) => setSearchText(e.target.value)}
                                placeholder="Cari info desa..."
                                className="w-40 rounded-full border border-[#14532D]/20 bg-[#F5F0E2]/60 py-1.5 pl-3.5 pr-8 text-xs focus:w-52 focus:border-[#14532D] focus:bg-white focus:outline-none transition-all"
                            />
                            <button
                                type="submit"
                                className="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#14532D]"
                                aria-label="Cari"
                            >
                                <Search className="h-3.5 w-3.5" />
                            </button>
                        </form>
                        <Link
                            href="/layanan/ajukan"
                            className="inline-flex items-center gap-1.5 rounded-full bg-[#14532D] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#2E7D32]"
                        >
                            <FileCheck2 className="h-3.5 w-3.5 text-[#D4A853]" />
                            Layanan Online
                        </Link>
                    </div>

                    {/* Mobile Hamburger */}
                    <button
                        type="button"
                        onClick={() => setMobileOpen((v) => !v)}
                        className="xl:hidden rounded-lg p-2 text-[#14532D] hover:bg-[#DCFCE7]"
                        aria-label="Menu navigasi"
                    >
                        {mobileOpen ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
                    </button>
                </div>

                {/* Mobile Drawer */}
                {mobileOpen && (
                    <div className="xl:hidden border-t border-gray-100 bg-white px-4 py-4 max-h-[80vh] overflow-y-auto">
                        <form onSubmit={handleSearch} className="mb-4 flex gap-2">
                            <input
                                type="search"
                                value={searchText}
                                onChange={(e) => setSearchText(e.target.value)}
                                placeholder="Cari berita, layanan, potensi..."
                                className="flex-1 rounded-xl border border-gray-200 px-3 py-2 text-sm"
                            />
                            <button type="submit" className="rounded-xl bg-[#14532D] px-4 text-sm font-semibold text-white">
                                Cari
                            </button>
                        </form>
                        <div className="space-y-3">
                            {navGroups.map((g) => (
                                <div key={g.label} className="border-b border-gray-100 pb-2">
                                    {g.href ? (
                                        <Link
                                            href={g.href}
                                            onClick={() => setMobileOpen(false)}
                                            className="block py-1.5 font-bold text-[#14532D]"
                                        >
                                            {g.label}
                                        </Link>
                                    ) : (
                                        <>
                                            <div className="py-1 text-xs font-bold uppercase tracking-wider text-[#2E7D32]">
                                                {g.label}
                                            </div>
                                            <div className="grid grid-cols-1 gap-1 pl-2">
                                                {g.children?.map((sub) => (
                                                    <Link
                                                        key={sub.href}
                                                        href={sub.href}
                                                        onClick={() => setMobileOpen(false)}
                                                        className="py-1 text-sm text-[#26352A] hover:text-[#14532D]"
                                                    >
                                                        {sub.label}
                                                    </Link>
                                                ))}
                                            </div>
                                        </>
                                    )}
                                </div>
                            ))}
                        </div>
                        <Link
                            href="/layanan/ajukan"
                            onClick={() => setMobileOpen(false)}
                            className="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#14532D] py-3 text-sm font-bold text-white"
                        >
                            <FileCheck2 className="h-4 w-4 text-[#D4A853]" />
                            Ajukan Layanan Online
                        </Link>
                    </div>
                )}
            </header>

            {/* Flash & Receipt Alerts */}
            {(flash?.success || flash?.error || flash?.receipt) && (
                <div className="mx-auto mt-4 w-full max-w-5xl px-4 sm:px-6 space-y-3">
                    {flash.success && (
                        <div className="rounded-xl border border-[#2E7D32]/30 bg-[#DCFCE7] px-4 py-3 text-sm font-medium text-[#14532D]">
                            {flash.success}
                        </div>
                    )}
                    {flash.error && (
                        <div className="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                            {flash.error}
                        </div>
                    )}
                    {flash.receipt && (
                        <div className="rounded-2xl border-2 border-[#D4A853] bg-[#F5F0E2] p-5 shadow-sm">
                            <div className="text-xs font-bold uppercase tracking-wider text-[#14532D]">
                                Bukti Pengajuan {flash.receipt.type} Berhasil Disimpan
                            </div>
                            <div className="mt-2 grid gap-3 sm:grid-cols-2">
                                <div className="rounded-xl bg-white p-3">
                                    <div className="text-xs text-[#4B5E50]">Nomor Registrasi / Tiket</div>
                                    <div className="text-lg font-extrabold text-[#14532D] select-all">{flash.receipt.number}</div>
                                </div>
                                <div className="rounded-xl bg-white p-3">
                                    <div className="text-xs text-[#4B5E50]">PIN Verifikasi Rahasia (Catat & Simpan)</div>
                                    <div className="text-lg font-extrabold text-[#2E7D32] select-all">{flash.receipt.pin}</div>
                                </div>
                            </div>
                            <p className="mt-2 text-xs text-[#4B5E50]">
                                Demi perlindungan data pribadi (UU PDP), PIN ini hanya ditampilkan satu kali dan diperlukan saat melacak status.
                            </p>
                        </div>
                    )}
                </div>
            )}

            {/* Main Content */}
            <main className="flex-1">{children}</main>

            {/* Official Footer */}
            <footer className="mt-16 bg-[#14532D] text-white">
                <div className="bugis-border-top h-1.5 w-full" />
                <div className="mx-auto max-w-7xl px-4 py-12 sm:px-6">
                    <div className="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <div className="flex items-center gap-3">
                                <KamiriEmblem className="h-12 w-12" />
                                <div>
                                    <div className="text-base font-bold">Pemerintah {village?.name ?? 'Desa Kamiri'}</div>
                                    <div className="text-xs text-[#DCFCE7]">
                                        Kec. {village?.district ?? 'Balusu'}, Kab. {village?.regency ?? 'Barru'}
                                    </div>
                                </div>
                            </div>
                            <p className="mt-4 text-sm leading-relaxed text-[#DCFCE7]/90">
                                {village?.tagline ?? 'SMART VILLAGE – Desa Digital, Maju, Mandiri, Transparan, dan Berbudaya.'}
                            </p>
                            <div className="mt-4 flex gap-3 text-xs">
                                <a href={settings?.social_facebook || '#'} className="rounded-lg bg-white/10 px-3 py-1.5 hover:bg-[#D4A853] hover:text-[#14532D] transition">
                                    Facebook
                                </a>
                                <a href={settings?.social_instagram || '#'} className="rounded-lg bg-white/10 px-3 py-1.5 hover:bg-[#D4A853] hover:text-[#14532D] transition">
                                    Instagram
                                </a>
                                <a href={settings?.social_youtube || '#'} className="rounded-lg bg-white/10 px-3 py-1.5 hover:bg-[#D4A853] hover:text-[#14532D] transition">
                                    YouTube
                                </a>
                            </div>
                        </div>

                        <div>
                            <h3 className="text-sm font-bold uppercase tracking-wider text-[#D4A853]">Kontak Kantor Desa</h3>
                            <ul className="mt-4 space-y-2.5 text-sm text-[#DCFCE7]/90">
                                <li className="flex items-start gap-2">
                                    <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-[#D4A853]" />
                                    <span>{village?.office_address ?? 'Kecamatan Balusu, Kabupaten Barru, Sulawesi Selatan'}</span>
                                </li>
                                <li className="flex items-center gap-2">
                                    <Phone className="h-4 w-4 shrink-0 text-[#D4A853]" />
                                    <span>{village?.phone ?? '(0427) -'}</span>
                                </li>
                                <li className="flex items-center gap-2">
                                    <Mail className="h-4 w-4 shrink-0 text-[#D4A853]" />
                                    <span>{village?.email ?? 'pemdes@kamiri.desa.id'}</span>
                                </li>
                            </ul>
                        </div>

                        <div>
                            <h3 className="text-sm font-bold uppercase tracking-wider text-[#D4A853]">Layanan & Transparansi</h3>
                            <ul className="mt-4 space-y-2 text-sm text-[#DCFCE7]/90">
                                <li><Link href="/layanan/ajukan" className="hover:text-[#D4A853]">Pengajuan Surat Online</Link></li>
                                <li><Link href="/layanan/lacak" className="hover:text-[#D4A853]">Lacak Permohonan</Link></li>
                                <li><Link href="/layanan/pengaduan" className="hover:text-[#D4A853]">Pengaduan Masyarakat</Link></li>
                                <li><Link href="/transparansi/apbdes" className="hover:text-[#D4A853]">Transparansi APBDes 2026</Link></li>
                                <li><Link href="/transparansi/ppid" className="hover:text-[#D4A853]">PPID Desa Kamiri</Link></li>
                                <li><Link href="/peta-desa" className="hover:text-[#D4A853]">Peta Digital Desa</Link></li>
                            </ul>
                        </div>

                        <div>
                            <h3 className="text-sm font-bold uppercase tracking-wider text-[#D4A853]">Pengelola & Tata Kelola</h3>
                            <ul className="mt-4 space-y-2 text-sm text-[#DCFCE7]/90">
                                <li><Link href="/tentang/redaksi" className="hover:text-[#D4A853]">Tim Redaksi & Pengelola Website</Link></li>
                                <li><Link href="/tentang/privasi" className="hover:text-[#D4A853]">Kebijakan Privasi (UU PDP)</Link></li>
                                <li><Link href="/layanan/partisipasi" className="hover:text-[#D4A853]">Aspirasi & Musyawarah Warga</Link></li>
                                <li><Link href="/asisten" className="hover:text-[#D4A853]">Asisten Digital Desa Kamiri</Link></li>
                            </ul>
                        </div>
                    </div>

                    <div className="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/15 pt-6 text-xs text-[#DCFCE7]/80 sm:flex-row">
                        <div>
                            &copy; {new Date().getFullYear()} Pemerintah Desa Kamiri, Kec. Balusu, Kab. Barru, Sulawesi Selatan.
                        </div>
                        <div>Dikembangkan untuk Keterbukaan Informasi &amp; Pelayanan Publik Smart Village</div>
                    </div>
                </div>
            </footer>

            <ChatbotWidget />
        </div>
    );
}
