import { useState } from 'react';
import { useForm } from '@inertiajs/react';
import { Calendar, CheckSquare, MessageSquarePlus, Users } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function ParticipationPage({
    aspirations,
    surveys,
    meetings,
}: {
    aspirations: any[];
    surveys: any[];
    meetings: any[];
}) {
    const aspForm = useForm({
        sender_name: '',
        hamlet: '',
        contact: '',
        type: 'aspirasi',
        title: '',
        content: '',
        proposed_location: '',
    });

    const [surveyAnswers, setSurveyAnswers] = useState<Record<number, string>>({});
    const surveyForm = useForm<{ answers: Record<number, string> }>({ answers: {} });

    const [activeMeetingId, setActiveMeetingId] = useState<number | null>(null);
    const meetingForm = useForm({
        participant_name: '',
        hamlet: '',
        institution_or_role: '',
        contact: '',
    });

    return (
        <MainLayout title="Partisipasi Masyarakat - Aspirasi, Survei & Musyawarah Desa">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Demokrasi &amp; Pemberdayaan Warga</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">
                        Ruang Partisipasi Warga Desa Kamiri
                    </h1>
                    <p className="mt-1 text-sm text-[#DCFCE7]">
                        Sampaikan aspirasi &amp; usulan pembangunan (dimoderasi admin sebelum tayang), ikuti survei warga, dan daftar musyawarah desa.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-12">
                {/* Aspirasi & Usulan Pembangunan */}
                <div className="grid gap-8 lg:grid-cols-12">
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            aspForm.post('/layanan/partisipasi/aspirasi', { onSuccess: () => aspForm.reset() });
                        }}
                        className="lg:col-span-5 rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs space-y-3.5"
                    >
                        <h2 className="flex items-center gap-2 font-display text-xl font-bold text-[#14532D]">
                            <MessageSquarePlus className="h-5 w-5 text-[#2E7D32]" /> Kirim Aspirasi / Usulan
                        </h2>
                        <select
                            value={aspForm.data.type}
                            onChange={(e) => aspForm.setData('type', e.target.value)}
                            className="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
                        >
                            <option value="aspirasi">Aspirasi Warga</option>
                            <option value="usulan_pembangunan">Usulan Pembangunan</option>
                        </select>
                        <input
                            type="text"
                            required
                            placeholder="Nama Pengirim *"
                            value={aspForm.data.sender_name}
                            onChange={(e) => aspForm.setData('sender_name', e.target.value)}
                            className="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
                        />
                        <div className="grid grid-cols-2 gap-2">
                            <input
                                type="text"
                                placeholder="Dusun"
                                value={aspForm.data.hamlet}
                                onChange={(e) => aspForm.setData('hamlet', e.target.value)}
                                className="rounded-xl border border-gray-200 px-3 py-2 text-sm"
                            />
                            <input
                                type="text"
                                placeholder="Kontak (Privat)"
                                value={aspForm.data.contact}
                                onChange={(e) => aspForm.setData('contact', e.target.value)}
                                className="rounded-xl border border-gray-200 px-3 py-2 text-sm"
                            />
                        </div>
                        <input
                            type="text"
                            required
                            placeholder="Judul Aspirasi / Usulan *"
                            value={aspForm.data.title}
                            onChange={(e) => aspForm.setData('title', e.target.value)}
                            className="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
                        />
                        <input
                            type="text"
                            placeholder="Lokasi Usulan (jika usulan pembangunan)"
                            value={aspForm.data.proposed_location}
                            onChange={(e) => aspForm.setData('proposed_location', e.target.value)}
                            className="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
                        />
                        <textarea
                            required
                            rows={3}
                            placeholder="Uraian aspirasi atau usulan pembangunan *"
                            value={aspForm.data.content}
                            onChange={(e) => aspForm.setData('content', e.target.value)}
                            className="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm"
                        />
                        <button type="submit" disabled={aspForm.processing} className="w-full rounded-xl bg-[#14532D] py-2.5 text-sm font-bold text-white">
                            Kirim untuk Moderasi Admin
                        </button>
                    </form>

                    <div className="lg:col-span-7 space-y-4">
                        <h2 className="font-display text-2xl font-bold text-[#14532D]">Aspirasi Warga yang Telah Dimoderasi</h2>
                        {aspirations.map((a) => (
                            <div key={a.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-5 shadow-xs">
                                <div className="flex items-center justify-between gap-2">
                                    <span className="rounded-full bg-[#DCFCE7] px-3 py-0.5 text-[11px] font-bold uppercase text-[#14532D]">
                                        {a.type.replace('_', ' ')}
                                    </span>
                                    <DemoBadge isDemo={a.is_demo} />
                                </div>
                                <h3 className="mt-2 font-bold text-[#14532D]">{a.title}</h3>
                                <div className="text-xs text-[#4B5E50]">Oleh: {a.sender_name} {a.hamlet ? `(${a.hamlet})` : ''}</div>
                                <p className="mt-2 text-sm text-[#26352A]">{a.content}</p>
                                {a.admin_response && (
                                    <div className="mt-3 rounded-xl bg-[#F5F0E2] p-3 text-xs text-[#14532D]">
                                        <strong>Tanggapan Pemerintah Desa:</strong> {a.admin_response}
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                </div>

                {/* Survei & Polling */}
                <div className="rounded-3xl border border-[#14532D]/15 bg-[#F5F0E2]/70 p-6 sm:p-8 space-y-6">
                    <h2 className="flex items-center gap-2 font-display text-2xl font-bold text-[#14532D]">
                        <CheckSquare className="h-6 w-6 text-[#2E7D32]" /> Survei &amp; Polling Masyarakat
                    </h2>
                    {surveys.map((sv) => (
                        <div key={sv.id} className="rounded-2xl bg-white p-6 space-y-4">
                            <div className="flex items-center justify-between">
                                <h3 className="text-lg font-bold text-[#14532D]">{sv.title}</h3>
                                <DemoBadge isDemo={sv.is_demo} />
                            </div>
                            <p className="text-xs text-[#4B5E50]">{sv.description}</p>
                            <form
                                onSubmit={(e) => {
                                    e.preventDefault();
                                    surveyForm.transform(() => ({ answers: surveyAnswers }));
                                    surveyForm.post(`/layanan/partisipasi/survei/${sv.id}`);
                                }}
                                className="space-y-4"
                            >
                                {(sv.questions ?? []).map((q: any) => (
                                    <div key={q.id} className="space-y-2">
                                        <div className="text-sm font-semibold text-[#14532D]">{q.question_text}</div>
                                        <div className="flex flex-wrap gap-2">
                                            {(q.options ?? []).map((opt: string) => (
                                                <label
                                                    key={opt}
                                                    className={`cursor-pointer rounded-xl border px-3.5 py-2 text-xs font-semibold ${
                                                        surveyAnswers[q.id] === opt
                                                            ? 'border-[#14532D] bg-[#DCFCE7] text-[#14532D]'
                                                            : 'border-gray-200 bg-white'
                                                    }`}
                                                >
                                                    <input
                                                        type="radio"
                                                        name={`q_${q.id}`}
                                                        value={opt}
                                                        checked={surveyAnswers[q.id] === opt}
                                                        onChange={() => setSurveyAnswers({ ...surveyAnswers, [q.id]: opt })}
                                                        className="hidden"
                                                    />
                                                    {opt} ({(q.answers ?? []).filter((ans: any) => ans.answer_value === opt).length})
                                                </label>
                                            ))}
                                        </div>
                                    </div>
                                ))}
                                <button type="submit" className="rounded-xl bg-[#14532D] px-5 py-2 text-xs font-bold text-white">
                                    Kirim Pilihan Survei
                                </button>
                            </form>
                        </div>
                    ))}
                </div>

                {/* Jadwal Musyawarah Desa */}
                <div className="space-y-4">
                    <h2 className="flex items-center gap-2 font-display text-2xl font-bold text-[#14532D]">
                        <Users className="h-6 w-6 text-[#2E7D32]" /> Jadwal &amp; Pendaftaran Musyawarah Desa
                    </h2>
                    <div className="grid gap-5 md:grid-cols-2">
                        {meetings.map((mt) => (
                            <div key={mt.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-6 space-y-3">
                                <div className="flex items-center justify-between">
                                    <span className="inline-flex items-center gap-1 text-xs font-bold text-[#2E7D32]">
                                        <Calendar className="h-3.5 w-3.5" /> {new Date(mt.meeting_date).toLocaleDateString('id-ID')}
                                    </span>
                                    <DemoBadge isDemo={mt.is_demo} />
                                </div>
                                <h3 className="text-lg font-bold text-[#14532D]">{mt.title}</h3>
                                <div className="text-xs text-[#4B5E50]">Lokasi: {mt.location}</div>
                                <p className="text-xs text-[#4B5E50]">{mt.agenda_summary}</p>
                                {mt.registration_open && (
                                    <button
                                        type="button"
                                        onClick={() => setActiveMeetingId(activeMeetingId === mt.id ? null : mt.id)}
                                        className="rounded-xl bg-[#14532D] px-4 py-2 text-xs font-bold text-white"
                                    >
                                        {activeMeetingId === mt.id ? 'Tutup Formulir' : 'Daftar Sebagai Peserta'}
                                    </button>
                                )}

                                {activeMeetingId === mt.id && (
                                    <form
                                        onSubmit={(e) => {
                                            e.preventDefault();
                                            meetingForm.post(`/layanan/partisipasi/musyawarah/${mt.id}/daftar`, {
                                                onSuccess: () => {
                                                    meetingForm.reset();
                                                    setActiveMeetingId(null);
                                                },
                                            });
                                        }}
                                        className="mt-3 space-y-2 rounded-xl bg-[#F5F0E2] p-4"
                                    >
                                        <input
                                            type="text"
                                            required
                                            placeholder="Nama Peserta *"
                                            value={meetingForm.data.participant_name}
                                            onChange={(e) => meetingForm.setData('participant_name', e.target.value)}
                                            className="w-full rounded-lg border bg-white px-3 py-2 text-xs"
                                        />
                                        <input
                                            type="text"
                                            placeholder="Dusun / Unsur Lembaga"
                                            value={meetingForm.data.hamlet}
                                            onChange={(e) => meetingForm.setData('hamlet', e.target.value)}
                                            className="w-full rounded-lg border bg-white px-3 py-2 text-xs"
                                        />
                                        <input
                                            type="text"
                                            required
                                            placeholder="Nomor Kontak (Terenkripsi) *"
                                            value={meetingForm.data.contact}
                                            onChange={(e) => meetingForm.setData('contact', e.target.value)}
                                            className="w-full rounded-lg border bg-white px-3 py-2 text-xs"
                                        />
                                        <button type="submit" className="w-full rounded-lg bg-[#2E7D32] py-2 text-xs font-bold text-white">
                                            Konfirmasi Kehadiran
                                        </button>
                                    </form>
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
