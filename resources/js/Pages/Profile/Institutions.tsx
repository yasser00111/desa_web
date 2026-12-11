import { Users } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function Institutions({ institutions }: { institutions: any[] }) {
    return (
        <MainLayout title="BPD & Lembaga Kemasyarakatan Desa">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Kelembagaan Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">BPD &amp; Lembaga Desa Kamiri</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div className="grid gap-6 md:grid-cols-2">
                    {institutions.map((inst) => (
                        <div key={inst.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-6 shadow-xs">
                            <div className="flex items-center justify-between gap-2">
                                <span className="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-bold text-[#14532D]">
                                    <Users className="h-3.5 w-3.5" /> {inst.type}
                                </span>
                                <DemoBadge isDemo={inst.is_demo} />
                            </div>
                            <h2 className="mt-3 text-xl font-bold text-[#14532D]">{inst.name}</h2>
                            <div className="mt-1 text-xs font-semibold text-[#2E7D32]">
                                Ketua: {inst.leader_name ?? 'Diisi Admin'}
                            </div>
                            <p className="mt-3 text-sm leading-relaxed text-[#4B5E50]">{inst.description}</p>
                        </div>
                    ))}
                </div>
            </section>
        </MainLayout>
    );
}
