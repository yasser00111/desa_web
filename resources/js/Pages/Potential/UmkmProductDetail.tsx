import { Link } from '@inertiajs/react';
import { ArrowLeft, MapPin, MessageCircle } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';
import { formatRupiah } from '@/types';

export default function UmkmProductDetail({ product, relatedProducts }: { product: any; relatedProducts: any[] }) {
    const waNumber = product.umkm?.whatsapp_number?.replace(/\D/g, '') ?? '';

    return (
        <MainLayout title={product.name}>
            <section className="mx-auto max-w-6xl px-4 py-10 sm:px-6 space-y-10">
                <Link href="/potensi/umkm" className="inline-flex items-center gap-1.5 text-sm font-bold text-[#14532D] hover:underline">
                    <ArrowLeft className="h-4 w-4" /> Kembali ke Direktori UMKM
                </Link>

                <div className="grid gap-8 rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs lg:grid-cols-12 sm:p-8">
                    <div className="lg:col-span-5">
                        <OfficialImage
                            src={product.image_path}
                            alt={product.name}
                            placeholderLabel="Foto Produk Resmi UMKM"
                            className="h-80 w-full rounded-2xl object-cover"
                        />
                    </div>
                    <div className="lg:col-span-7 space-y-4">
                        <div className="flex items-center gap-2">
                            <span className="rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-bold text-[#14532D]">
                                {product.commodity_category ?? 'Produk Lokal Kamiri'}
                            </span>
                            <DemoBadge isDemo={product.is_demo} />
                        </div>
                        <h1 className="font-display text-3xl font-bold text-[#14532D]">{product.name}</h1>
                        <div className="text-2xl font-extrabold text-[#2E7D32]">
                            {product.price ? `${formatRupiah(Number(product.price))} / ${product.price_unit ?? 'unit'}` : 'Harga Konfirmasi Penjual'}
                        </div>
                        <p className="text-sm leading-relaxed text-[#4B5E50]">{product.description}</p>

                        <div className="rounded-2xl bg-[#F5F0E2] p-4 text-xs space-y-1">
                            <div className="font-bold text-[#14532D]">Diproduksi oleh: {product.umkm?.business_name}</div>
                            <div className="text-[#4B5E50]">
                                <MapPin className="inline h-3.5 w-3.5" /> {product.umkm?.location}
                            </div>
                        </div>

                        {product.umkm?.contact_approved && waNumber && (
                            <a
                                href={`https://wa.me/${waNumber}?text=${encodeURIComponent(`Halo, saya ingin memesan produk "${product.name}" dari UMKM Desa Kamiri.`)}`}
                                target="_blank"
                                rel="noreferrer noopener"
                                className="inline-flex items-center gap-2 rounded-xl bg-[#2E7D32] px-6 py-3 text-sm font-bold text-white hover:bg-[#14532D]"
                            >
                                <MessageCircle className="h-5 w-5" /> Hubungi Penjual via WhatsApp
                            </a>
                        )}
                    </div>
                </div>

                {relatedProducts.length > 0 && (
                    <div>
                        <h2 className="font-display text-xl font-bold text-[#14532D]">Produk UMKM Lainnya</h2>
                        <div className="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            {relatedProducts.map((rp) => (
                                <Link key={rp.id} href={`/potensi/umkm/produk/${rp.slug}`} className="rounded-2xl border p-4 hover:border-[#14532D]">
                                    <div className="font-bold text-[#14532D]">{rp.name}</div>
                                    <div className="text-xs text-[#2E7D32]">{rp.umkm?.business_name}</div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}
            </section>
        </MainLayout>
    );
}
