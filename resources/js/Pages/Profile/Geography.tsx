import { Compass, MapPin, Users } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function Geography({
    villageData,
    boundaries,
    hamlets,
    population,
}: {
    villageData: any;
    boundaries: any[];
    hamlets: any[];
    population: any;
}) {
    return (
        <MainLayout title="Kondisi Geografis, Batas Wilayah & Demografi">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Profil Wilayah</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">
                        Kondisi Geografis, Batas Wilayah &amp; Demografi
                    </h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-10">
                <div className="grid gap-6 lg:grid-cols-12">
                    <div className="lg:col-span-7 rounded-2xl border border-[#14532D]/15 bg-white p-6 shadow-xs space-y-4">
                        <div className="flex items-center justify-between">
                            <h2 className="font-display text-2xl font-bold text-[#14532D]">Identitas &amp; Gambaran Geografis</h2>
                            <DemoBadge isDemo={villageData?.is_demo} />
                        </div>
                        <p className="text-sm leading-relaxed text-[#4B5E50]">{villageData?.profile?.geographic_condition}</p>
                        <div className="grid gap-3 sm:grid-cols-2 pt-2 text-sm">
                            <div className="rounded-xl bg-[#F5F0E2] p-3.5">
                                <div className="text-xs text-[#4B5E50]">Kecamatan / Kabupaten</div>
                                <div className="font-bold text-[#14532D]">
                                    Kec. {villageData?.district}, Kab. {villageData?.regency}
                                </div>
                            </div>
                            <div className="rounded-xl bg-[#F5F0E2] p-3.5">
                                <div className="text-xs text-[#4B5E50]">Luas Wilayah &amp; Ketinggian</div>
                                <div className="font-bold text-[#14532D]">
                                    {villageData?.area_hectares ? `${villageData.area_hectares} Ha` : 'Diisi Admin'} &bull;{' '}
                                    {villageData?.profile?.elevation_mdpl ?? '-'}
                                </div>
                            </div>
                            <div className="rounded-xl bg-[#F5F0E2] p-3.5">
                                <div className="text-xs text-[#4B5E50]">Koordinat Pusat Desa</div>
                                <div className="font-bold text-[#14532D]">
                                    {villageData?.latitude}, {villageData?.longitude}
                                </div>
                            </div>
                            <div className="rounded-xl bg-[#F5F0E2] p-3.5">
                                <div className="text-xs text-[#4B5E50]">Jumlah Wilayah Dusun</div>
                                <div className="font-bold text-[#14532D]">{villageData?.hamlet_count ?? hamlets.length} Dusun</div>
                            </div>
                        </div>
                    </div>

                    <div className="lg:col-span-5 rounded-2xl border border-[#14532D]/15 bg-[#F5F0E2] p-6">
                        <h2 className="flex items-center gap-2 font-display text-xl font-bold text-[#14532D]">
                            <Compass className="h-5 w-5 text-[#2E7D32]" /> Batas Wilayah Desa Kamiri
                        </h2>
                        <div className="mt-4 space-y-3">
                            {boundaries.map((b) => (
                                <div key={b.id} className="rounded-xl bg-white p-3.5 shadow-xs">
                                    <div className="flex items-center justify-between">
                                        <span className="text-xs font-extrabold uppercase text-[#2E7D32]">Sebelah {b.direction}</span>
                                        <DemoBadge isDemo={b.is_demo} />
                                    </div>
                                    <div className="mt-0.5 text-sm font-bold text-[#14532D]">{b.adjacent_area}</div>
                                    {b.notes && <div className="text-xs text-[#4B5E50]">{b.notes}</div>}
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Demografi & Dusun */}
                <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6 shadow-xs">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                        <h2 className="flex items-center gap-2 font-display text-2xl font-bold text-[#14532D]">
                            <Users className="h-5 w-5 text-[#2E7D32]" /> Pembagian Wilayah Dusun &amp; Demografi
                        </h2>
                        <DemoBadge isDemo={population?.is_demo} />
                    </div>
                    <p className="mt-2 text-sm text-[#4B5E50]">{villageData?.profile?.demographic_summary}</p>
                    <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {hamlets.map((h) => (
                            <div key={h.id} className="rounded-xl border border-[#14532D]/10 bg-[#DCFCE7]/40 p-4">
                                <div className="flex items-center justify-between">
                                    <span className="inline-flex items-center gap-1 text-xs font-bold text-[#2E7D32]">
                                        <MapPin className="h-3.5 w-3.5" /> {h.group_type}
                                    </span>
                                    <DemoBadge isDemo={h.is_demo} />
                                </div>
                                <div className="mt-1 font-bold text-[#14532D]">{h.name}</div>
                                <div className="mt-2 text-xs text-[#4B5E50]">
                                    KK: {h.household_count ?? '-'} &bull; Jiwa: {h.population_count ?? '-'}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
