import { Building2 } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';
import { formatRupiah } from '@/types';

export default function BumdesData({ bumdes }: { bumdes: any }) {
    return (
        <MainLayout title="Data BUMDesa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Ekonomi Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Data Badan Usaha Milik Desa (BUMDesa)</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                {!bumdes ? (
                    <div className="rounded-2xl bg-[#F5F0E2] p-8 text-center text-sm text-[#4B5E50]">
                        Data BUMDesa sedang disiapkan oleh Pemerintah Desa Kamiri.
                    </div>
                ) : (
                    <div className="space-y-8">
                        <div className="rounded-3xl border border-[#14532D]/15 bg-white p-8 shadow-xs">
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <h2 className="font-display text-2xl font-bold text-[#14532D]">{bumdes.name}</h2>
                                <DemoBadge isDemo={bumdes.is_demo} />
                            </div>
                            <p className="mt-2 text-sm text-[#4B5E50]">{bumdes.description}</p>
                            <div className="mt-6 grid gap-4 sm:grid-cols-3">
                                <div className="rounded-xl bg-[#F5F0E2] p-4">
                                    <div className="text-xs text-[#4B5E50]">Nomor Legalitas</div>
                                    <div className="font-bold text-[#14532D]">{bumdes.legal_number ?? 'Diisi Admin'}</div>
                                </div>
                                <div className="rounded-xl bg-[#F5F0E2] p-4">
                                    <div className="text-xs text-[#4B5E50]">Modal Penyertaan</div>
                                    <div className="font-bold text-[#14532D]">
                                        {bumdes.capital_amount ? formatRupiah(Number(bumdes.capital_amount)) : 'Diisi Admin'}
                                    </div>
                                </div>
                                <div className="rounded-xl bg-[#F5F0E2] p-4">
                                    <div className="text-xs text-[#4B5E50]">Kontribusi PADes</div>
                                    <div className="font-bold text-[#2E7D32]">
                                        {bumdes.pad_contribution ? formatRupiah(Number(bumdes.pad_contribution)) : 'Diisi Admin'}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 className="font-display text-xl font-bold text-[#14532D]">Unit Usaha BUMDesa</h3>
                            <div className="mt-4 grid gap-4 md:grid-cols-2">
                                {(bumdes.units ?? []).map((u: any) => (
                                    <div key={u.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                        <div className="flex items-center justify-between">
                                            <span className="inline-flex items-center gap-1.5 text-xs font-bold text-[#2E7D32]">
                                                <Building2 className="h-4 w-4" /> {u.sector}
                                            </span>
                                            <span className="rounded-full bg-[#DCFCE7] px-2.5 py-0.5 text-[11px] font-bold uppercase text-[#14532D]">
                                                {u.status}
                                            </span>
                                        </div>
                                        <h4 className="mt-2 text-base font-bold text-[#14532D]">{u.unit_name}</h4>
                                        <p className="mt-1 text-xs text-[#4B5E50]">{u.description}</p>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                )}
            </section>
        </MainLayout>
    );
}
