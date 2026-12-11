import { Link } from '@inertiajs/react';
import { ArrowRight, Sprout, Store } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function PotentialIndex({
    categories,
    commodities,
    umkms,
    bumdes,
}: {
    categories: any[];
    commodities: any[];
    umkms: any[];
    bumdes: any;
}) {
    return (
        <MainLayout title="Potensi & Produk Unggulan Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-7xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Ekonomi &amp; Sumber Daya Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Potensi Desa &amp; Komoditas Unggulan Kamiri</h1>
                    <p className="mt-2 max-w-2xl text-sm text-[#DCFCE7]">
                        Menampilkan kategori komoditas unggulan, pertanian, perkebunan, peternakan, UMKM, BUMDesa, wisata, dan budaya lokal.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-12 sm:px-6 space-y-12">
                <div>
                    <div className="flex flex-wrap items-end justify-between gap-2">
                        <h2 className="font-display text-2xl font-bold text-[#14532D]">10 Kategori Komoditas Unggulan Desa Kamiri</h2>
                        <Link href="/potensi/pertanian-perkebunan" className="text-xs font-bold text-[#14532D] hover:underline">
                            Detail Pertanian &amp; Perkebunan &rarr;
                        </Link>
                    </div>
                    <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                        {commodities.map((c) => (
                            <div key={c.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-4 shadow-xs">
                                <div className="flex items-center justify-between">
                                    <span className="inline-flex items-center gap-1 text-[11px] font-bold text-[#2E7D32]">
                                        <Sprout className="h-3.5 w-3.5" /> {c.sector}
                                    </span>
                                    <DemoBadge isDemo={c.is_demo} />
                                </div>
                                <h3 className="mt-2 text-base font-bold text-[#14532D]">{c.name}</h3>
                                <p className="mt-1 text-[11px] text-[#4B5E50]">{c.production_volume_note}</p>
                            </div>
                        ))}
                    </div>
                </div>

                {categories.map((cat) => (
                    <div key={cat.id}>
                        <h2 className="font-display text-2xl font-bold text-[#14532D]">{cat.name}</h2>
                        <div className="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            {(cat.potentials ?? []).map((p: any) => (
                                <div key={p.id} className="overflow-hidden rounded-2xl border border-[#14532D]/15 bg-white shadow-xs">
                                    <OfficialImage
                                        src={p.image_path}
                                        alt={p.title}
                                        placeholderLabel={`Potensi ${p.title}`}
                                        className="h-40 w-full object-cover"
                                    />
                                    <div className="p-5">
                                        <div className="flex justify-between">
                                            <span className="text-xs font-bold text-[#2E7D32]">{cat.sector}</span>
                                            <DemoBadge isDemo={p.is_demo} />
                                        </div>
                                        <h3 className="mt-1 text-lg font-bold text-[#14532D]">{p.title}</h3>
                                        <p className="mt-1 text-xs text-[#4B5E50]">{p.summary}</p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                ))}

                <div className="grid gap-6 md:grid-cols-2">
                    <Link href="/potensi/umkm" className="rounded-3xl bg-[#F5F0E2] p-6 hover:ring-2 hover:ring-[#14532D] transition">
                        <Store className="h-7 w-7 text-[#14532D]" />
                        <h3 className="mt-3 font-display text-2xl font-bold text-[#14532D]">Direktori UMKM ({umkms.length})</h3>
                        <p className="mt-1 text-sm text-[#4B5E50]">Telusuri produk unggulan warga dan hubungi penjual secara langsung via WhatsApp.</p>
                        <span className="mt-3 inline-flex items-center gap-1 text-xs font-bold text-[#14532D]">
                            Buka Direktori UMKM <ArrowRight className="h-3.5 w-3.5" />
                        </span>
                    </Link>

                    <Link href="/potensi/bumdes" className="rounded-3xl bg-[#14532D] p-6 text-white hover:bg-[#1a6337] transition">
                        <span className="text-xs font-bold uppercase text-[#D4A853]">Lembaga Ekonomi Desa</span>
                        <h3 className="mt-2 font-display text-2xl font-bold">{bumdes?.name ?? 'BUMDesa Kamiri'}</h3>
                        <p className="mt-1 text-sm text-[#DCFCE7]">{bumdes?.description}</p>
                        <span className="mt-3 inline-flex items-center gap-1 text-xs font-bold text-[#D4A853]">
                            Lihat Unit Usaha BUMDesa <ArrowRight className="h-3.5 w-3.5" />
                        </span>
                    </Link>
                </div>
            </section>
        </MainLayout>
    );
}
