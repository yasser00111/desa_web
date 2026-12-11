import { useEffect, useRef, useState } from 'react';
import L from 'leaflet';
import { Layers, MapPin } from 'lucide-react';
import type { MapBoundaryItem, MapCategoryItem, MapLocationItem } from '@/types';

interface Props {
    locations: MapLocationItem[];
    categories: MapCategoryItem[];
    boundaries?: MapBoundaryItem[];
    heightClass?: string;
}

export default function VillageMap({ locations, categories, boundaries = [], heightClass = 'h-[440px]' }: Props) {
    const mapContainerRef = useRef<HTMLDivElement | null>(null);
    const mapInstanceRef = useRef<L.Map | null>(null);
    const layerGroupRef = useRef<L.LayerGroup | null>(null);
    const tileLayerRef = useRef<L.TileLayer | null>(null);

    const [activeCategory, setActiveCategory] = useState<number | 'all'>('all');
    const [baseLayer, setBaseLayer] = useState<'osm' | 'topo'>('osm');

    useEffect(() => {
        if (!mapContainerRef.current || mapInstanceRef.current) return;

        const map = L.map(mapContainerRef.current, {
            center: [-4.355, 119.635],
            zoom: 15,
            scrollWheelZoom: true,
        });

        const tileUrl = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
        const tile = L.tileLayer(tileUrl, {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        const group = L.layerGroup().addTo(map);

        mapInstanceRef.current = map;
        layerGroupRef.current = group;
        tileLayerRef.current = tile;

        return () => {
            map.remove();
            mapInstanceRef.current = null;
        };
    }, []);

    useEffect(() => {
        const map = mapInstanceRef.current;
        if (!map || !tileLayerRef.current) return;

        map.removeLayer(tileLayerRef.current);
        const url =
            baseLayer === 'topo'
                ? 'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png'
                : 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
        const attr =
            baseLayer === 'topo'
                ? '&copy; OpenStreetMap, SRTM | OpenTopoMap'
                : '&copy; OpenStreetMap contributors';
        tileLayerRef.current = L.tileLayer(url, { attribution: attr, maxZoom: 19 }).addTo(map);
    }, [baseLayer]);

    useEffect(() => {
        const group = layerGroupRef.current;
        const map = mapInstanceRef.current;
        if (!group || !map) return;

        group.clearLayers();

        boundaries.forEach((b) => {
            if (Array.isArray(b.geojson_coordinates) && b.geojson_coordinates.length >= 3) {
                L.polygon(b.geojson_coordinates, {
                    color: b.stroke_color || '#14532D',
                    fillColor: b.fill_color || '#2E7D32',
                    fillOpacity: Number(b.fill_opacity) || 0.14,
                    weight: 2,
                    dashArray: b.is_demo ? '6 4' : undefined,
                })
                    .bindPopup(`<div style="font-family:Inter,sans-serif"><strong>${b.name}</strong><br/><span style="font-size:12px;color:#4B5E50">Tipe: ${b.boundary_type}</span></div>`)
                    .addTo(group);
            }
        });

        const filtered =
            activeCategory === 'all' ? locations : locations.filter((loc) => loc.map_category_id === activeCategory);

        filtered.forEach((loc) => {
            const color = loc.category?.color_hex || '#14532D';
            const marker = L.circleMarker([Number(loc.latitude), Number(loc.longitude)], {
                radius: 9,
                fillColor: color,
                color: '#FFFFFF',
                weight: 2.5,
                opacity: 1,
                fillOpacity: 0.92,
            });

            const linkHtml = loc.related_url
                ? `<a href="${loc.related_url}" style="display:inline-block;margin-top:6px;color:#14532D;font-weight:600;font-size:12px;text-decoration:underline">Lihat Halaman Terkait &rarr;</a>`
                : '';

            const imgHtml = loc.photo_path
                ? `<img src="/storage/${loc.photo_path}" alt="${loc.name}" style="width:100%;height:96px;object-fit:cover;border-radius:6px;margin-bottom:6px" />`
                : '';

            marker.bindPopup(`
                <div style="min-width:210px;max-width:260px;font-family:Inter,sans-serif;color:#26352A">
                    ${imgHtml}
                    <div style="font-size:11px;font-weight:600;color:${color};margin-bottom:2px">${loc.category?.name ?? 'Lokasi Desa'}</div>
                    <div style="font-weight:700;font-size:14px;margin-bottom:4px">${loc.name}</div>
                    <div style="font-size:12px;line-height:1.45;color:#4B5E50">${loc.description ?? ''}</div>
                    <div style="font-size:11px;color:#6B7280;margin-top:6px">Koordinat: ${loc.latitude}, ${loc.longitude}</div>
                    ${linkHtml}
                </div>
            `);
            marker.addTo(group);
        });
    }, [locations, boundaries, activeCategory]);

    return (
        <div className="space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <div className="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        onClick={() => setActiveCategory('all')}
                        className={`inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition ${
                            activeCategory === 'all'
                                ? 'bg-[#14532D] text-white shadow-sm'
                                : 'bg-[#F5F0E2] text-[#26352A] hover:bg-[#DCFCE7]'
                        }`}
                    >
                        <MapPin className="h-3.5 w-3.5" />
                        Semua Lokasi ({locations.length})
                    </button>
                    {categories.map((cat) => (
                        <button
                            key={cat.id}
                            type="button"
                            onClick={() => setActiveCategory(cat.id)}
                            className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition ${
                                activeCategory === cat.id
                                    ? 'bg-[#14532D] text-white shadow-sm'
                                    : 'bg-white text-[#26352A] ring-1 ring-[#14532D]/15 hover:bg-[#DCFCE7]'
                            }`}
                        >
                            <span className="h-2.5 w-2.5 rounded-full" style={{ backgroundColor: cat.color_hex }} />
                            {cat.name}
                        </button>
                    ))}
                </div>

                <div className="inline-flex items-center gap-1 rounded-lg bg-[#F5F0E2] p-1">
                    <Layers className="ml-1.5 h-3.5 w-3.5 text-[#14532D]" />
                    <button
                        type="button"
                        onClick={() => setBaseLayer('osm')}
                        className={`rounded-md px-2.5 py-1 text-xs font-medium ${
                            baseLayer === 'osm' ? 'bg-white text-[#14532D] shadow-xs' : 'text-[#4B5E50]'
                        }`}
                    >
                        Peta Jalan
                    </button>
                    <button
                        type="button"
                        onClick={() => setBaseLayer('topo')}
                        className={`rounded-md px-2.5 py-1 text-xs font-medium ${
                            baseLayer === 'topo' ? 'bg-white text-[#14532D] shadow-xs' : 'text-[#4B5E50]'
                        }`}
                    >
                        Topografi
                    </button>
                </div>
            </div>

            <div className="overflow-hidden rounded-2xl border border-[#14532D]/15 shadow-sm">
                <div ref={mapContainerRef} className={`${heightClass} w-full z-0`} />
            </div>
        </div>
    );
}
