import { Calendar, Clock, MapPin, User } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function AgendasPage({ agendas, selectedMonth }: { agendas: any[]; selectedMonth: string }) {
    const today = new Date();
    const year = today.getFullYear();
    const month = today.getMonth();
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const cells = Array.from({ length: firstDay + daysInMonth }, (_, i) => (i < firstDay ? null : i - firstDay + 1));

    return (
        <MainLayout title="Agenda & Kalender Kegiatan Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Jadwal Kegiatan Resmi</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Agenda Desa &amp; Kalender Kegiatan</h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div className="grid gap-8 lg:grid-cols-12">
                    {/* Kalender Bulanan */}
                    <div className="lg:col-span-5 rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs">
                        <h2 className="flex items-center gap-2 font-display text-xl font-bold text-[#14532D]">
                            <Calendar className="h-5 w-5 text-[#2E7D32]" />
                            {today.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })}
                        </h2>
                        <div className="mt-4 grid grid-cols-7 gap-1.5 text-center text-xs font-bold text-[#4B5E50]">
                            {['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].map((d) => (
                                <div key={d} className="py-1">
                                    {d}
                                </div>
                            ))}
                            {cells.map((day, i) => {
                                const hasAgenda =
                                    day !== null &&
                                    agendas.some((ag) => {
                                        const dt = new Date(ag.event_date);
                                        return dt.getFullYear() === year && dt.getMonth() === month && dt.getDate() === day;
                                    });
                                return (
                                    <div
                                        key={i}
                                        className={`flex h-9 items-center justify-center rounded-lg text-xs ${
                                            day === null
                                                ? ''
                                                : hasAgenda
                                                  ? 'bg-[#14532D] font-extrabold text-[#D4A853]'
                                                  : 'bg-[#F5F0E2]/50 text-[#26352A]'
                                        }`}
                                    >
                                        {day}
                                    </div>
                                );
                            })}
                        </div>
                    </div>

                    {/* Daftar Agenda */}
                    <div className="lg:col-span-7 space-y-4">
                        <h2 className="font-display text-2xl font-bold text-[#14532D]">Daftar Agenda Kegiatan</h2>
                        {agendas.map((ag) => (
                            <div key={ag.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5 shadow-xs">
                                <div className="flex flex-wrap items-center justify-between gap-2">
                                    <span className="rounded-full bg-[#DCFCE7] px-3 py-0.5 text-xs font-bold text-[#14532D]">
                                        {new Date(ag.event_date).toLocaleDateString('id-ID', {
                                            weekday: 'long',
                                            day: 'numeric',
                                            month: 'long',
                                            year: 'numeric',
                                        })}
                                    </span>
                                    <DemoBadge isDemo={ag.is_demo} />
                                </div>
                                <h3 className="mt-2 text-lg font-bold text-[#14532D]">{ag.title}</h3>
                                <p className="mt-1 text-sm text-[#4B5E50]">{ag.description}</p>
                                <div className="mt-3 flex flex-wrap gap-4 text-xs text-[#4B5E50]">
                                    <span className="inline-flex items-center gap-1">
                                        <Clock className="h-3.5 w-3.5 text-[#2E7D32]" /> {ag.start_time ?? '-'} - {ag.end_time ?? 'Selesai'}
                                    </span>
                                    <span className="inline-flex items-center gap-1">
                                        <MapPin className="h-3.5 w-3.5 text-[#2E7D32]" /> {ag.location}
                                    </span>
                                    <span className="inline-flex items-center gap-1">
                                        <User className="h-3.5 w-3.5 text-[#2E7D32]" /> {ag.organizer ?? 'Pemdes Kamiri'}
                                    </span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
