import { Link, usePage } from '@inertiajs/react';
import {
    ArrowRight,
    Building2,
    Calendar,
    Compass,
    FileText,
    Hammer,
    Landmark,
    MapPin,
    Newspaper,
    ShieldCheck,
    Sprout,
    Store,
    Users,
} from 'lucide-react';
import { Bar, BarChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import { BugisDivider, DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import VillageMap from '@/Components/VillageMap';
import MainLayout from '@/Layouts/MainLayout';
import { formatRupiah, type MapBoundaryItem, type MapCategoryItem, type MapLocationItem, type SharedProps } from '@/types';

interface HomeProps {
    profile: any;
    population: any;
    officials: any[];
    potentials: any[];
    budgetSummary: any;
    projects: any[];
    latestNews: any[];
    upcomingAgendas: any[];
    galleries: any[];
    mapLocations: MapLocationItem[];
    mapCategories: MapCategoryItem[];
    mapBoundaries: MapBoundaryItem[];
    services: any[];
    umkms: any[];
    bumdes: any;
}

export default function HomeIndex(props: HomeProps) {
    const { village } = usePage<SharedProps>().props;
    const {
        profile,
        population,
        officials,
        potentials,
        budgetSummary,
        projects,
        latestNews,
        upcomingAgendas,
        galleries,
        mapLocations,
        mapCategories,
        mapBoundaries,
        services,
        umkms,
        bumdes,
    } = props;

    const belanja = budgetSummary?.totals?.belanja ?? { budget: 0, realization: 0, remaining: 0, percentage: 0 };

    return (
        <MainLayout
            title="Beranda"
            description="Website Resmi Pemerintah Desa Kamiri, Kecamatan Balusu, Kabupaten Barru – Smart Village Digital, Transparan, dan Berbudaya."
        >
            {/* 1. HERO BANNER */}
            <section className="relative overflow-hidden bg-[#14532D] text-white">
                <div className="bugis-pattern absolute inset-0 opacity-30" />
                {profile?.hero_image_path && (
                    <img
                        src={`/storage/${profile.hero_image_path}`}
                        alt="Panorama Desa Kamiri"
                        className="absolute inset-0 h-full w-full object-cover opacity-25"
                    />
                )}
                <div className="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:py-22">
                    <div className="lg:col-span-7 space-y-5">
                        <div className="inline-flex items-center gap-2 rounded-full border border-[#D4A853]/50 bg-white/10 px-4 py-1.5 text-xs font-semibold text-[#F5F0E2] backdrop-blur-sm">
                            <span className="h-2 w-2 rounded-full bg-[#D4A853]" />
                            Website Resmi Pemerintah Desa Kamiri &bull; Kec. Balusu, Kab. Barru
                        </div>
                        <h1 className="font-display text-3xl font-bold leading-tight sm:text-5xl">
                            {profile?.hero_title ?? 'Selamat Datang di Website Resmi Pemerintah Desa Kamiri'}
                        </h1>
                        <p className="text-sm font-bold uppercase tracking-wider text-[#D4A853]">
                            {profile?.hero_subtitle ?? 'SMART VILLAGE – Desa Digital, Maju, Mandiri, Transparan, dan Berbudaya'}
                        </p>
                        <p className="max-w-2xl text-base leading-relaxed text-[#DCFCE7]">
                            {profile?.hero_description}
                        </p>
                        <div className="flex flex-wrap gap-3 pt-2">
                            <Link
                                href="/profil/geografis"
                                className="inline-flex items-center gap-2 rounded-xl bg-[#D4A853] px-6 py-3 text-sm font-bold text-[#14532D] shadow-lg transition hover:bg-[#e5ba66]"
                            >
                                <Compass className="h-4 w-4" />
                                Jelajahi Desa
                            </Link>
                            <Link
                                href="/layanan"
                                className="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-6 py-3 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white hover:text-[#14532D]"
                            >
                                <FileText className="h-4 w-4" />
                                Pelayanan Publik
                            </Link>
                        </div>
                    </div>

                    <div className="lg:col-span-5">
                        <div className="rounded-3xl border border-[#D4A853]/40 bg-white/10 p-4 backdrop-blur-md shadow-2xl">
                            <OfficialImage
                                src={profile?.hero_image_path}
                                alt="Panorama Desa Kamiri"
                                placeholderLabel="Slot Panorama Resmi Desa Kamiri"
                                className="h-64 w-full rounded-2xl object-cover"
                            />
                            <div className="mt-4 grid grid-cols-3 gap-2 text-center">
                                <div className="rounded-xl bg-white/10 p-2.5">
                                    <div className="text-xs text-[#DCFCE7]">Kecamatan</div>
                                    <div className="text-sm font-bold">{village?.district ?? 'Balusu'}</div>
                                </div>
                                <div className="rounded-xl bg-white/10 p-2.5">
                                    <div className="text-xs text-[#DCFCE7]">Kabupaten</div>
                                    <div className="text-sm font-bold">{village?.regency ?? 'Barru'}</div>
                                </div>
                                <div className="rounded-xl bg-white/10 p-2.5">
                                    <div className="text-xs text-[#DCFCE7]">Dusun</div>
                                    <div className="text-sm font-bold">4 Wilayah</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* 3. STATISTIK SINGKAT (Highlighted strip right under hero) */}
            <section className="relative z-10 -mt-6 mx-auto max-w-7xl px-4 sm:px-6">
                <div className="grid gap-4 rounded-2xl border border-[#14532D]/15 bg-white p-6 shadow-xl sm:grid-cols-2 lg:grid-cols-4">
                    <div className="flex items-center gap-4">
                        <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DCFCE7] text-[#14532D]">
                            <Users className="h-6 w-6" />
                        </div>
                        <div>
                            <div className="flex items-center gap-2 text-xs font-medium text-[#4B5E50]">
                                Jumlah Penduduk <DemoBadge isDemo={population?.is_demo} />
                            </div>
                            <div className="text-2xl font-extrabold text-[#14532D]">
                                {population ? population.total_population.toLocaleString('id-ID') : 'Disiapkan'}
                            </div>
                        </div>
                    </div>
                    <div className="flex items-center gap-4">
                        <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F5F0E2] text-[#14532D]">
                            <Building2 className="h-6 w-6 text-[#D4A853]" />
                        </div>
                        <div>
                            <div className="flex items-center gap-2 text-xs font-medium text-[#4B5E50]">
                                Kepala Keluarga <DemoBadge isDemo={population?.is_demo} />
                            </div>
                            <div className="text-2xl font-extrabold text-[#14532D]">
                                {population ? population.household_count.toLocaleString('id-ID') : 'Disiapkan'}
                            </div>
                        </div>
                    </div>
                    <div className="flex items-center gap-4">
                        <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DCFCE7] text-[#2E7D32]">
                            <Landmark className="h-6 w-6" />
                        </div>
                        <div>
                            <div className="flex items-center gap-2 text-xs font-medium text-[#4B5E50]">
                                Realisasi APBDes {budgetSummary?.budget?.fiscal_year ?? 2026}{' '}
                                <DemoBadge isDemo={budgetSummary?.budget?.is_demo} />
                            </div>
                            <div className="text-2xl font-extrabold text-[#2E7D32]">{belanja.percentage}%</div>
                        </div>
                    </div>
                    <div className="flex items-center gap-4">
                        <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F5F0E2] text-[#14532D]">
                            <FileText className="h-6 w-6" />
                        </div>
                        <div>
                            <div className="text-xs font-medium text-[#4B5E50]">Layanan Surat Online</div>
                            <div className="text-2xl font-extrabold text-[#14532D]">{services.length}+ Jenis</div>
                        </div>
                    </div>
                </div>
            </section>

            {/* 2. SAMBUTAN KEPALA DESA & 4. MENGENAL DESA KAMIRI */}
            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6">
                <div className="grid gap-10 lg:grid-cols-12 items-center">
                    <div className="lg:col-span-5">
                        <div className="overflow-hidden rounded-3xl border border-[#D4A853]/40 bg-[#F5F0E2] p-3 shadow-md">
                            <OfficialImage
                                src={profile?.head_photo_path}
                                alt="Kepala Desa Kamiri"
                                placeholderLabel="Foto Resmi Kepala Desa Kamiri"
                                className="h-80 w-full rounded-2xl object-cover"
                            />
                            <div className="p-4 text-center">
                                <div className="flex items-center justify-center gap-2">
                                    <h3 className="text-lg font-bold text-[#14532D]">{profile?.head_name ?? 'Kepala Desa Kamiri'}</h3>
                                    <DemoBadge isDemo={profile?.is_demo} />
                                </div>
                                <p className="text-xs font-semibold text-[#2E7D32]">{profile?.head_title ?? 'Kepala Desa Kamiri'}</p>
                            </div>
                        </div>
                    </div>
                    <div className="lg:col-span-7 space-y-5">
                        <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Sambutan &amp; Mengenal Desa</span>
                        <h2 className="font-display text-3xl font-bold text-[#14532D]">
                            Merawat Budaya Bugis, Membangun Desa Digital yang Transparan
                        </h2>
                        <blockquote className="rounded-2xl border-l-4 border-[#D4A853] bg-[#F5F0E2]/70 p-5 text-sm leading-relaxed text-[#26352A] whitespace-pre-line">
                            {profile?.head_greeting}
                        </blockquote>
                        <p className="text-sm leading-relaxed text-[#4B5E50]">{profile?.about_summary}</p>
                        <div className="flex flex-wrap gap-3 pt-1">
                            <Link
                                href="/profil/sejarah"
                                className="inline-flex items-center gap-1.5 rounded-xl bg-[#14532D] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#2E7D32]"
                            >
                                Sejarah Desa Kamiri <ArrowRight className="h-3.5 w-3.5" />
                            </Link>
                            <Link
                                href="/profil/visi-misi"
                                className="inline-flex items-center gap-1.5 rounded-xl border border-[#14532D]/25 px-4 py-2.5 text-xs font-bold text-[#14532D] hover:bg-[#DCFCE7]"
                            >
                                Visi &amp; Misi
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            {/* 5. PROFIL PEMERINTAHAN */}
            <section className="bg-[#F5F0E2]/75 py-16">
                <div className="mx-auto max-w-7xl px-4 sm:px-6">
                    <div className="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Tata Kelola Pemerintahan</span>
                            <h2 className="font-display text-3xl font-bold text-[#14532D]">Aparatur Pemerintah Desa Kamiri</h2>
                        </div>
                        <Link href="/profil/pemerintahan" className="inline-flex items-center gap-1 text-sm font-bold text-[#14532D] hover:underline">
                            Lihat Bagan Lengkap <ArrowRight className="h-4 w-4" />
                        </Link>
                    </div>
                    <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {officials.map((off) => (
                            <div key={off.id} className="rounded-2xl border border-[#14532D]/10 bg-white p-4 shadow-xs flex items-center gap-4">
                                <OfficialImage
                                    src={off.photo_path}
                                    alt={off.name}
                                    placeholderLabel="Foto Aparatur"
                                    className="h-20 w-20 shrink-0 rounded-xl object-cover"
                                />
                                <div className="min-w-0">
                                    <div className="flex items-center gap-1.5">
                                        <span className="text-xs font-bold text-[#2E7D32]">{off.position}</span>
                                        <DemoBadge isDemo={off.is_demo} />
                                    </div>
                                    <h3 className="truncate text-sm font-bold text-[#14532D]">{off.name}</h3>
                                    <p className="mt-1 line-clamp-2 text-xs text-[#4B5E50]">{off.duties_description}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* 6. POTENSI UNGGULAN & 13. LAYANAN PUBLIK */}
            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 space-y-16">
                <div>
                    <div className="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Sumber Daya Alam &amp; Komoditas</span>
                            <h2 className="font-display text-3xl font-bold text-[#14532D]">Potensi Unggulan Desa Kamiri</h2>
                        </div>
                        <Link href="/potensi" className="inline-flex items-center gap-1 text-sm font-bold text-[#14532D] hover:underline">
                            Semua Komoditas <ArrowRight className="h-4 w-4" />
                        </Link>
                    </div>
                    <div className="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {potentials.map((pot) => (
                            <div key={pot.id} className="overflow-hidden rounded-2xl border border-[#14532D]/10 bg-white shadow-xs transition hover:shadow-md">
                                <OfficialImage
                                    src={pot.image_path}
                                    alt={pot.title}
                                    placeholderLabel={`Potensi ${pot.title}`}
                                    className="h-40 w-full object-cover"
                                />
                                <div className="p-5">
                                    <div className="flex items-center justify-between gap-2">
                                        <span className="inline-flex items-center gap-1 text-xs font-bold text-[#2E7D32]">
                                            <Sprout className="h-3.5 w-3.5" /> {pot.category?.name}
                                        </span>
                                        <DemoBadge isDemo={pot.is_demo} />
                                    </div>
                                    <h3 className="mt-1 text-lg font-bold text-[#14532D]">{pot.title}</h3>
                                    <p className="mt-1.5 text-xs leading-relaxed text-[#4B5E50]">{pot.summary}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* 13. LAYANAN PUBLIK */}
                <div className="rounded-3xl bg-[#14532D] p-8 text-white sm:p-10">
                    <div className="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Pelayanan Mandiri Warga</span>
                            <h2 className="font-display text-3xl font-bold">Layanan Administrasi Publik Digital</h2>
                            <p className="mt-1 text-sm text-[#DCFCE7]">
                                Ajukan surat keterangan secara online dengan perlindungan data pribadi terenkripsi.
                            </p>
                        </div>
                        <div className="flex gap-2.5">
                            <Link href="/layanan/ajukan" className="rounded-xl bg-[#D4A853] px-5 py-2.5 text-xs font-bold text-[#14532D]">
                                Ajukan Surat
                            </Link>
                            <Link href="/layanan/lacak" className="rounded-xl border border-white/30 px-5 py-2.5 text-xs font-bold text-white hover:bg-white hover:text-[#14532D]">
                                Lacak Permohonan
                            </Link>
                        </div>
                    </div>
                    <div className="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {services.map((svc) => (
                            <Link
                                key={svc.id}
                                href={`/layanan/ajukan?jenis=${svc.slug}`}
                                className="group rounded-2xl border border-white/15 bg-white/10 p-5 transition hover:bg-white hover:text-[#14532D]"
                            >
                                <div className="flex items-center justify-between text-xs font-semibold text-[#D4A853] group-hover:text-[#2E7D32]">
                                    <span>{svc.category}</span>
                                    <span>{svc.official_fee}</span>
                                </div>
                                <h3 className="mt-1.5 text-base font-bold">{svc.name}</h3>
                                <p className="mt-1 text-xs opacity-85 line-clamp-2">{svc.summary}</p>
                            </Link>
                        ))}
                    </div>
                </div>
            </section>

            {/* 7. TRANSPARANSI APBDES & 8. INFORMASI PEMBANGUNAN */}
            <section className="bg-[#F5F0E2]/70 py-16">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 space-y-14">
                    <div className="grid gap-8 lg:grid-cols-12 items-center">
                        <div className="lg:col-span-5 space-y-4">
                            <div className="flex items-center gap-2">
                                <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Transparansi &amp; Jaga Desa</span>
                                <DemoBadge isDemo={budgetSummary?.budget?.is_demo} />
                            </div>
                            <h2 className="font-display text-3xl font-bold text-[#14532D]">Transparansi APBDes Tahun 2026</h2>
                            <p className="text-sm text-[#4B5E50]">
                                Persentase realisasi dihitung otomatis dari database: (Total Realisasi / Total Anggaran) &times; 100%.
                            </p>
                            <div className="grid grid-cols-2 gap-3">
                                <div className="rounded-2xl bg-white p-4 shadow-xs">
                                    <div className="text-xs text-[#4B5E50]">Total Anggaran Belanja</div>
                                    <div className="mt-1 text-base font-extrabold text-[#14532D]">{formatRupiah(belanja.budget)}</div>
                                </div>
                                <div className="rounded-2xl bg-white p-4 shadow-xs">
                                    <div className="text-xs text-[#4B5E50]">Total Realisasi</div>
                                    <div className="mt-1 text-base font-extrabold text-[#2E7D32]">{formatRupiah(belanja.realization)}</div>
                                </div>
                            </div>
                            <Link
                                href="/transparansi/apbdes"
                                className="inline-flex items-center gap-2 rounded-xl bg-[#14532D] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#2E7D32]"
                            >
                                Lihat Rincian APBDes &amp; Grafik Lengkap <ArrowRight className="h-4 w-4" />
                            </Link>
                        </div>

                        <div className="lg:col-span-7 rounded-2xl border border-[#14532D]/10 bg-white p-5 shadow-sm">
                            <h3 className="mb-4 text-sm font-bold text-[#14532D]">Anggaran vs Realisasi per Bidang (Rp)</h3>
                            <div className="h-72 w-full">
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart data={budgetSummary?.sectors ?? []}>
                                        <CartesianGrid strokeDasharray="3 3" stroke="#E5E7EB" />
                                        <XAxis dataKey="sector" tick={{ fontSize: 11 }} />
                                        <YAxis tickFormatter={(v) => `${Math.round(v / 1000000)}Jt`} tick={{ fontSize: 11 }} />
                                        <Tooltip formatter={(val: any) => formatRupiah(Number(val))} />
                                        <Bar dataKey="budget" name="Anggaran" fill="#14532D" radius={[6, 6, 0, 0]} />
                                        <Bar dataKey="realization" name="Realisasi" fill="#D4A853" radius={[6, 6, 0, 0]} />
                                    </BarChart>
                                </ResponsiveContainer>
                            </div>
                        </div>
                    </div>

                    {/* 8. INFORMASI PEMBANGUNAN */}
                    <div>
                        <div className="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Progres Fisik &amp; Infrastruktur</span>
                                <h2 className="font-display text-2xl font-bold text-[#14532D]">Informasi Pembangunan Desa</h2>
                            </div>
                            <Link href="/transparansi/pembangunan" className="text-sm font-bold text-[#14532D] hover:underline">
                                Semua Proyek &rarr;
                            </Link>
                        </div>
                        <div className="mt-6 grid gap-5 md:grid-cols-2">
                            {projects.map((p) => (
                                <div key={p.id} className="rounded-2xl border border-[#14532D]/10 bg-white p-5 shadow-xs">
                                    <div className="flex items-center justify-between gap-2">
                                        <span className="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3 py-0.5 text-xs font-bold text-[#14532D]">
                                            <Hammer className="h-3.5 w-3.5" /> {p.status.toUpperCase()}
                                        </span>
                                        <DemoBadge isDemo={p.is_demo} />
                                    </div>
                                    <h3 className="mt-2 text-base font-bold text-[#14532D]">{p.name}</h3>
                                    <div className="mt-1 text-xs text-[#4B5E50]">
                                        Lokasi: {p.location} &bull; Sumber: {p.funding_source}
                                    </div>
                                    <div className="mt-3">
                                        <div className="flex justify-between text-xs font-semibold">
                                            <span>Progres Pekerjaan</span>
                                            <span>{p.progress_percentage}%</span>
                                        </div>
                                        <div className="mt-1 h-2.5 w-full overflow-hidden rounded-full bg-[#F5F0E2]">
                                            <div className="h-full rounded-full bg-[#2E7D32]" style={{ width: `${p.progress_percentage}%` }} />
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* 9. BERITA TERBARU & 10. AGENDA DESA */}
            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6">
                <div className="grid gap-10 lg:grid-cols-12">
                    <div className="lg:col-span-8">
                        <div className="flex items-end justify-between">
                            <div>
                                <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Kabar Terkini</span>
                                <h2 className="font-display text-3xl font-bold text-[#14532D]">Berita Desa Kamiri</h2>
                            </div>
                            <Link href="/berita" className="text-sm font-bold text-[#14532D] hover:underline">
                                Indeks Berita &rarr;
                            </Link>
                        </div>
                        <div className="mt-6 grid gap-5 sm:grid-cols-2">
                            {latestNews.map((item) => (
                                <Link
                                    key={item.id}
                                    href={`/berita/${item.slug}`}
                                    className="group overflow-hidden rounded-2xl border border-[#14532D]/10 bg-white shadow-xs transition hover:shadow-md"
                                >
                                    <OfficialImage
                                        src={item.thumbnail_path}
                                        alt={item.title}
                                        placeholderLabel="Dokumentasi Berita Desa"
                                        className="h-40 w-full object-cover"
                                    />
                                    <div className="p-4">
                                        <div className="flex items-center justify-between gap-2 text-xs">
                                            <span className="inline-flex items-center gap-1 font-bold text-[#2E7D32]">
                                                <Newspaper className="h-3.5 w-3.5" /> {item.category?.name}
                                            </span>
                                            <DemoBadge isDemo={item.is_demo} />
                                        </div>
                                        <h3 className="mt-1.5 font-bold text-[#14532D] group-hover:text-[#2E7D32] line-clamp-2">{item.title}</h3>
                                        <p className="mt-1 text-xs text-[#4B5E50] line-clamp-2">{item.excerpt}</p>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>

                    <div className="lg:col-span-4">
                        <div className="flex items-end justify-between">
                            <div>
                                <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Kalender Kegiatan</span>
                                <h2 className="font-display text-2xl font-bold text-[#14532D]">Agenda Desa</h2>
                            </div>
                            <Link href="/agenda" className="text-xs font-bold text-[#14532D] hover:underline">
                                Semua &rarr;
                            </Link>
                        </div>
                        <div className="mt-6 space-y-3">
                            {upcomingAgendas.length === 0 ? (
                                <div className="rounded-2xl bg-[#F5F0E2] p-5 text-sm text-[#4B5E50]">
                                    Agenda kegiatan resmi sedang disiapkan oleh Pemerintah Desa Kamiri.
                                </div>
                            ) : (
                                upcomingAgendas.map((ag) => (
                                    <div key={ag.id} className="rounded-2xl border border-[#14532D]/10 bg-[#F5F0E2]/60 p-4">
                                        <div className="flex items-center justify-between gap-2 text-xs font-bold text-[#2E7D32]">
                                            <span className="inline-flex items-center gap-1">
                                                <Calendar className="h-3.5 w-3.5" />
                                                {new Date(ag.event_date).toLocaleDateString('id-ID', {
                                                    day: 'numeric',
                                                    month: 'short',
                                                    year: 'numeric',
                                                })}
                                            </span>
                                            <DemoBadge isDemo={ag.is_demo} />
                                        </div>
                                        <h3 className="mt-1 text-sm font-bold text-[#14532D]">{ag.title}</h3>
                                        <div className="mt-1 flex items-center gap-1 text-xs text-[#4B5E50]">
                                            <MapPin className="h-3 w-3" /> {ag.location}
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    </div>
                </div>
            </section>

            {/* 11. GALERI KEGIATAN & 14. UMKM DAN BUMDESA */}
            <section className="bg-[#F5F0E2]/70 py-16">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 space-y-14">
                    <div>
                        <div className="flex items-end justify-between">
                            <div>
                                <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Dokumentasi Visual</span>
                                <h2 className="font-display text-3xl font-bold text-[#14532D]">Galeri Kegiatan Desa</h2>
                            </div>
                            <Link href="/galeri" className="text-sm font-bold text-[#14532D] hover:underline">
                                Buka Galeri &rarr;
                            </Link>
                        </div>
                        <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            {galleries.map((g) => (
                                <div key={g.id} className="overflow-hidden rounded-2xl border border-[#14532D]/10 bg-white shadow-xs">
                                    <OfficialImage
                                        src={g.file_path}
                                        alt={g.title}
                                        placeholderLabel={g.media_type === 'video' ? 'Slot Video Resmi Kamiri' : 'Slot Foto Resmi Kamiri'}
                                        className="h-44 w-full object-cover"
                                    />
                                    <div className="p-4">
                                        <div className="flex items-center justify-between gap-2">
                                            <span className="text-[11px] font-bold uppercase text-[#2E7D32]">{g.media_type}</span>
                                            <DemoBadge isDemo={g.is_demo} />
                                        </div>
                                        <h3 className="mt-1 text-sm font-bold text-[#14532D]">{g.title}</h3>
                                        <p className="mt-1 text-xs text-[#4B5E50] line-clamp-2">{g.caption}</p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* 14. UMKM & BUMDESA */}
                    <div className="grid gap-8 lg:grid-cols-12">
                        <div className="lg:col-span-5 rounded-3xl bg-[#14532D] p-7 text-white">
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Ekonomi Desa</span>
                                <DemoBadge isDemo={bumdes?.is_demo} />
                            </div>
                            <h3 className="mt-2 font-display text-2xl font-bold">{bumdes?.name ?? 'BUMDesa Kamiri'}</h3>
                            <p className="mt-2 text-sm text-[#DCFCE7]">{bumdes?.description}</p>
                            <div className="mt-5 flex flex-wrap gap-3">
                                <Link href="/potensi/bumdes" className="rounded-xl bg-[#D4A853] px-4 py-2 text-xs font-bold text-[#14532D]">
                                    Profil BUMDesa
                                </Link>
                                <Link href="/potensi/umkm" className="rounded-xl border border-white/30 px-4 py-2 text-xs font-bold text-white">
                                    Direktori UMKM
                                </Link>
                            </div>
                        </div>

                        <div className="lg:col-span-7 grid gap-4 sm:grid-cols-2">
                            {umkms.map((u) => (
                                <div key={u.id} className="rounded-2xl border border-[#14532D]/10 bg-white p-5 shadow-xs">
                                    <div className="flex items-center justify-between">
                                        <span className="inline-flex items-center gap-1 text-xs font-bold text-[#2E7D32]">
                                            <Store className="h-3.5 w-3.5" /> {u.category}
                                        </span>
                                        <DemoBadge isDemo={u.is_demo} />
                                    </div>
                                    <h3 className="mt-1.5 text-base font-bold text-[#14532D]">{u.business_name}</h3>
                                    <p className="mt-1 text-xs text-[#4B5E50] line-clamp-2">{u.description}</p>
                                    <div className="mt-3 flex items-center justify-between">
                                        <span className="text-xs text-[#4B5E50]">{u.products?.length ?? 0} Produk</span>
                                        <Link href="/potensi/umkm" className="text-xs font-bold text-[#14532D] hover:underline">
                                            Lihat Produk &rarr;
                                        </Link>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* 12. PETA DESA */}
            <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6">
                <div className="text-center max-w-2xl mx-auto mb-8">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#2E7D32]">Pemetaan Spasial Smart Village</span>
                    <h2 className="mt-1 font-display text-3xl font-bold text-[#14532D]">Peta Digital Desa Kamiri</h2>
                    <BugisDivider />
                    <p className="text-sm text-[#4B5E50]">
                        Jelajahi lokasi kantor desa, fasilitas pendidikan, kesehatan, tempat ibadah, sentra UMKM, lahan pertanian, wisata, dan titik pembangunan.
                    </p>
                </div>
                <VillageMap locations={mapLocations} categories={mapCategories} boundaries={mapBoundaries} heightClass="h-[420px]" />
                <div className="mt-4 flex items-center justify-between text-xs text-[#4B5E50]">
                    <span className="inline-flex items-center gap-1.5">
                        <ShieldCheck className="h-4 w-4 text-[#2E7D32]" />
                        Koordinat &amp; poligon batas indikatif dapat diperbarui dengan data resmi GIS Pemerintah Desa melalui Admin.
                    </span>
                    <Link href="/peta-desa" className="font-bold text-[#14532D] hover:underline">
                        Buka Peta Layar Penuh &rarr;
                    </Link>
                </div>
            </section>
        </MainLayout>
    );
}
