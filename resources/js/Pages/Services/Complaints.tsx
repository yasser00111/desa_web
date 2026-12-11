import { useForm } from '@inertiajs/react';
import { MessageSquareWarning, Search, ShieldCheck, Upload } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

export default function ComplaintsPage({
    trackedComplaint,
    trackError,
}: {
    trackedComplaint?: any;
    trackError?: string | null;
}) {
    const form = useForm<{
        category: string;
        title: string;
        description: string;
        location: string;
        is_anonymous: boolean;
        reporter_name: string;
        reporter_contact: string;
        evidence: File | null;
    }>({
        category: 'Infrastruktur & Jalan',
        title: '',
        description: '',
        location: '',
        is_anonymous: false,
        reporter_name: '',
        reporter_contact: '',
        evidence: null,
    });

    const trackForm = useForm({
        ticket_number: '',
        pin: '',
    });

    return (
        <MainLayout title="Pengaduan Masyarakat Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Kanal Aspirasi &amp; Aduan</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Pengaduan Masyarakat Desa Kamiri</h1>
                    <p className="mt-2 inline-flex items-center gap-1.5 text-xs text-[#DCFCE7]">
                        <ShieldCheck className="h-4 w-4 text-[#D4A853]" />
                        Mendukung opsi identitas rahasia (anonim) serta pelacakan tindak lanjut menggunakan Nomor Tiket + PIN.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div className="grid gap-8 lg:grid-cols-12">
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            form.post('/layanan/pengaduan', {
                                forceFormData: true,
                                onSuccess: () => form.reset(),
                            });
                        }}
                        className="lg:col-span-7 rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs sm:p-8 space-y-4"
                    >
                        <h2 className="flex items-center gap-2 font-display text-2xl font-bold text-[#14532D]">
                            <MessageSquareWarning className="h-6 w-6 text-[#2E7D32]" /> Kirim Laporan Pengaduan
                        </h2>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">Kategori Pengaduan *</label>
                                <select
                                    value={form.data.category}
                                    onChange={(e) => form.setData('category', e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                >
                                    <option value="Infrastruktur & Jalan">Infrastruktur &amp; Jalan</option>
                                    <option value="Pelayanan Publik">Pelayanan Publik</option>
                                    <option value="Lingkungan & Kebersihan">Lingkungan &amp; Kebersihan</option>
                                    <option value="Sosial & Bantuan">Sosial &amp; Bantuan</option>
                                    <option value="Keamanan & Ketertiban">Keamanan &amp; Ketertiban</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">Lokasi Kejadian</label>
                                <input
                                    type="text"
                                    value={form.data.location}
                                    onChange={(e) => form.setData('location', e.target.value)}
                                    placeholder="Dusun / RT / Nama Jalan"
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                />
                            </div>
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Judul Singkat Laporan *</label>
                            <input
                                type="text"
                                required
                                value={form.data.title}
                                onChange={(e) => form.setData('title', e.target.value)}
                                className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Isi Laporan Lengkap *</label>
                            <textarea
                                required
                                rows={4}
                                value={form.data.description}
                                onChange={(e) => form.setData('description', e.target.value)}
                                className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                            />
                        </div>

                        <label className="flex items-center gap-2.5 rounded-xl bg-[#F5F0E2] px-4 py-3 text-xs font-semibold text-[#14532D]">
                            <input
                                type="checkbox"
                                checked={form.data.is_anonymous}
                                onChange={(e) => form.setData('is_anonymous', e.target.checked)}
                                className="rounded border-[#14532D] text-[#14532D]"
                            />
                            Rahasiakan identitas saya (Laporan Anonim)
                        </label>

                        {!form.data.is_anonymous && (
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label className="block text-xs font-bold text-[#14532D]">Nama Pelapor</label>
                                    <input
                                        type="text"
                                        value={form.data.reporter_name}
                                        onChange={(e) => form.setData('reporter_name', e.target.value)}
                                        className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-[#14532D]">Kontak (Terenkripsi)</label>
                                    <input
                                        type="text"
                                        value={form.data.reporter_contact}
                                        onChange={(e) => form.setData('reporter_contact', e.target.value)}
                                        className="mt-1 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm"
                                    />
                                </div>
                            </div>
                        )}

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Foto / Bukti Pendukung (Privat, maks 4MB)</label>
                            <label className="mt-1.5 flex cursor-pointer items-center gap-2 rounded-xl border border-dashed border-[#14532D]/40 bg-[#F5F0E2]/60 px-4 py-3 text-xs font-medium text-[#14532D]">
                                <Upload className="h-4 w-4 text-[#2E7D32]" />
                                <span>{form.data.evidence ? form.data.evidence.name : 'Unggah foto / PDF bukti laporan'}</span>
                                <input
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp,.pdf"
                                    onChange={(e) => form.setData('evidence', e.target.files?.[0] ?? null)}
                                    className="hidden"
                                />
                            </label>
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="w-full rounded-xl bg-[#14532D] py-3 text-sm font-bold text-white hover:bg-[#2E7D32] disabled:opacity-50"
                        >
                            {form.processing ? 'Mengirim...' : 'Kirim Pengaduan'}
                        </button>
                    </form>

                    {/* Lacak Tiket Pengaduan */}
                    <div className="lg:col-span-5 rounded-3xl border border-[#14532D]/15 bg-[#F5F0E2] p-6 space-y-4">
                        <h2 className="flex items-center gap-2 font-display text-xl font-bold text-[#14532D]">
                            <Search className="h-5 w-5 text-[#2E7D32]" /> Lacak Tiket Pengaduan
                        </h2>
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                trackForm.post('/layanan/pengaduan/lacak', { preserveScroll: true });
                            }}
                            className="space-y-3"
                        >
                            <input
                                type="text"
                                required
                                placeholder="Nomor Tiket (ADU-20261208-XXXX)"
                                value={trackForm.data.ticket_number}
                                onChange={(e) => trackForm.setData('ticket_number', e.target.value)}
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
                            <button type="submit" className="w-full rounded-xl bg-[#14532D] py-2.5 text-sm font-bold text-white">
                                Cek Tindak Lanjut
                            </button>
                        </form>

                        {trackError && <div className="rounded-xl bg-red-50 p-3 text-xs text-red-700">{trackError}</div>}

                        {trackedComplaint && (
                            <div className="rounded-2xl bg-white p-4 space-y-3 text-sm">
                                <div className="flex items-center justify-between">
                                    <span className="font-bold text-[#14532D]">{trackedComplaint.ticket_number}</span>
                                    <span className="rounded-full bg-[#DCFCE7] px-2.5 py-0.5 text-xs font-bold uppercase text-[#14532D]">
                                        {trackedComplaint.status}
                                    </span>
                                </div>
                                <div className="font-semibold text-[#14532D]">{trackedComplaint.title}</div>
                                <div className="space-y-2 border-t pt-2">
                                    {(trackedComplaint.responses ?? []).map((resp: any) => (
                                        <div key={resp.id} className="rounded-lg bg-[#F5F0E2]/70 p-2.5 text-xs">
                                            <div className="font-bold uppercase text-[#2E7D32]">{resp.status_snapshot}</div>
                                            <div className="text-[#26352A]">{resp.response_text}</div>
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
