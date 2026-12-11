import { Sprout, Users } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function PotentialAgriculture({
    groups,
    commodities,
    communityGroups,
}: {
    groups: any[];
    commodities: any[];
    communityGroups: any[];
}) {
    return (
        <MainLayout title="Pertanian, Perkebunan & Pemberdayaan Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Potensi Agro &amp; Pemberdayaan</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Pertanian, Perkebunan &amp; Kelompok Tani</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-10">
                <div>
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Komoditas Pertanian &amp; Perkebunan</h2>
                    <div className="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {commodities.map((c) => (
                            <div key={c.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="flex justify-between">
                                    <span className="inline-flex items-center gap-1 text-xs font-bold text-[#2E7D32]">
                                        <Sprout className="h-3.5 w-3.5" /> {c.sector}
                                    </span>
                                    <DemoBadge isDemo={c.is_demo} />
                                </div>
                                <h3 className="mt-1.5 text-lg font-bold text-[#14532D]">{c.name}</h3>
                                <p className="mt-1 text-xs text-[#4B5E50]">{c.description}</p>
                                <div className="mt-3 space-y-1 text-[11px] text-[#4B5E50]">
                                    <div>Musim Tanam: {c.planting_season ?? '-'}</div>
                                    <div>Panen: {c.harvest_period ?? '-'}</div>
                                    <div className="font-semibold text-[#14532D]">{c.production_volume_note}</div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                <div className="grid gap-6 md:grid-cols-2">
                    <div className="rounded-2xl border border-[#14532D]/15 bg-[#F5F0E2] p-6 space-y-3">
                        <h2 className="font-display text-xl font-bold text-[#14532D]">Kelompok Tani Desa</h2>
                        {groups.map((g) => (
                            <div key={g.id} className="rounded-xl bg-white p-4 text-xs">
                                <div className="font-bold text-[#14532D]">{g.name}</div>
                                <div className="text-[#4B5E50]">Komoditas: {g.focus_commodity}</div>
                                <div className="text-[#2E7D32]">Program: {g.empowerment_program}</div>
                            </div>
                        ))}
                    </div>

                    <div className="rounded-2xl border border-[#14532D]/15 bg-[#DCFCE7]/50 p-6 space-y-3">
                        <h2 className="flex items-center gap-2 font-display text-xl font-bold text-[#14532D]">
                            <Users className="h-5 w-5 text-[#2E7D32]" /> Pemberdayaan Pemuda &amp; Perempuan
                        </h2>
                        {communityGroups.map((cg) => (
                            <div key={cg.id} className="rounded-xl bg-white p-4 text-xs">
                                <div className="font-bold text-[#2E7D32]">{cg.category}</div>
                                <div className="text-sm font-bold text-[#14532D]">{cg.name}</div>
                                <div className="mt-1 text-[#4B5E50]">{cg.activities}</div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
