import { ShieldCheck } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function Governance({ officials }: { officials: any[] }) {
    const topOfficial = officials.find((o) => !o.parent_id) ?? officials[0];
    const staff = officials.filter((o) => o.id !== topOfficial?.id);

    return (
        <MainLayout title="Struktur Organisasi & Aparatur Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Pemerintahan Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Struktur Organisasi &amp; Aparatur Desa</h1>
                    <p className="mt-2 inline-flex items-center gap-1.5 text-xs text-[#DCFCE7]">
                        <ShieldCheck className="h-4 w-4 text-[#D4A853]" />
                        Sesuai kebijakan perlindungan data pribadi, NIP/NIK aparatur tidak ditampilkan secara publik.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-12">
                {topOfficial && (
                    <div className="mx-auto max-w-md text-center">
                        <div className="rounded-3xl border-2 border-[#D4A853] bg-[#F5F0E2] p-6 shadow-md">
                            <OfficialImage
                                src={topOfficial.photo_path}
                                alt={topOfficial.name}
                                placeholderLabel="Foto Pimpinan Desa"
                                className="mx-auto h-40 w-40 rounded-2xl object-cover"
                            />
                            <div className="mt-4 flex items-center justify-center gap-2">
                                <span className="rounded-full bg-[#14532D] px-3 py-1 text-xs font-bold text-white">
                                    {topOfficial.position}
                                </span>
                                <DemoBadge isDemo={topOfficial.is_demo} />
                            </div>
                            <h2 className="mt-2 text-lg font-extrabold text-[#14532D]">{topOfficial.name}</h2>
                            <p className="mt-1 text-xs text-[#4B5E50]">{topOfficial.duties_description}</p>
                        </div>
                        <div className="mx-auto h-8 w-0.5 bg-[#D4A853]" />
                    </div>
                )}

                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {staff.map((off) => (
                        <div key={off.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5 shadow-xs">
                            <div className="flex items-start gap-4">
                                <OfficialImage
                                    src={off.photo_path}
                                    alt={off.name}
                                    placeholderLabel="Foto Aparatur"
                                    className="h-24 w-24 shrink-0 rounded-xl object-cover"
                                />
                                <div>
                                    <div className="flex flex-wrap items-center gap-1.5">
                                        <span className="rounded-md bg-[#DCFCE7] px-2 py-0.5 text-[11px] font-bold text-[#14532D]">
                                            {off.position}
                                        </span>
                                        <DemoBadge isDemo={off.is_demo} />
                                    </div>
                                    <h3 className="mt-1.5 text-sm font-bold text-[#14532D]">{off.name}</h3>
                                    <div className="text-[11px] text-[#2E7D32]">{off.department}</div>
                                </div>
                            </div>
                            <p className="mt-3 border-t border-gray-100 pt-3 text-xs leading-relaxed text-[#4B5E50]">
                                {off.duties_description}
                            </p>
                        </div>
                    ))}
                </div>
            </section>
        </MainLayout>
    );
}
