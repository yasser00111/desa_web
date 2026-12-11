import { router } from '@inertiajs/react';
import { Download, Eye, FileText } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

const DOC_TYPES = [
    { key: '', label: 'Semua Dokumen' },
    { key: 'RPJM_DESA', label: 'RPJM Desa' },
    { key: 'RKP_DESA', label: 'RKP Desa' },
    { key: 'APBDES', label: 'APBDes' },
    { key: 'PERDES', label: 'Peraturan Desa' },
    { key: 'PERKADES', label: 'Peraturan Kepala Desa' },
    { key: 'LAPORAN_REALISASI', label: 'Laporan Realisasi' },
    { key: 'DOKUMEN_MUSYAWARAH', label: 'Dokumen Musyawarah' },
    { key: 'LAPORAN_KINERJA', label: 'Laporan Kinerja' },
];

export default function PlanningDocuments({ documents, activeType }: { documents: any[]; activeType?: string }) {
    return (
        <MainLayout title="Dokumen Perencanaan & Regulasi Desa">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Transparansi Dokumen Publik</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">
                        Dokumen Perencanaan, Regulasi &amp; Laporan Kinerja
                    </h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-6">
                <div className="flex flex-wrap gap-2">
                    {DOC_TYPES.map((t) => (
                        <button
                            key={t.key}
                            type="button"
                            onClick={() => router.get('/transparansi/perencanaan', t.key ? { type: t.key } : {})}
                            className={`rounded-full px-4 py-1.5 text-xs font-semibold transition ${
                                (activeType ?? '') === t.key
                                    ? 'bg-[#14532D] text-white'
                                    : 'bg-[#F5F0E2] text-[#26352A] hover:bg-[#DCFCE7]'
                            }`}
                        >
                            {t.label}
                        </button>
                    ))}
                </div>

                <div className="grid gap-4 md:grid-cols-2">
                    {documents.map((doc) => (
                        <div key={doc.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-6 shadow-xs flex flex-col justify-between">
                            <div>
                                <div className="flex items-center justify-between gap-2">
                                    <span className="rounded-md bg-[#DCFCE7] px-2.5 py-1 text-[11px] font-bold text-[#14532D]">
                                        {doc.document_type.replace('_', ' ')} &bull; {doc.year}
                                    </span>
                                    <DemoBadge isDemo={doc.is_demo} />
                                </div>
                                <h2 className="mt-3 flex items-start gap-2 text-lg font-bold text-[#14532D]">
                                    <FileText className="h-5 w-5 shrink-0 text-[#2E7D32] mt-0.5" />
                                    {doc.title}
                                </h2>
                                <div className="mt-1 text-xs text-[#4B5E50]">Nomor: {doc.document_number ?? '-'}</div>
                                <p className="mt-2 text-xs leading-relaxed text-[#4B5E50]">{doc.description}</p>
                            </div>
                            <div className="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                                <span className="text-xs text-[#4B5E50]">Diunduh {doc.download_count}x</span>
                                <div className="flex gap-2">
                                    {doc.file_path && (
                                        <a
                                            href={`/storage/${doc.file_path}`}
                                            target="_blank"
                                            rel="noreferrer"
                                            className="inline-flex items-center gap-1 rounded-lg border border-[#14532D]/20 px-3 py-1.5 text-xs font-bold text-[#14532D] hover:bg-[#DCFCE7]"
                                        >
                                            <Eye className="h-3.5 w-3.5" /> Lihat
                                        </a>
                                    )}
                                    <a
                                        href={`/transparansi/perencanaan/unduh/${doc.id}`}
                                        className="inline-flex items-center gap-1 rounded-lg bg-[#14532D] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#2E7D32]"
                                    >
                                        <Download className="h-3.5 w-3.5" /> Unduh PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </section>
        </MainLayout>
    );
}
