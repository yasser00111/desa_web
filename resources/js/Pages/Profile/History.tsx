import { BookOpen, Calendar, User } from 'lucide-react';
import { BugisDivider, DemoBadge, OfficialImage } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function ProfileHistory({ histories }: { histories: any[] }) {
    return (
        <MainLayout title="Sejarah & Asal-Usul Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-5xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Profil Desa Kamiri</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Sejarah &amp; Asal-Usul Desa</h1>
                    <p className="mt-2 text-sm text-[#DCFCE7]">
                        Dokumentasi sejarah perkembangan, asal-usul penamaan, dan kearifan lokal masyarakat Desa Kamiri.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-5xl px-4 py-12 sm:px-6 space-y-8">
                {histories.length === 0 ? (
                    <div className="rounded-2xl bg-[#F5F0E2] p-8 text-center text-sm text-[#4B5E50]">
                        Data sejarah desa sedang disiapkan oleh Pemerintah Desa Kamiri.
                    </div>
                ) : (
                    histories.map((item) => (
                        <article key={item.id} className="overflow-hidden rounded-3xl border border-[#14532D]/15 bg-white shadow-sm">
                            <div className="grid md:grid-cols-12">
                                <div className="md:col-span-5">
                                    <OfficialImage
                                        src={item.photo_path}
                                        alt={item.title}
                                        placeholderLabel="Dokumentasi Sejarah Desa"
                                        className="h-full min-h-[240px] w-full object-cover"
                                    />
                                </div>
                                <div className="p-6 md:col-span-7 md:p-8">
                                    <div className="flex flex-wrap items-center gap-2 text-xs">
                                        <span className="rounded-full bg-[#DCFCE7] px-3 py-1 font-bold uppercase text-[#14532D]">
                                            {item.category === 'asal_usul' ? 'Asal-Usul' : 'Sejarah Desa'}
                                        </span>
                                        {item.period_year && (
                                            <span className="rounded-full bg-[#F5F0E2] px-3 py-1 font-semibold text-[#26352A]">
                                                {item.period_year}
                                            </span>
                                        )}
                                        <DemoBadge isDemo={item.is_demo} />
                                    </div>
                                    <h2 className="mt-3 font-display text-2xl font-bold text-[#14532D]">{item.title}</h2>
                                    <BugisDivider />
                                    <div className="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#26352A]">{item.content}</div>
                                    <div className="mt-6 flex flex-wrap gap-4 border-t border-gray-100 pt-4 text-xs text-[#4B5E50]">
                                        <span className="inline-flex items-center gap-1">
                                            <BookOpen className="h-3.5 w-3.5 text-[#2E7D32]" /> Sumber: {item.source ?? '-'}
                                        </span>
                                        <span className="inline-flex items-center gap-1">
                                            <User className="h-3.5 w-3.5 text-[#2E7D32]" /> Penulis: {item.author ?? 'Tim Redaksi'}
                                        </span>
                                        {item.published_at && (
                                            <span className="inline-flex items-center gap-1">
                                                <Calendar className="h-3.5 w-3.5 text-[#2E7D32]" />{' '}
                                                {new Date(item.published_at).toLocaleDateString('id-ID')}
                                            </span>
                                        )}
                                    </div>
                                </div>
                            </div>
                        </article>
                    ))
                )}
            </section>
        </MainLayout>
    );
}
