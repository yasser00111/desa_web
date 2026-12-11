import { MapPin } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import VillageMap from '@/Components/VillageMap';
import MainLayout from '@/Layouts/MainLayout';
import type { MapBoundaryItem, MapCategoryItem, MapLocationItem } from '@/types';

export default function DigitalMapPage({
    categories,
    locations,
    boundaries,
}: {
    categories: MapCategoryItem[];
    locations: MapLocationItem[];
    boundaries: MapBoundaryItem[];
}) {
    return (
        <MainLayout title="Peta Digital & Spasial Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-7xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Inovasi Spasial Smart Village</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Peta Digital &amp; Potensi Desa Kamiri</h1>
                    <p className="mt-1 text-sm text-[#DCFCE7]">
                        Berbasis Leaflet &amp; OpenStreetMap dengan filter kategori fasilitas desa, UMKM, pertanian, wisata, dan batas wilayah.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-10 sm:px-6 space-y-10">
                <VillageMap locations={locations} categories={categories} boundaries={boundaries} heightClass="h-[540px]" />

                <div>
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Daftar Titik Lokasi Terdaftar</h2>
                    <div className="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {locations.map((loc) => (
                            <div key={loc.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-4 shadow-xs">
                                <div className="flex items-center justify-between gap-2">
                                    <span
                                        className="inline-flex items-center gap-1 text-[11px] font-bold"
                                        style={{ color: loc.category?.color_hex ?? '#14532D' }}
                                    >
                                        <MapPin className="h-3.5 w-3.5" /> {loc.category?.name}
                                    </span>
                                    <DemoBadge isDemo={loc.is_demo} />
                                </div>
                                <h3 className="mt-1.5 text-sm font-bold text-[#14532D]">{loc.name}</h3>
                                <p className="mt-1 text-xs text-[#4B5E50] line-clamp-2">{loc.description}</p>
                                <div className="mt-2 font-mono text-[11px] text-[#4B5E50]">
                                    {loc.latitude}, {loc.longitude}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
