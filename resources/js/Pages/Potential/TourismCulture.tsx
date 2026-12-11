import { Compass, MapPin, Sparkles } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function TourismCulture({
    tourismList,
    culturalActivities,
}: {
    tourismList: any[];
    culturalActivities: any[];
}) {
    return (
        <MainLayout title="Wisata, Budaya & Tradisi Bugis Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Kearifan Lokal &amp; Pariwisata</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Wisata Desa, Budaya &amp; Tradisi Bugis</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-12">
                <div>
                    <h2 className="flex items-center gap-2 font-display text-2xl font-bold text-[#14532D]">
                        <Compass className="h-6 w-6 text-[#2E7D32]" /> Destinasi Wisata Desa Kamiri
                    </h2>
                    <div className="mt-6 grid gap-6 md:grid-cols-2">
                        {tourismList.map((t) => (
                            <div key={t.id} className="overflow-hidden rounded-3xl border border-[#14532D]/15 bg-white shadow-xs">
                                <OfficialImage
                                    src={t.image_path}
                                    alt={t.name}
                                    placeholderLabel="Foto Destinasi Wisata Kamiri"
                                    className="h-52 w-full object-cover"
                                />
                                <div className="p-6">
                                    <div className="flex items-center justify-between">
                                        <span className="rounded-full bg-[#DCFCE7] px-3 py-0.5 text-xs font-bold text-[#14532D]">
                                            {t.category}
                                        </span>
                                        <DemoBadge isDemo={t.is_demo} />
                                    </div>
                                    <h3 className="mt-2 text-xl font-bold text-[#14532D]">{t.name}</h3>
                                    <div className="mt-1 text-xs text-[#4B5E50]">
                                        <MapPin className="inline h-3.5 w-3.5" /> {t.location} &bull; {t.opening_hours}
                                    </div>
                                    <p className="mt-2 text-sm text-[#4B5E50]">{t.description}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                <div>
                    <h2 className="flex items-center gap-2 font-display text-2xl font-bold text-[#14532D]">
                        <Sparkles className="h-6 w-6 text-[#D4A853]" /> Budaya Lokal, Tradisi Adat &amp; Kuliner
                    </h2>
                    <div className="mt-6 grid gap-6 md:grid-cols-2">
                        {culturalActivities.map((c) => (
                            <div key={c.id} className="rounded-3xl border border-[#D4A853]/40 bg-[#F5F0E2] p-6">
                                <div className="flex items-center justify-between">
                                    <span className="rounded-full bg-[#14532D] px-3 py-0.5 text-xs font-bold text-[#D4A853]">
                                        {c.category}
                                    </span>
                                    <DemoBadge isDemo={c.is_demo} />
                                </div>
                                <h3 className="mt-3 font-display text-xl font-bold text-[#14532D]">{c.name}</h3>
                                <div className="mt-1 text-xs text-[#2E7D32]">{c.schedule_info} &bull; {c.location}</div>
                                <p className="mt-2 text-sm leading-relaxed text-[#26352A]">{c.description}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
