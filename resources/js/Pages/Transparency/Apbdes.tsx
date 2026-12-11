import { router } from '@inertiajs/react';
import { Download, FileText } from 'lucide-react';
import {
    Area,
    AreaChart,
    Bar,
    BarChart,
    CartesianGrid,
    Cell,
    Legend,
    Pie,
    PieChart,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';
import { formatRupiah } from '@/types';

const PIE_COLORS = ['#14532D', '#2E7D32', '#D4A853', '#4B5E50', '#84A98C'];

export default function ApbdesPage({
    availableYears,
    selectedYear,
    summary,
    yearlyComparison,
}: {
    availableYears: number[];
    selectedYear: number;
    summary: any;
    yearlyComparison: any[];
}) {
    const totals = summary?.totals ?? {
        pendapatan: { budget: 0, realization: 0, percentage: 0 },
        belanja: { budget: 0, realization: 0, remaining: 0, percentage: 0 },
        pembiayaan: { budget: 0, realization: 0, percentage: 0 },
    };

    return (
        <MainLayout title={`Transparansi APBDes ${selectedYear}`}>
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 sm:px-6">
                    <div>
                        <div className="flex items-center gap-2">
                            <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">
                                Transparansi Keuangan &amp; Jaga Desa
                            </span>
                            <DemoBadge isDemo={summary?.budget?.is_demo} />
                        </div>
                        <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">
                            APBDes &amp; Realisasi Anggaran Tahun {selectedYear}
                        </h1>
                        <p className="mt-1 text-sm text-[#DCFCE7]">
                            Perhitungan persentase otomatis: (Total Realisasi / Total Anggaran) &times; 100%.
                        </p>
                    </div>
                    <select
                        value={selectedYear}
                        onChange={(e) => router.get('/transparansi/apbdes', { year: Number(e.target.value) })}
                        className="rounded-xl bg-white px-4 py-2 text-sm font-bold text-[#14532D]"
                    >
                        {availableYears.map((y) => (
                            <option key={y} value={y}>
                                Tahun Anggaran {y}
                            </option>
                        ))}
                    </select>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-12 sm:px-6 space-y-10">
                {!summary?.hasData ? (
                    <div className="rounded-2xl bg-[#F5F0E2] p-8 text-center text-sm text-[#4B5E50]">
                        Data APBDes tahun {selectedYear} sedang disiapkan oleh Pemerintah Desa Kamiri.
                    </div>
                ) : (
                    <>
                        {summary.budget?.summary && (
                            <div className="rounded-2xl border border-[#D4A853]/40 bg-[#F5F0E2] p-4 text-sm text-[#26352A]">
                                {summary.budget.summary}
                            </div>
                        )}

                        {/* Ringkasan Utama */}
                        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Pendapatan Desa</div>
                                <div className="mt-1 text-xl font-extrabold text-[#14532D]">{formatRupiah(totals.pendapatan.budget)}</div>
                                <div className="mt-1 text-xs text-[#2E7D32]">
                                    Realisasi: {formatRupiah(totals.pendapatan.realization)} ({totals.pendapatan.percentage}%)
                                </div>
                            </div>
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Total Anggaran Belanja</div>
                                <div className="mt-1 text-xl font-extrabold text-[#14532D]">{formatRupiah(totals.belanja.budget)}</div>
                                <div className="mt-1 text-xs text-[#4B5E50]">Tahun Anggaran {selectedYear}</div>
                            </div>
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Total Realisasi Belanja</div>
                                <div className="mt-1 text-xl font-extrabold text-[#2E7D32]">{formatRupiah(totals.belanja.realization)}</div>
                                <div className="mt-1 text-xs font-bold text-[#2E7D32]">Capaian: {totals.belanja.percentage}%</div>
                            </div>
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Sisa Anggaran Belanja</div>
                                <div className="mt-1 text-xl font-extrabold text-[#D4A853]">{formatRupiah(totals.belanja.remaining)}</div>
                                <div className="mt-1 text-xs text-[#4B5E50]">Pembiayaan: {formatRupiah(totals.pembiayaan.budget)}</div>
                            </div>
                        </div>

                        {/* 4 Grafik Recharts Wajib */}
                        <div className="grid gap-6 lg:grid-cols-2">
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 text-base font-bold text-[#14532D]">1. Grafik Batang Anggaran &amp; Realisasi</h2>
                                <div className="h-72">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <BarChart data={summary.sectors}>
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis dataKey="sector" tick={{ fontSize: 11 }} />
                                            <YAxis tickFormatter={(v) => `${Math.round(v / 1000000)}Jt`} tick={{ fontSize: 11 }} />
                                            <Tooltip formatter={(val: any) => formatRupiah(Number(val))} />
                                            <Legend />
                                            <Bar dataKey="budget" name="Anggaran" fill="#14532D" radius={[6, 6, 0, 0]} />
                                            <Bar dataKey="realization" name="Realisasi" fill="#D4A853" radius={[6, 6, 0, 0]} />
                                        </BarChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 text-base font-bold text-[#14532D]">2. Grafik Lingkaran Distribusi Anggaran</h2>
                                <div className="h-72">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <PieChart>
                                            <Pie data={summary.sectors} dataKey="budget" nameKey="sector" cx="50%" cy="50%" outerRadius={95} label>
                                                {summary.sectors.map((_: any, idx: number) => (
                                                    <Cell key={idx} fill={PIE_COLORS[idx % PIE_COLORS.length]} />
                                                ))}
                                            </Pie>
                                            <Tooltip formatter={(val: any) => formatRupiah(Number(val))} />
                                        </PieChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 text-base font-bold text-[#14532D]">3. Grafik Perkembangan Realisasi Bulanan</h2>
                                <div className="h-72">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <AreaChart data={summary.monthlyTrend}>
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis dataKey="label" tick={{ fontSize: 11 }} />
                                            <YAxis tickFormatter={(v) => `${Math.round(v / 1000000)}Jt`} tick={{ fontSize: 11 }} />
                                            <Tooltip formatter={(val: any) => formatRupiah(Number(val))} />
                                            <Area type="monotone" dataKey="amount" name="Realisasi" stroke="#2E7D32" fill="#DCFCE7" strokeWidth={2.5} />
                                        </AreaChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 text-base font-bold text-[#14532D]">4. Grafik Perbandingan Tahunan</h2>
                                <div className="h-72">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <BarChart data={yearlyComparison}>
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis dataKey="year" tick={{ fontSize: 12 }} />
                                            <YAxis tickFormatter={(v) => `${Math.round(v / 1000000)}Jt`} tick={{ fontSize: 11 }} />
                                            <Tooltip formatter={(val: any) => formatRupiah(Number(val))} />
                                            <Legend />
                                            <Bar dataKey="anggaran" name="Total Anggaran" fill="#14532D" radius={[6, 6, 0, 0]} />
                                            <Bar dataKey="realisasi" name="Total Realisasi" fill="#2E7D32" radius={[6, 6, 0, 0]} />
                                        </BarChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>
                        </div>

                        {/* Tabel Bidang Wajib */}
                        <div className="overflow-hidden rounded-2xl border border-[#14532D]/15 bg-white shadow-xs">
                            <div className="bg-[#F5F0E2] px-6 py-4">
                                <h2 className="text-base font-bold text-[#14532D]">Rincian Anggaran dan Realisasi per Bidang</h2>
                            </div>
                            <div className="overflow-x-auto">
                                <table className="w-full text-left text-sm">
                                    <thead className="bg-[#14532D] text-white">
                                        <tr>
                                            <th className="px-5 py-3">Bidang</th>
                                            <th className="px-5 py-3 text-right">Anggaran</th>
                                            <th className="px-5 py-3 text-right">Realisasi</th>
                                            <th className="px-5 py-3 text-right">Persentase</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-gray-100">
                                        {summary.sectors.map((row: any) => (
                                            <tr key={row.sector} className="hover:bg-[#F5F0E2]/40">
                                                <td className="px-5 py-3.5 font-semibold text-[#14532D]">{row.sector}</td>
                                                <td className="px-5 py-3.5 text-right font-mono">{formatRupiah(row.budget)}</td>
                                                <td className="px-5 py-3.5 text-right font-mono text-[#2E7D32]">{formatRupiah(row.realization)}</td>
                                                <td className="px-5 py-3.5 text-right font-bold text-[#14532D]">{row.percentage}%</td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {/* Sumber Dana & Dokumen */}
                        <div className="grid gap-6 lg:grid-cols-2">
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="text-base font-bold text-[#14532D]">Sumber Pendanaan (Dana Desa, ADD, PADes, Bantuan)</h2>
                                <div className="mt-4 space-y-3">
                                    {summary.fundingSources.map((fs: any) => (
                                        <div key={fs.name} className="flex items-center justify-between rounded-xl bg-[#F5F0E2]/70 px-4 py-3 text-sm">
                                            <span className="font-medium text-[#26352A]">{fs.name}</span>
                                            <span className="font-bold text-[#14532D]">{formatRupiah(fs.budget)}</span>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="text-base font-bold text-[#14532D]">Dokumen APBDes {selectedYear}</h2>
                                <div className="mt-4 space-y-3">
                                    {(summary.documents ?? []).map((doc: any) => (
                                        <div key={doc.id} className="flex items-center justify-between gap-3 rounded-xl border border-gray-100 p-4">
                                            <div className="flex items-start gap-3">
                                                <FileText className="h-5 w-5 text-[#2E7D32] shrink-0 mt-0.5" />
                                                <div>
                                                    <div className="text-sm font-bold text-[#14532D]">{doc.title}</div>
                                                    <div className="text-xs text-[#4B5E50]">No: {doc.document_number ?? '-'}</div>
                                                </div>
                                            </div>
                                            <a
                                                href={`/transparansi/apbdes/unduh/${doc.id}`}
                                                className="inline-flex items-center gap-1 rounded-lg bg-[#14532D] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#2E7D32]"
                                            >
                                                <Download className="h-3.5 w-3.5" /> Unduh
                                            </a>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </>
                )}
            </section>
        </MainLayout>
    );
}
