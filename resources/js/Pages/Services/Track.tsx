import { useForm } from '@inertiajs/react';
import { CheckCircle2, Clock, Lock, Search } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

const STATUS_LABEL: Record<string, string> = {
    menunggu: 'Menunggu Verifikasi',
    diverifikasi: 'Diverifikasi Operator',
    perlu_perbaikan: 'Perlu Perbaikan Berkas',
    diproses: 'Sedang Diproses',
    disetujui: 'Disetujui Pejabat Desa',
    selesai: 'Selesai',
    ditolak: 'Ditolak',
};

export default function ServiceTrack({
    result,
    trackError,
    lookupInput,
}: {
    result?: any;
    trackError?: string | null;
    lookupInput?: { registration_number?: string; pin?: string };
}) {
    const form = useForm({
        registration_number: lookupInput?.registration_number ?? '',
        pin: lookupInput?.pin ?? '',
    });

    return (
        <MainLayout title="Lacak Permohonan Surat Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-4xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Pelayanan Mandiri</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Lacak Status Permohonan Surat</h1>
                    <p className="mt-2 inline-flex items-center gap-1.5 text-xs text-[#DCFCE7]">
                        <Lock className="h-4 w-4 text-[#D4A853]" />
                        Verifikasi ganda (Nomor Registrasi + PIN 6 digit) melindungi privasi data dan dokumen warga.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-4xl px-4 py-12 sm:px-6 space-y-8">
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        form.post('/layanan/lacak');
                    }}
                    className="rounded-3xl border border-[#14532D]/15 bg-[#F5F0E2] p-6 sm:p-8 space-y-4"
                >
                    <div className="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Nomor Registrasi *</label>
                            <input
                                type="text"
                                required
                                value={form.data.registration_number}
                                onChange={(e) => form.setData('registration_number', e.target.value)}
                                placeholder="KMR-20261208-XXXXX"
                                className="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">PIN Verifikasi 6 Digit *</label>
                            <input
                                type="password"
                                required
                                value={form.data.pin}
                                onChange={(e) => form.setData('pin', e.target.value)}
                                placeholder="••••••"
                                className="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm"
                            />
                        </div>
                    </div>
                    <button
                        type="submit"
                        disabled={form.processing}
                        className="inline-flex items-center gap-2 rounded-xl bg-[#14532D] px-6 py-3 text-sm font-bold text-white hover:bg-[#2E7D32]"
                    >
                        <Search className="h-4 w-4" />
                        Periksa Status Permohonan
                    </button>
                </form>

                {trackError && (
                    <div className="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{trackError}</div>
                )}

                {result && (
                    <div className="rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs sm:p-8 space-y-6">
                        <div className="flex flex-wrap items-center justify-between gap-2 border-b pb-4">
                            <div>
                                <div className="text-xs text-[#4B5E50]">Nomor Registrasi: {result.registration_number}</div>
                                <h2 className="text-xl font-bold text-[#14532D]">{result.service_name}</h2>
                                <div className="text-xs text-[#4B5E50]">Pemohon: {result.applicant_name} &bull; Diajukan: {result.created_at}</div>
                            </div>
                            <span className="rounded-full bg-[#DCFCE7] px-4 py-1.5 text-xs font-extrabold text-[#14532D]">
                                {STATUS_LABEL[result.status] ?? result.status}
                            </span>
                        </div>

                        {result.operator_notes && (
                            <div className="rounded-xl bg-[#F5F0E2] p-4 text-sm text-[#26352A]">
                                <strong>Catatan Petugas:</strong> {result.operator_notes}
                            </div>
                        )}

                        <div>
                            <h3 className="mb-3 text-sm font-bold text-[#14532D]">Riwayat Pemrosesan</h3>
                            <div className="space-y-3">
                                {(result.histories ?? []).map((h: any) => (
                                    <div key={h.id} className="flex items-start gap-3 rounded-xl border border-gray-100 p-3.5">
                                        {h.status === 'selesai' ? (
                                            <CheckCircle2 className="mt-0.5 h-4 w-4 text-[#2E7D32]" />
                                        ) : (
                                            <Clock className="mt-0.5 h-4 w-4 text-[#D4A853]" />
                                        )}
                                        <div>
                                            <div className="text-xs font-bold uppercase text-[#14532D]">
                                                {STATUS_LABEL[h.status] ?? h.status}
                                            </div>
                                            <div className="text-xs text-[#4B5E50]">{h.note}</div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {result.can_download_letter && (
                            <form method="POST" action="/layanan/lacak/unduh-surat">
                                <input type="hidden" name="registration_number" value={form.data.registration_number} />
                                <input type="hidden" name="pin" value={form.data.pin} />
                                <button
                                    type="submit"
                                    className="rounded-xl bg-[#2E7D32] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#14532D]"
                                >
                                    Unduh Surat Resmi yang Telah Disahkan
                                </button>
                            </form>
                        )}
                    </div>
                )}
            </section>
        </MainLayout>
    );
}
