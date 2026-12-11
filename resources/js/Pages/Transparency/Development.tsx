import { Hammer, MapPin } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';
import { formatRupiah } from '@/types';

export default function DevelopmentProjects({ projects }: { projects: any[] }) {
    return (
        <MainLayout title="Program & Progres Pembangunan Desa">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Transparansi Infrastruktur</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Program &amp; Progres Pembangunan Desa</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-6">
                {projects.map((p) => {
                    const beforePhoto = p.photos?.find((ph: any) => ph.stage === 'before');
                    const afterPhoto = p.photos?.find((ph: any) => ph.stage === 'after') ?? p.photos?.find((ph: any) => ph.stage === 'progress');

                    return (
                        <div key={p.id} className="rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs sm:p-8">
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <div className="flex items-center gap-2">
                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-bold uppercase text-[#14532D]">
                                        <Hammer className="h-3.5 w-3.5" /> {p.status} &bull; {p.execution_year}
                                    </span>
                                    <DemoBadge isDemo={p.is_demo} />
                                </div>
                                <span className="text-sm font-extrabold text-[#14532D]">{formatRupiah(Number(p.budget_amount))}</span>
                            </div>

                            <h2 className="mt-3 font-display text-2xl font-bold text-[#14532D]">{p.name}</h2>
                            <div className="mt-1 flex flex-wrap gap-4 text-xs text-[#4B5E50]">
                                <span className="inline-flex items-center gap-1">
                                    <MapPin className="h-3.5 w-3.5 text-[#2E7D32]" /> {p.location}
                                </span>
                                <span>Sumber Dana: {p.funding_source}</span>
                                <span>Pelaksana: {p.executor ?? '-'}</span>
                                <span>Target: {p.work_target ?? '-'}</span>
                            </div>
                            <p className="mt-3 text-sm text-[#4B5E50]">{p.description}</p>

                            <div className="mt-4">
                                <div className="flex justify-between text-xs font-bold text-[#14532D]">
                                    <span>Realisasi Fisik</span>
                                    <span>{p.progress_percentage}%</span>
                                </div>
                                <div className="mt-1.5 h-3 w-full overflow-hidden rounded-full bg-[#F5F0E2]">
                                    <div className="h-full rounded-full bg-[#2E7D32]" style={{ width: `${p.progress_percentage}%` }} />
                                </div>
                            </div>

                            <div className="mt-6 grid gap-4 sm:grid-cols-2">
                                <div>
                                    <div className="mb-1.5 text-xs font-bold uppercase text-[#4B5E50]">Dokumentasi Sebelum (Before)</div>
                                    <OfficialImage
                                        src={beforePhoto?.image_path}
                                        alt={`Sebelum - ${p.name}`}
                                        placeholderLabel="Foto Sebelum Pembangunan"
                                        className="h-44 w-full rounded-xl object-cover"
                                    />
                                </div>
                                <div>
                                    <div className="mb-1.5 text-xs font-bold uppercase text-[#2E7D32]">Dokumentasi Progres / Sesudah (After)</div>
                                    <OfficialImage
                                        src={afterPhoto?.image_path}
                                        alt={`Sesudah - ${p.name}`}
                                        placeholderLabel="Foto Sesudah Pembangunan"
                                        className="h-44 w-full rounded-xl object-cover"
                                    />
                                </div>
                            </div>
                        </div>
                    );
                })}
            </section>
        </MainLayout>
    );
}
