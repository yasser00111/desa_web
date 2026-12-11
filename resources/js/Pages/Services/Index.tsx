import { Link } from '@inertiajs/react';
import { CheckCircle2, Clock, ExternalLink, FileText, ShieldCheck } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

export default function ServicesIndex({ services, externalLinks }: { services: any[]; externalLinks: any[] }) {
    return (
        <MainLayout title="Layanan Publik & SOP Pelayanan Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 sm:px-6">
                    <div>
                        <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Pelayanan Mandiri Desa</span>
                        <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Daftar Layanan, Persyaratan &amp; SOP</h1>
                        <p className="mt-1 text-sm text-[#DCFCE7]">
                            Transparansi biaya resmi, estimasi waktu penyelesaian, persyaratan, dan prosedur standar layanan publik.
                        </p>
                    </div>
                    <div className="flex gap-3">
                        <Link href="/layanan/ajukan" className="rounded-xl bg-[#D4A853] px-5 py-2.5 text-xs font-bold text-[#14532D]">
                            Ajukan Surat Online
                        </Link>
                        <Link href="/layanan/lacak" className="rounded-xl border border-white/30 px-5 py-2.5 text-xs font-bold text-white">
                            Lacak Permohonan
                        </Link>
                    </div>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-12 sm:px-6 space-y-12">
                <div className="grid gap-6 lg:grid-cols-2">
                    {services.map((svc) => (
                        <div key={svc.id} className="rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs space-y-4">
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <span className="rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-bold text-[#14532D]">{svc.category}</span>
                                <span className="inline-flex items-center gap-1 text-xs font-semibold text-[#2E7D32]">
                                    <Clock className="h-3.5 w-3.5" /> {svc.estimated_duration}
                                </span>
                            </div>

                            <div>
                                <h2 className="flex items-center gap-2 text-xl font-bold text-[#14532D]">
                                    <FileText className="h-5 w-5 text-[#2E7D32]" /> {svc.name}
                                </h2>
                                <p className="mt-1 text-xs text-[#4B5E50]">{svc.summary}</p>
                            </div>

                            <div className="rounded-xl bg-[#F5F0E2] px-4 py-2.5 text-xs font-bold text-[#14532D]">
                                Biaya Resmi: {svc.official_fee}
                            </div>

                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <h3 className="text-xs font-bold uppercase tracking-wider text-[#2E7D32]">Persyaratan</h3>
                                    <ul className="mt-2 space-y-1.5 text-xs text-[#26352A]">
                                        {(svc.requirements ?? []).map((r: any) => (
                                            <li key={r.id} className="flex items-start gap-1.5">
                                                <CheckCircle2 className="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#2E7D32]" />
                                                <span>{r.requirement_name}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                                <div>
                                    <h3 className="text-xs font-bold uppercase tracking-wider text-[#2E7D32]">Alur SOP</h3>
                                    <ol className="mt-2 space-y-1.5 text-xs text-[#26352A]">
                                        {(svc.procedures ?? []).map((p: any) => (
                                            <li key={p.id}>
                                                <span className="font-bold text-[#14532D]">{p.step_number}.</span> {p.title}
                                            </li>
                                        ))}
                                    </ol>
                                </div>
                            </div>

                            <div className="pt-2">
                                <Link
                                    href={`/layanan/ajukan?jenis=${svc.slug}`}
                                    className="inline-flex items-center gap-2 rounded-xl bg-[#14532D] px-4 py-2 text-xs font-bold text-white hover:bg-[#2E7D32]"
                                >
                                    Ajukan Layanan Ini &rarr;
                                </Link>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Integrasi Layanan Instansi Publik */}
                <div className="rounded-3xl border border-[#14532D]/15 bg-[#F5F0E2] p-6 sm:p-8">
                    <div className="flex items-center gap-2">
                        <ShieldCheck className="h-5 w-5 text-[#14532D]" />
                        <h2 className="font-display text-2xl font-bold text-[#14532D]">Integrasi Layanan Instansi Publik Terkait</h2>
                    </div>
                    <p className="mt-1 text-sm text-[#4B5E50]">
                        Tautan resmi instansi daerah dan nasional yang dapat diperbarui oleh administrator desa.
                    </p>
                    <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {externalLinks.map((link) => (
                            <a
                                key={link.id}
                                href={link.url}
                                target="_blank"
                                rel="noreferrer noopener"
                                className="flex flex-col justify-between rounded-2xl bg-white p-4 shadow-xs transition hover:ring-2 hover:ring-[#14532D]"
                            >
                                <div>
                                    <div className="text-[11px] font-bold uppercase text-[#2E7D32]">{link.category}</div>
                                    <div className="mt-1 font-bold text-[#14532D]">{link.name}</div>
                                    <p className="mt-1 text-xs text-[#4B5E50]">{link.description}</p>
                                </div>
                                <div className="mt-3 inline-flex items-center gap-1 text-xs font-bold text-[#14532D]">
                                    Kunjungi Portal Resmi <ExternalLink className="h-3.5 w-3.5" />
                                </div>
                            </a>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
