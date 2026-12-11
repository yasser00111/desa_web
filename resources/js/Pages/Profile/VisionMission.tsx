import { CheckCircle2, Sparkles } from 'lucide-react';
import { BugisDivider, DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function VisionMission({ vision, missions }: { vision: any; missions: any[] }) {
    return (
        <MainLayout title="Visi dan Misi Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-5xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Arah Pembangunan Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Visi dan Misi Pemerintah Desa Kamiri</h1>
                </div>
            </section>

            <section className="mx-auto max-w-5xl px-4 py-12 sm:px-6 space-y-10">
                <div className="relative overflow-hidden rounded-3xl border border-[#D4A853]/50 bg-[#F5F0E2] p-8 text-center shadow-sm sm:p-12">
                    <div className="bugis-pattern absolute inset-0 opacity-40" />
                    <div className="relative z-10">
                        <div className="inline-flex items-center gap-2 rounded-full bg-[#14532D] px-4 py-1 text-xs font-bold text-white">
                            <Sparkles className="h-3.5 w-3.5 text-[#D4A853]" />
                            VISI DESA KAMIRI {vision?.period ? `(${vision.period})` : ''}
                        </div>
                        <div className="mt-2 flex justify-center">
                            <DemoBadge isDemo={vision?.is_demo} />
                        </div>
                        <blockquote className="mt-5 font-display text-2xl font-bold leading-snug text-[#14532D] sm:text-3xl">
                            &ldquo;{vision?.vision_text ?? 'Data visi desa sedang disiapkan oleh Pemerintah Desa Kamiri.'}&rdquo;
                        </blockquote>
                        <BugisDivider />
                        {vision?.elaboration && <p className="mx-auto max-w-2xl text-sm text-[#4B5E50]">{vision.elaboration}</p>}
                    </div>
                </div>

                <div>
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Misi Pembangunan &amp; Pelayanan Desa</h2>
                    <div className="mt-6 grid gap-4 md:grid-cols-2">
                        {missions.map((m) => (
                            <div key={m.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-6 shadow-xs">
                                <div className="flex items-center justify-between">
                                    <span className="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#14532D] text-sm font-extrabold text-[#D4A853]">
                                        {m.sequence_number}
                                    </span>
                                    <DemoBadge isDemo={m.is_demo} />
                                </div>
                                <h3 className="mt-4 flex items-center gap-2 text-lg font-bold text-[#14532D]">
                                    <CheckCircle2 className="h-5 w-5 text-[#2E7D32] shrink-0" />
                                    {m.title}
                                </h3>
                                <p className="mt-2 text-sm leading-relaxed text-[#4B5E50]">{m.description}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
