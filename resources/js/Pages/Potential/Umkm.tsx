import { Link } from '@inertiajs/react';
import { MapPin, MessageCircle, Store } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';
import { formatRupiah } from '@/types';

export default function UmkmDirectory({ umkms }: { umkms: any[] }) {
    return (
        <MainLayout title="Direktori UMKM Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Promosi Ekonomi Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Direktori UMKM &amp; Produk Lokal Kamiri</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-8">
                {umkms.map((u) => (
                    <div key={u.id} className="rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs sm:p-8 space-y-6">
                        <div className="flex flex-wrap items-start justify-between gap-4">
                            <div className="flex items-start gap-4">
                                <OfficialImage
                                    src={u.logo_path}
                                    alt={u.business_name}
                                    placeholderLabel="Logo UMKM"
                                    className="h-20 w-20 shrink-0 rounded-2xl object-cover"
                                />
                                <div>
                                    <div className="flex items-center gap-2">
                                        <span className="inline-flex items-center gap-1 rounded-full bg-[#DCFCE7] px-3 py-0.5 text-xs font-bold text-[#14532D]">
                                            <Store className="h-3.5 w-3.5" /> {u.category}
                                        </span>
                                        <DemoBadge isDemo={u.is_demo} />
                                    </div>
                                    <h2 className="mt-1.5 text-xl font-bold text-[#14532D]">{u.business_name}</h2>
                                    <div className="mt-0.5 text-xs text-[#4B5E50]">
                                        Pemilik: {u.owner_name} &bull; <MapPin className="inline h-3 w-3" /> {u.location}
                                    </div>
                                    <p className="mt-2 text-sm text-[#4B5E50]">{u.description}</p>
                                </div>
                            </div>

                            {u.contact_approved && u.whatsapp_number && (
                                <a
                                    href={`https://wa.me/${u.whatsapp_number.replace(/\D/g, '')}?text=${encodeURIComponent(`Halo ${u.business_name}, saya tertarik dengan produk UMKM Desa Kamiri.`)}`}
                                    target="_blank"
                                    rel="noreferrer noopener"
                                    className="inline-flex items-center gap-2 rounded-xl bg-[#2E7D32] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#14532D]"
                                >
                                    <MessageCircle className="h-4 w-4" /> Hubungi Penjual (WA)
                                </a>
                            )}
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            {(u.products ?? []).map((prod: any) => (
                                <Link
                                    key={prod.id}
                                    href={`/potensi/umkm/produk/${prod.slug}`}
                                    className="overflow-hidden rounded-2xl border border-gray-100 bg-[#F5F0E2]/50 transition hover:border-[#14532D]"
                                >
                                    <OfficialImage
                                        src={prod.image_path}
                                        alt={prod.name}
                                        placeholderLabel="Foto Produk UMKM"
                                        className="h-36 w-full object-cover"
                                    />
                                    <div className="p-4">
                                        <div className="flex items-center justify-between">
                                            <span className="text-[11px] font-bold text-[#2E7D32]">{prod.commodity_category}</span>
                                            <DemoBadge isDemo={prod.is_demo} />
                                        </div>
                                        <h3 className="mt-1 font-bold text-[#14532D]">{prod.name}</h3>
                                        <div className="mt-2 text-sm font-extrabold text-[#14532D]">
                                            {prod.price ? `${formatRupiah(Number(prod.price))} / ${prod.price_unit ?? 'unit'}` : 'Hubungi Penjual'}
                                        </div>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                ))}
            </section>
        </MainLayout>
    );
}
