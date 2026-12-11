import { ExternalLink, Mail, MapPin, Phone } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

export default function ContactPage({ villageInfo, externalLinks }: { villageInfo: any; externalLinks: any[] }) {
    return (
        <MainLayout title="Kontak Pemerintah Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Hubungi Kami</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Kontak Resmi Pemerintah Desa Kamiri</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-10">
                <div className="grid gap-6 md:grid-cols-3">
                    <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                        <MapPin className="h-6 w-6 text-[#2E7D32]" />
                        <h2 className="mt-3 font-bold text-[#14532D]">Alamat Kantor Desa</h2>
                        <p className="mt-1 text-sm text-[#4B5E50]">{villageInfo?.office_address}</p>
                        <p className="mt-1 text-xs text-[#4B5E50]">
                            Kec. {villageInfo?.district}, Kab. {villageInfo?.regency}, Prov. {villageInfo?.province}{' '}
                            {villageInfo?.postal_code}
                        </p>
                    </div>
                    <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                        <Phone className="h-6 w-6 text-[#2E7D32]" />
                        <h2 className="mt-3 font-bold text-[#14532D]">Telepon Resmi</h2>
                        <p className="mt-1 text-sm text-[#4B5E50]">{villageInfo?.phone}</p>
                        <p className="mt-1 text-xs text-[#4B5E50]">Jam Pelayanan: Senin - Jumat, 08.00 - 16.00 WITA</p>
                    </div>
                    <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                        <Mail className="h-6 w-6 text-[#2E7D32]" />
                        <h2 className="mt-3 font-bold text-[#14532D]">Email Resmi</h2>
                        <p className="mt-1 text-sm text-[#4B5E50]">{villageInfo?.email}</p>
                        <p className="mt-1 text-xs text-[#4B5E50]">Korespondensi resmi pemerintahan &amp; PPID</p>
                    </div>
                </div>

                <div className="rounded-3xl bg-[#F5F0E2] p-6 sm:p-8">
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Tautan Layanan Instansi Terkait</h2>
                    <div className="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {externalLinks.map((l) => (
                            <a
                                key={l.id}
                                href={l.url}
                                target="_blank"
                                rel="noreferrer noopener"
                                className="rounded-2xl bg-white p-4 shadow-xs hover:ring-2 hover:ring-[#14532D]"
                            >
                                <div className="text-[11px] font-bold uppercase text-[#2E7D32]">{l.category}</div>
                                <div className="mt-1 flex items-center justify-between font-bold text-[#14532D]">
                                    <span>{l.name}</span>
                                    <ExternalLink className="h-4 w-4" />
                                </div>
                                <p className="mt-1 text-xs text-[#4B5E50]">{l.description}</p>
                            </a>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
