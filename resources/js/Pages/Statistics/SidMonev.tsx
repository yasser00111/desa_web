import { Database } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function SidMonev({ records, groups }: { records: any[]; groups: any[] }) {
    return (
        <MainLayout title="Data SID & Monev Dana Desa">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Sistem Informasi Desa</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Data SID &amp; Monitoring Evaluasi Dana Desa</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-10">
                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {records.map((r) => (
                        <div key={r.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5 shadow-xs">
                            <div className="flex items-center justify-between">
                                <span className="inline-flex items-center gap-1.5 text-xs font-bold text-[#2E7D32]">
                                    <Database className="h-3.5 w-3.5" /> {r.category?.name}
                                </span>
                                <DemoBadge isDemo={r.is_demo} />
                            </div>
                            <h2 className="mt-2 font-bold text-[#14532D]">{r.title}</h2>
                            <div className="mt-3 text-2xl font-extrabold text-[#14532D]">
                                {r.metric_value} {r.unit}
                            </div>
                            <div className="mt-2 text-xs text-[#4B5E50]">Tahun {r.year} &bull; {r.source}</div>
                        </div>
                    ))}
                </div>

                <div>
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Rekap Wilayah Dusun &amp; Kelompok SID</h2>
                    <div className="mt-4 overflow-x-auto rounded-2xl border border-[#14532D]/15 bg-white">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-[#14532D] text-white">
                                <tr>
                                    <th className="px-4 py-3">Kode</th>
                                    <th className="px-4 py-3">Nama Wilayah</th>
                                    <th className="px-4 py-3">Tipe</th>
                                    <th className="px-4 py-3 text-right">Jumlah KK</th>
                                    <th className="px-4 py-3 text-right">Jumlah Jiwa</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-100">
                                {groups.map((g) => (
                                    <tr key={g.id} className="hover:bg-[#F5F0E2]/50">
                                        <td className="px-4 py-3 font-mono text-xs">{g.code}</td>
                                        <td className="px-4 py-3 font-semibold text-[#14532D]">{g.name}</td>
                                        <td className="px-4 py-3">{g.group_type}</td>
                                        <td className="px-4 py-3 text-right">{g.household_count ?? '-'}</td>
                                        <td className="px-4 py-3 text-right">{g.population_count ?? '-'}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
