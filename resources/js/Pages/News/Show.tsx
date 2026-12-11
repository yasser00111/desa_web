import { Link } from '@inertiajs/react';
import { ArrowLeft, Calendar, Eye, User } from 'lucide-react';
import { DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function NewsShow({ article, relatedNews }: { article: any; relatedNews: any[] }) {
    return (
        <MainLayout title={article.seo_title ?? article.title} description={article.seo_description ?? article.excerpt}>
            <article className="mx-auto max-w-4xl px-4 py-10 sm:px-6 space-y-6">
                <div className="flex items-center gap-2 text-xs text-[#4B5E50]">
                    <Link href="/berita" className="inline-flex items-center gap-1 font-bold text-[#14532D] hover:underline">
                        <ArrowLeft className="h-3.5 w-3.5" /> Berita Desa
                    </Link>
                    <span>/</span>
                    <span>{article.category?.name}</span>
                </div>

                <div className="space-y-3">
                    <div className="flex items-center gap-2">
                        <span className="rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-bold text-[#14532D]">
                            {article.category?.name}
                        </span>
                        <DemoBadge isDemo={article.is_demo} />
                    </div>
                    <h1 className="font-display text-3xl font-bold leading-tight text-[#14532D] sm:text-4xl">{article.title}</h1>
                    <div className="flex flex-wrap gap-4 text-xs text-[#4B5E50]">
                        <span className="inline-flex items-center gap-1">
                            <User className="h-3.5 w-3.5 text-[#2E7D32]" /> {article.author_name}
                        </span>
                        {article.published_at && (
                            <span className="inline-flex items-center gap-1">
                                <Calendar className="h-3.5 w-3.5 text-[#2E7D32]" />{' '}
                                {new Date(article.published_at).toLocaleDateString('id-ID', {
                                    day: 'numeric',
                                    month: 'long',
                                    year: 'numeric',
                                })}
                            </span>
                        )}
                        <span className="inline-flex items-center gap-1">
                            <Eye className="h-3.5 w-3.5 text-[#2E7D32]" /> {article.view_count} dibaca
                        </span>
                    </div>
                </div>

                <OfficialImage
                    src={article.thumbnail_path}
                    alt={article.title}
                    placeholderLabel="Foto Liputan Resmi Desa Kamiri"
                    className="h-80 w-full rounded-3xl object-cover"
                />

                <div className="whitespace-pre-line text-base leading-relaxed text-[#26352A]">{article.content}</div>

                {relatedNews.length > 0 && (
                    <div className="border-t pt-8">
                        <h2 className="font-display text-xl font-bold text-[#14532D]">Berita Lainnya</h2>
                        <div className="mt-4 grid gap-4 sm:grid-cols-3">
                            {relatedNews.map((rn) => (
                                <Link key={rn.id} href={`/berita/${rn.slug}`} className="rounded-2xl border p-4 hover:border-[#14532D]">
                                    <div className="text-[11px] font-bold text-[#2E7D32]">{rn.category?.name}</div>
                                    <div className="mt-1 text-sm font-bold text-[#14532D] line-clamp-2">{rn.title}</div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}
            </article>
        </MainLayout>
    );
}
