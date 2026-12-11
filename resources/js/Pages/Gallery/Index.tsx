import { router } from '@inertiajs/react';
import { Camera, Video } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function GalleryPage({ items, activeType }: { items: any[]; activeType?: string | null }) {
    return (
        <MainLayout title="Galeri Foto & Video Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Dokumentasi Multimedia</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Galeri Foto &amp; Video Desa Kamiri</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-8">
                <div className="flex gap-2">
                    {[
                        { key: null, label: 'Semua Media' },
                        { key: 'foto', label: 'Galeri Foto' },
                        { key: 'video', label: 'Galeri Video' },
                    ].map((t) => (
                        <button
                            key={t.label}
                            type="button"
                            onClick={() => router.get('/galeri', t.key ? { tipe: t.key } : {})}
                            className={`rounded-full px-4 py-1.5 text-xs font-bold ${
                                (activeType ?? null) === t.key ? 'bg-[#14532D] text-white' : 'bg-[#F5F0E2] text-[#26352A]'
                            }`}
                        >
                            {t.label}
                        </button>
                    ))}
                </div>

                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {items.map((item) => (
                        <div key={item.id} className="overflow-hidden rounded-2xl border border-[#14532D]/15 bg-white shadow-xs">
                            <OfficialImage
                                src={item.file_path}
                                alt={item.title}
                                placeholderLabel={item.media_type === 'video' ? 'Slot Video Resmi Desa Kamiri' : 'Slot Foto Resmi Desa Kamiri'}
                                className="h-52 w-full object-cover"
                            />
                            <div className="p-5">
                                <div className="flex items-center justify-between">
                                    <span className="inline-flex items-center gap-1 text-xs font-bold uppercase text-[#2E7D32]">
                                        {item.media_type === 'video' ? <Video className="h-3.5 w-3.5" /> : <Camera className="h-3.5 w-3.5" />}
                                        {item.media_type}
                                    </span>
                                    <DemoBadge isDemo={item.is_demo} />
                                </div>
                                <h2 className="mt-1.5 font-bold text-[#14532D]">{item.title}</h2>
                                <p className="mt-1 text-xs text-[#4B5E50]">{item.caption}</p>
                                {item.video_url && (
                                    <a
                                        href={item.video_url}
                                        target="_blank"
                                        rel="noreferrer noopener"
                                        className="mt-3 inline-block text-xs font-bold text-[#14532D] underline"
                                    >
                                        Putar Video &rarr;
                                    </a>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            </section>
        </MainLayout>
    );
}
