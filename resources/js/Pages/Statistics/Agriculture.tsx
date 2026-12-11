import { Sprout } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function AgricultureData({ groups, commodities, stats }: { groups: any[]; commodities: any[]; stats: any[] }) {
    return (
        <MainLayout title="Data Pertanian & Peternakan Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Data Sektor Pangan</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Data Pertanian &amp; Peternakan</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-10">
                <div className="grid gap-4 sm:grid-cols-3">
                    {stats.map((s) => (
                        <div key={s.id} className="rounded-2xl border border-[#14532D]/15 bg-[#F5F0E2] p-5">
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-bold uppercase text-[#2E7D32]">{s.category}</span>
                                <DemoBadge isDemo={s.is_demo} />
                            </div>
                            <div className="mt-1 text-sm font-semibold text-[#14532D]">{s.label}</div>
                            <div className="mt-2 text-2xl font-extrabold text-[#14532D]">
                                {s.value} {s.unit}
                            </div>
                        </div>
                    ))}
                </div>

                <div>
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Daftar Komoditas Pertanian &amp; Perkebunan</h2>
                    <div className="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {commodities.map((c) => (
                            <div key={c.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5 shadow-xs">
                                <div className="flex items-center justify-between">
                                    <span className="inline-flex items-center gap-1 text-xs font-bold text-[#2E7D32]">
                                        <Sprout className="h-3.5 w-3.5" /> {c.sector}
                                    </span>
                                    <DemoBadge isDemo={c.is_demo} />
                                </div>
                                <h3 className="mt-1.5 text-lg font-bold text-[#14532D]">{c.name}</h3>
                                <p className="mt-1 text-xs text-[#4B5E50]">{c.description}</p>
                                <div className="mt-3 rounded-xl bg-[#F5F0E2] px-3 py-2 text-[11px] font-medium text-[#26352A]">
                                    Produksi: {c.production_volume_note ?? 'Diisi data aktual Admin'}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                <div>
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Kelompok Tani &amp; Peternak</h2>
                    <div className="mt-4 grid gap-4 md:grid-cols-2">
                        {groups.map((g) => (
                            <div key={g.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="flex justify-between">
                                    <span className="text-xs font-bold text-[#2E7D32]">{g.sector}</span>
                                    <DemoBadge isDemo={g.is_demo} />
                                </div>
                                <h3 className="mt-1 font-bold text-[#14532D]">{g.name}</h3>
                                <p className="mt-1 text-xs text-[#4B5E50]">Fokus: {g.focus_commodity}</p>
                                <p className="mt-1 text-xs text-[#4B5E50]">Program: {g.empowerment_program}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
