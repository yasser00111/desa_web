import { useForm } from '@inertiajs/react';
import { Download, FileCheck2, Search } from 'lucide-react';
import { DemoBadge } from '@/Components/KamiriEmblem';
import MainLayout from '@/Layouts/MainLayout';

export default function PpidPage({
    ppidProfile,
    categories,
    trackedPpid,
    trackError,
}: {
    ppidProfile: string;
    categories: any[];
    trackedPpid?: any;
    trackError?: string | null;
}) {
    const reqForm = useForm({
        request_type: 'permohonan',
        applicant_name: '',
        applicant_contact: '',
        applicant_email: '',
        information_requested: '',
        purpose: '',
        delivery_method: 'Softcopy / Unduhan',
    });

    const trackForm = useForm({
        request_number: '',
        pin: '',
    });

    return (
        <MainLayout title="PPID Desa Kamiri - Keterbukaan Informasi Publik">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Keterbukaan Informasi Publik</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">PPID Pemerintah Desa Kamiri</h1>
                    <p className="mt-2 max-w-3xl text-sm text-[#DCFCE7]">{ppidProfile}</p>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6 space-y-12">
                {/* Daftar Informasi Publik */}
                <div className="space-y-6">
                    <h2 className="font-display text-2xl font-bold text-[#14532D]">Daftar Informasi Publik (DIP)</h2>
                    <div className="grid gap-6 lg:grid-cols-3">
                        {categories.map((cat) => (
                            <div key={cat.id} className="rounded-2xl border border-[#14532D]/15 bg-white p-6 shadow-xs">
                                <span className="rounded-full bg-[#DCFCE7] px-3 py-1 text-[11px] font-bold uppercase text-[#14532D]">
                                    {cat.classification.replace('_', ' ')}
                                </span>
                                <h3 className="mt-3 text-lg font-bold text-[#14532D]">{cat.name}</h3>
                                <p className="mt-1 text-xs text-[#4B5E50]">{cat.description}</p>
                                <div className="mt-4 space-y-2.5">
                                    {(cat.documents ?? []).length === 0 ? (
                                        <div className="rounded-xl bg-[#F5F0E2] p-3 text-xs text-[#4B5E50]">
                                            Dokumen kategori ini sedang disiapkan Admin PPID.
                                        </div>
                                    ) : (
                                        cat.documents.map((d: any) => (
                                            <div key={d.id} className="rounded-xl bg-[#F5F0E2]/70 p-3">
                                                <div className="flex items-center justify-between gap-2">
                                                    <span className="text-xs font-bold text-[#14532D]">{d.title}</span>
                                                    <DemoBadge isDemo={d.is_demo} />
                                                </div>
                                                <div className="mt-2 flex items-center justify-between text-[11px] text-[#4B5E50]">
                                                    <span>Tahun {d.year}</span>
                                                    <a
                                                        href={`/transparansi/ppid/unduh/${d.id}`}
                                                        className="inline-flex items-center gap-1 font-bold text-[#2E7D32] hover:underline"
                                                    >
                                                        <Download className="h-3 w-3" /> Unduh
                                                    </a>
                                                </div>
                                            </div>
                                        ))
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Formulir Permohonan / Keberatan & Pelacakan */}
                <div className="grid gap-8 lg:grid-cols-12">
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            reqForm.post('/transparansi/ppid/permohonan', { onSuccess: () => reqForm.reset() });
                        }}
                        className="lg:col-span-7 rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs sm:p-8 space-y-4"
                    >
                        <h2 className="flex items-center gap-2 font-display text-2xl font-bold text-[#14532D]">
                            <FileCheck2 className="h-6 w-6 text-[#2E7D32]" /> Formulir Permohonan Informasi / Keberatan
                        </h2>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">Jenis Pengajuan</label>
                                <select
                                    value={reqForm.data.request_type}
                                    onChange={(e) => reqForm.setData('request_type', e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                >
                                    <option value="permohonan">Permohonan Informasi Publik</option>
                                    <option value="keberatan">Pengajuan Keberatan Informasi</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">Cara Memperoleh Informasi</label>
                                <select
                                    value={reqForm.data.delivery_method}
                                    onChange={(e) => reqForm.setData('delivery_method', e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                >
                                    <option value="Softcopy / Unduhan">Softcopy / Unduhan</option>
                                    <option value="Email">Email Resmi</option>
                                    <option value="Ambil di Kantor Desa">Salinan Cetak di Kantor Desa</option>
                                </select>
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">Nama Lengkap Pemohon *</label>
                                <input
                                    type="text"
                                    required
                                    value={reqForm.data.applicant_name}
                                    onChange={(e) => reqForm.setData('applicant_name', e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">Nomor Kontak / WA (Terenkripsi) *</label>
                                <input
                                    type="text"
                                    required
                                    value={reqForm.data.applicant_contact}
                                    onChange={(e) => reqForm.setData('applicant_contact', e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                />
                            </div>
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Rincian Informasi yang Diminta *</label>
                            <textarea
                                required
                                rows={3}
                                value={reqForm.data.information_requested}
                                onChange={(e) => reqForm.setData('information_requested', e.target.value)}
                                className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Tujuan Penggunaan Informasi *</label>
                            <textarea
                                required
                                rows={2}
                                value={reqForm.data.purpose}
                                onChange={(e) => reqForm.setData('purpose', e.target.value)}
                                className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={reqForm.processing}
                            className="rounded-xl bg-[#14532D] px-6 py-3 text-sm font-bold text-white hover:bg-[#2E7D32] disabled:opacity-50"
                        >
                            {reqForm.processing ? 'Mengirim...' : 'Kirim Permohonan PPID'}
                        </button>
                    </form>

                    <div className="lg:col-span-5 rounded-3xl border border-[#14532D]/15 bg-[#F5F0E2] p-6 space-y-4">
                        <h2 className="flex items-center gap-2 font-display text-xl font-bold text-[#14532D]">
                            <Search className="h-5 w-5 text-[#2E7D32]" /> Lacak Status Permohonan PPID
                        </h2>
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                trackForm.post('/transparansi/ppid/lacak', { preserveScroll: true });
                            }}
                            className="space-y-3"
                        >
                            <input
                                type="text"
                                required
                                placeholder="Nomor Permohonan (cth: PPID-20261208-XXXX)"
                                value={trackForm.data.request_number}
                                onChange={(e) => trackForm.setData('request_number', e.target.value)}
                                className="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm"
                            />
                            <input
                                type="password"
                                required
                                placeholder="PIN Verifikasi 6 Digit"
                                value={trackForm.data.pin}
                                onChange={(e) => trackForm.setData('pin', e.target.value)}
                                className="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm"
                            />
                            <button
                                type="submit"
                                className="w-full rounded-xl bg-[#14532D] py-2.5 text-sm font-bold text-white hover:bg-[#2E7D32]"
                            >
                                Periksa Status PPID
                            </button>
                        </form>

                        {trackError && <div className="rounded-xl bg-red-50 p-3 text-xs text-red-700">{trackError}</div>}

                        {trackedPpid && (
                            <div className="rounded-2xl bg-white p-4 space-y-2 text-sm">
                                <div className="flex justify-between font-bold text-[#14532D]">
                                    <span>{trackedPpid.request_number}</span>
                                    <span className="uppercase text-[#2E7D32]">{trackedPpid.status}</span>
                                </div>
                                {trackedPpid.decision_notes && <p className="text-xs text-[#4B5E50]">{trackedPpid.decision_notes}</p>}
                                <div className="border-t pt-2 space-y-1">
                                    {(trackedPpid.histories ?? []).map((h: any) => (
                                        <div key={h.id} className="text-xs text-[#4B5E50]">
                                            <strong className="uppercase text-[#14532D]">{h.status}</strong> — {h.note}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
