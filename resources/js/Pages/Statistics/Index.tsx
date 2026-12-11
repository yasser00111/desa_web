import { router } from '@inertiajs/react';
import { BarChart3, HeartPulse, Users } from 'lucide-react';
import {
    Bar,
    BarChart,
    CartesianGrid,
    Cell,
    Pie,
    PieChart,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

const COLORS = ['#14532D', '#2E7D32', '#D4A853', '#4B5E50', '#84A98C'];

export default function StatisticsIndex({
    availableYears,
    selectedYear,
    population,
    extraStats,
}: {
    availableYears: number[];
    selectedYear: number;
    population: any;
    extraStats: any[];
}) {
    const genderData = population
        ? [
              { name: 'Laki-laki', value: population.male_count },
              { name: 'Perempuan', value: population.female_count },
          ]
        : [];

    const handleYearChange = (yr: number) => {
        router.get('/data/statistik', { year: yr }, { preserveScroll: true });
    };

    return (
        <MainLayout title={`Data & Statistik Desa Kamiri ${selectedYear}`}>
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 sm:px-6">
                    <div>
                        <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Sistem Informasi Desa</span>
                        <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">
                            Statistik Penduduk &amp; Sosial Ekonomi ({selectedYear})
                        </h1>
                        <p className="mt-1 text-sm text-[#DCFCE7]">Seluruh grafik bersumber langsung dari database Desa Kamiri.</p>
                    </div>
                    <div className="flex items-center gap-2">
                        <span className="text-xs font-semibold text-[#DCFCE7]">Filter Tahun:</span>
                        <select
                            value={selectedYear}
                            onChange={(e) => handleYearChange(Number(e.target.value))}
                            className="rounded-xl bg-white px-4 py-2 text-sm font-bold text-[#14532D] focus:outline-none"
                        >
                            {availableYears.map((y) => (
                                <option key={y} value={y}>
                                    Tahun {y}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>
            </section>

            <section className="mx-auto max-w-7xl px-4 py-12 sm:px-6 space-y-10">
                {!population ? (
                    <div className="rounded-2xl bg-[#F5F0E2] p-8 text-center text-sm text-[#4B5E50]">
                        Data statistik tahun {selectedYear} sedang disiapkan oleh Pemerintah Desa Kamiri.
                    </div>
                ) : (
                    <>
                        <div className="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-[#F5F0E2] px-4 py-3 text-xs text-[#4B5E50]">
                            <span>Sumber Data: {population.source}</span>
                            <DemoBadge isDemo={population.is_demo} label="DATA DEMO PENGUJIAN" />
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Total Penduduk</div>
                                <div className="mt-1 text-3xl font-extrabold text-[#14532D]">
                                    {population.total_population.toLocaleString('id-ID')}
                                </div>
                            </div>
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Laki-laki</div>
                                <div className="mt-1 text-3xl font-extrabold text-[#2E7D32]">
                                    {population.male_count.toLocaleString('id-ID')}
                                </div>
                            </div>
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Perempuan</div>
                                <div className="mt-1 text-3xl font-extrabold text-[#D4A853]">
                                    {population.female_count.toLocaleString('id-ID')}
                                </div>
                            </div>
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-5">
                                <div className="text-xs text-[#4B5E50]">Kepala Keluarga</div>
                                <div className="mt-1 text-3xl font-extrabold text-[#14532D]">
                                    {population.household_count.toLocaleString('id-ID')}
                                </div>
                            </div>
                        </div>

                        <div className="grid gap-6 lg:grid-cols-2">
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 flex items-center gap-2 text-base font-bold text-[#14532D]">
                                    <Users className="h-5 w-5 text-[#2E7D32]" /> Komposisi Jenis Kelamin
                                </h2>
                                <div className="h-64">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <PieChart>
                                            <Pie data={genderData} dataKey="value" nameKey="name" cx="50%" cy="50%" outerRadius={90} label>
                                                {genderData.map((_, i) => (
                                                    <Cell key={i} fill={COLORS[i % COLORS.length]} />
                                                ))}
                                            </Pie>
                                            <Tooltip />
                                        </PieChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 flex items-center gap-2 text-base font-bold text-[#14532D]">
                                    <BarChart3 className="h-5 w-5 text-[#2E7D32]" /> Kelompok Umur
                                </h2>
                                <div className="h-64">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <BarChart data={population.age_groups ?? []}>
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis dataKey="label" tick={{ fontSize: 11 }} />
                                            <YAxis tick={{ fontSize: 11 }} />
                                            <Tooltip />
                                            <Bar dataKey="count" name="Jiwa" fill="#14532D" radius={[6, 6, 0, 0]} />
                                        </BarChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 text-base font-bold text-[#14532D]">Tingkat Pendidikan</h2>
                                <div className="h-64">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <BarChart data={population.education_levels ?? []} layout="vertical">
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis type="number" tick={{ fontSize: 11 }} />
                                            <YAxis dataKey="label" type="category" width={130} tick={{ fontSize: 11 }} />
                                            <Tooltip />
                                            <Bar dataKey="count" name="Penduduk" fill="#2E7D32" radius={[0, 6, 6, 0]} />
                                        </BarChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="mb-4 text-base font-bold text-[#14532D]">Mata Pencaharian / Pekerjaan</h2>
                                <div className="h-64">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <BarChart data={population.occupations ?? []} layout="vertical">
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis type="number" tick={{ fontSize: 11 }} />
                                            <YAxis dataKey="label" type="category" width={130} tick={{ fontSize: 11 }} />
                                            <Tooltip />
                                            <Bar dataKey="count" name="Penduduk" fill="#D4A853" radius={[0, 6, 6, 0]} />
                                        </BarChart>
                                    </ResponsiveContainer>
                                </div>
                            </div>
                        </div>

                        <div className="grid gap-6 md:grid-cols-2">
                            <div className="rounded-2xl border border-[#14532D]/15 bg-[#F5F0E2]/70 p-6">
                                <h2 className="text-base font-bold text-[#14532D]">Kondisi Ekonomi Keluarga</h2>
                                <div className="mt-4 space-y-2.5">
                                    {(population.economic_conditions ?? []).map((item: any, i: number) => (
                                        <div key={i} className="flex items-center justify-between rounded-xl bg-white px-4 py-3 text-sm">
                                            <span>{item.label}</span>
                                            <span className="font-bold text-[#14532D]">{item.count} KK</span>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            <div className="rounded-2xl border border-[#14532D]/15 bg-[#DCFCE7]/50 p-6">
                                <h2 className="flex items-center gap-2 text-base font-bold text-[#14532D]">
                                    <HeartPulse className="h-5 w-5 text-[#2E7D32]" /> Indikator Kesehatan &amp; Lingkungan
                                </h2>
                                <div className="mt-4 space-y-2.5">
                                    {(population.health_indicators ?? []).map((item: any, i: number) => (
                                        <div key={i} className="flex items-center justify-between rounded-xl bg-white px-4 py-3 text-sm">
                                            <span>{item.label}</span>
                                            <span className="font-bold text-[#2E7D32]">
                                                {item.value} {item.unit}
                                            </span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>

                        {extraStats.length > 0 && (
                            <div className="rounded-2xl border border-[#14532D]/15 bg-white p-6">
                                <h2 className="text-base font-bold text-[#14532D]">Data Sektoral Desa ({selectedYear})</h2>
                                <div className="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                    {extraStats.map((st) => (
                                        <div key={st.id} className="rounded-xl bg-[#F5F0E2] p-4">
                                            <div className="text-xs uppercase text-[#2E7D32] font-bold">{st.category}</div>
                                            <div className="mt-1 text-sm font-semibold text-[#14532D]">{st.label}</div>
                                            <div className="mt-1 text-xl font-extrabold text-[#14532D]">
                                                {st.value} {st.unit}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </>
                )}
            </section>
        </MainLayout>
    );
}
