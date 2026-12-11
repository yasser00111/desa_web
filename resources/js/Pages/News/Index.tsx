import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Eye, Newspaper, Search } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function NewsIndex({
    newsList,
    categories,
    activeCategory,
    searchQuery,
}: {
    newsList: { data: any[]; links: any[] };
    categories: any[];
    activeCategory?: string | null;
    searchQuery?: string;
}) {
    const [cari, setCari] = useState(searchQuery ?? '');

    const applyFilter = (kat?: string | null) => {
        router.get('/berita', {
            ...(kat ? { kategori: kat } : {}),
            ...(cari.trim() ? { cari: cari.trim() } : {}),
        });
    };

    return (
        <MainLayout title="Berita Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-7xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Kabar &amp; Publikasi Resmi</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Berita Desa Kamiri</h1>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-10 sm:px-6 space-y-8">
                <div className="flex flex-wrap items-center justify-between gap-4">
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => applyFilter(null)}
                            className={`rounded-full px-4 py-1.5 text-xs font-semibold ${
                                !activeCategory ? 'bg-[#14532D] text-white' : 'bg-[#F5F0E2] text-[#26352A]'
                            }`}
                        >
                            Semua Kategori
                        </button>
                        {categories.map((c) => (
                            <button
                                key={c.id}
                                type="button"
                                onClick={() => applyFilter(c.slug)}
                                className={`rounded-full px-4 py-1.5 text-xs font-semibold ${
                                    activeCategory === c.slug ? 'bg-[#14532D] text-white' : 'bg-[#F5F0E2] text-[#26352A]'
                                }`}
                            >
                                {c.name}
                            </button>
                        ))}
                    </div>

                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            applyFilter(activeCategory);
                        }}
                        className="flex gap-2"
                    >
                        <input
                            type="search"
                            value={cari}
                            onChange={(e) => setCari(e.target.value)}
                            placeholder="Cari berita..."
                            className="rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-[#14532D] focus:outline-none"
                        />
                        <button type="submit" className="rounded-xl bg-[#14532D] px-3.5 py-2 text-xs font-bold text-white">
                            <Search className="h-4 w-4" />
                        </button>
                    </form>
                </div>

                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    {newsList.data.map((item) => (
                        <Link
                            key={item.id}
                            href={`/berita/${item.slug}`}
                            className="group overflow-hidden rounded-2xl border border-[#14532D]/15 bg-white shadow-xs transition hover:shadow-md"
                        >
                            <OfficialImage
                                src={item.thumbnail_path}
                                alt={item.title}
                                placeholderLabel="Dokumentasi Berita Resmi"
                                className="h-44 w-full object-cover"
                            />
                            <div className="p-5">
                                <div className="flex items-center justify-between text-xs">
                                    <span className="inline-flex items-center gap-1 font-bold text-[#2E7D32]">
                                        <Newspaper className="h-3.5 w-3.5" /> {item.category?.name}
                                    </span>
                                    <DemoBadge isDemo={item.is_demo} />
                                </div>
                                <h2 className="mt-2 font-bold text-[#14532D] group-hover:text-[#2E7D32] line-clamp-2">{item.title}</h2>
                                <p className="mt-1.5 text-xs text-[#4B5E50] line-clamp-2">{item.excerpt}</p>
                                <div className="mt-4 flex items-center justify-between text-[11px] text-[#4B5E50]">
                                    <span>{item.author_name}</span>
                                    <span className="inline-flex items-center gap-1">
                                        <Eye className="h-3 w-3" /> {item.view_count}
                                    </span>
                                </div>
                            </div>
                        </Link>
                    ))}
                </div>

                {/* Pagination */}
                {newsList.links?.length > 3 && (
                    <div className="flex flex-wrap justify-center gap-1.5 pt-4">
                        {newsList.links.map((l, idx) =>
                            l.url ? (
                                <Link
                                    key={idx}
                                    href={l.url}
                                    dangerouslySetInnerHTML={{ __html: l.label }}
                                    className={`rounded-lg px-3 py-1.5 text-xs font-semibold ${
                                        l.active ? 'bg-[#14532D] text-white' : 'bg-[#F5F0E2] text-[#14532D]'
                                    }`}
                                />
                            ) : null,
                        )}
                    </div>
                )}
            </section>
        </MainLayout>
    );
}
