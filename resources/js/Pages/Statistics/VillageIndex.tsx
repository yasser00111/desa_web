import { Award } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function VillageIndexPage({ indexes }: { indexes: any[] }) {
    return (
        <MainLayout title="Indeks Desa Membangun (IDM) Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Indikator Kemajuan Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Indeks Desa Membangun (IDM)</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-8">
                {indexes.map((idx) => (
                    <div key={idx.id} className="rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs sm:p-8">
                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div className="flex items-center gap-2">
                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-bold text-[#14532D]">
                                        <Award className="h-4 w-4" /> {idx.index_type} Tahun {idx.year}
                                    </span>
                                    <DemoBadge isDemo={idx.is_demo} />
                                </div>
                                <h2 className="mt-2 font-display text-2xl font-bold text-[#14532D]">
                                    Status: {idx.status_label} (Skor {idx.score})
                                </h2>
                            </div>
                        </div>
                        <p className="mt-2 text-sm text-[#4B5E50]">{idx.notes}</p>

                        <div className="mt-6 grid gap-4 sm:grid-cols-3">
                            <div className="rounded-2xl bg-[#F5F0E2] p-4">
                                <div className="text-xs text-[#4B5E50]">IKS (Ketahanan Sosial)</div>
                                <div className="mt-1 text-2xl font-extrabold text-[#14532D]">{idx.iks_score ?? '-'}</div>
                            </div>
                            <div className="rounded-2xl bg-[#F5F0E2] p-4">
                                <div className="text-xs text-[#4B5E50]">IKE (Ketahanan Ekonomi)</div>
                                <div className="mt-1 text-2xl font-extrabold text-[#2E7D32]">{idx.ike_score ?? '-'}</div>
                            </div>
                            <div className="rounded-2xl bg-[#F5F0E2] p-4">
                                <div className="text-xs text-[#4B5E50]">IKL (Ketahanan Lingkungan)</div>
                                <div className="mt-1 text-2xl font-extrabold text-[#D4A853]">{idx.ikl_score ?? '-'}</div>
                            </div>
                        </div>

                        <div className="mt-6 space-y-2.5">
                            {(idx.indicators ?? []).map((ind: any) => (
                                <div key={ind.id} className="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-gray-100 p-3.5 text-sm">
                                    <div>
                                        <span className="text-xs font-bold text-[#2E7D32]">{ind.dimension}</span>
                                        <div className="font-semibold text-[#14532D]">{ind.indicator_name}</div>
                                    </div>
                                    <span className="rounded-lg bg-[#DCFCE7] px-3 py-1 text-xs font-extrabold text-[#14532D]">
                                        {ind.score} / {ind.max_score}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>
                ))}
            </section>
        </MainLayout>
    );
}
