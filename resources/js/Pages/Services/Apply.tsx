import { useForm } from '@inertiajs/react';
import { CheckCircle2, Lock, Upload } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

export default function ServiceApply({ services, preselectedSlug }: { services: any[]; preselectedSlug?: string | null }) {
    const initialService = services.find((s) => s.slug === preselectedSlug) ?? services[0];

    const form = useForm<{
        service_id: number | string;
        applicant_name: string;
        applicant_nik: string;
        applicant_phone: string;
        applicant_email: string;
        applicant_address: string;
        purpose: string;
        attachments: File[];
    }>({
        service_id: initialService?.id ?? '',
        applicant_name: '',
        applicant_nik: '',
        applicant_phone: '',
        applicant_email: '',
        applicant_address: '',
        purpose: '',
        attachments: [],
    });

    const selectedService = services.find((s) => String(s.id) === String(form.data.service_id));

    return (
        <MainLayout title="Pengajuan Surat Online Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-5xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Pelayanan Mandiri</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Pengajuan Surat Online</h1>
                    <p className="mt-2 inline-flex items-center gap-1.5 text-xs text-[#DCFCE7]">
                        <Lock className="h-4 w-4 text-[#D4A853]" />
                        Data NIK, nomor HP, dan berkas unggahan Anda disimpan terenkripsi pada penyimpanan privat desa.
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-5xl px-4 py-12 sm:px-6">
                <div className="grid gap-8 lg:grid-cols-12">
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            form.post('/layanan/ajukan', {
                                forceFormData: true,
                                onSuccess: () => form.reset('applicant_name', 'applicant_nik', 'applicant_phone', 'applicant_email', 'applicant_address', 'purpose', 'attachments'),
                            });
                        }}
                        className="lg:col-span-7 rounded-3xl border border-[#14532D]/15 bg-white p-6 shadow-xs sm:p-8 space-y-4"
                    >
                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">1. Pilih Jenis Surat *</label>
                            <select
                                value={form.data.service_id}
                                onChange={(e) => form.setData('service_id', e.target.value)}
                                className="mt-1 w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm font-medium"
                            >
                                {services.map((s) => (
                                    <option key={s.id} value={s.id}>
                                        {s.name} ({s.official_fee})
                                    </option>
                                ))}
                            </select>
                            {form.errors.service_id && <p className="mt-1 text-xs text-red-600">{form.errors.service_id}</p>}
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">2. Nama Lengkap Pemohon *</label>
                                <input
                                    type="text"
                                    required
                                    value={form.data.applicant_name}
                                    onChange={(e) => form.setData('applicant_name', e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm"
                                />
                                {form.errors.applicant_name && <p className="mt-1 text-xs text-red-600">{form.errors.applicant_name}</p>}
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">NIK (16 Digit, Terenkripsi) *</label>
                                <input
                                    type="text"
                                    required
                                    maxLength={16}
                                    minLength={16}
                                    value={form.data.applicant_nik}
                                    onChange={(e) => form.setData('applicant_nik', e.target.value.replace(/\D/g, ''))}
                                    placeholder="7311xxxxxxxxxxxx"
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm"
                                />
                                {form.errors.applicant_nik && <p className="mt-1 text-xs text-red-600">{form.errors.applicant_nik}</p>}
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">No. HP / WhatsApp (Privat) *</label>
                                <input
                                    type="text"
                                    required
                                    value={form.data.applicant_phone}
                                    onChange={(e) => form.setData('applicant_phone', e.target.value)}
                                    placeholder="08xxxxxxxxxx"
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm"
                                />
                                {form.errors.applicant_phone && <p className="mt-1 text-xs text-red-600">{form.errors.applicant_phone}</p>}
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-[#14532D]">Email (Opsional)</label>
                                <input
                                    type="email"
                                    value={form.data.applicant_email}
                                    onChange={(e) => form.setData('applicant_email', e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm"
                                />
                            </div>
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Alamat Lengkap (Dusun / RT / RW) *</label>
                            <textarea
                                required
                                rows={2}
                                value={form.data.applicant_address}
                                onChange={(e) => form.setData('applicant_address', e.target.value)}
                                className="mt-1 w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm"
                            />
                            {form.errors.applicant_address && <p className="mt-1 text-xs text-red-600">{form.errors.applicant_address}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">Keperluan / Keterangan Tambahan *</label>
                            <textarea
                                required
                                rows={2}
                                value={form.data.purpose}
                                onChange={(e) => form.setData('purpose', e.target.value)}
                                placeholder="Jelaskan keperluan pengajuan surat..."
                                className="mt-1 w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm"
                            />
                            {form.errors.purpose && <p className="mt-1 text-xs text-red-600">{form.errors.purpose}</p>}
                        </div>

                        <div>
                            <label className="block text-xs font-bold text-[#14532D]">
                                Unggah Dokumen Persyaratan (PDF/JPG/PNG, maks 4MB per berkas)
                            </label>
                            <label className="mt-1.5 flex cursor-pointer items-center gap-2 rounded-xl border border-dashed border-[#14532D]/40 bg-[#F5F0E2]/60 px-4 py-3 text-xs font-medium text-[#14532D]">
                                <Upload className="h-4 w-4 text-[#2E7D32]" />
                                <span>
                                    {form.data.attachments.length > 0
                                        ? `${form.data.attachments.length} file dipilih`
                                        : 'Pilih berkas KTP / KK / Pengantar RT'}
                                </span>
                                <input
                                    type="file"
                                    multiple
                                    accept=".pdf,.jpg,.jpeg,.png,.webp"
                                    onChange={(e) => form.setData('attachments', Array.from(e.target.files ?? []))}
                                    className="hidden"
                                />
                            </label>
                        </div>

                        <button
                            type="submit"
                            disabled={form.processing}
                            className="w-full rounded-xl bg-[#14532D] py-3 text-sm font-bold text-white transition hover:bg-[#2E7D32] disabled:opacity-50"
                        >
                            {form.processing ? 'Mengirim Permohonan...' : 'Kirim Permohonan Surat'}
                        </button>
                    </form>

                    {/* Panel Persyaratan & SOP Dinamis */}
                    <div className="lg:col-span-5 space-y-4">
                        {selectedService && (
                            <div className="rounded-3xl border border-[#14532D]/15 bg-[#F5F0E2] p-6 space-y-4">
                                <span className="rounded-full bg-[#14532D] px-3 py-1 text-[11px] font-bold text-[#D4A853]">
                                    Informasi Layanan Terpilih
                                </span>
                                <h2 className="text-xl font-bold text-[#14532D]">{selectedService.name}</h2>
                                <div className="grid grid-cols-2 gap-2 text-xs">
                                    <div className="rounded-xl bg-white p-3">
                                        <div className="text-[#4B5E50]">Biaya</div>
                                        <div className="font-bold text-[#14532D]">{selectedService.official_fee}</div>
                                    </div>
                                    <div className="rounded-xl bg-white p-3">
                                        <div className="text-[#4B5E50]">Estimasi</div>
                                        <div className="font-bold text-[#2E7D32]">{selectedService.estimated_duration}</div>
                                    </div>
                                </div>

                                <div>
                                    <h3 className="text-xs font-bold uppercase text-[#14532D]">Persyaratan Wajib &amp; Pendukung</h3>
                                    <ul className="mt-2 space-y-1.5 text-xs text-[#26352A]">
                                        {(selectedService.requirements ?? []).map((r: any) => (
                                            <li key={r.id} className="flex items-start gap-2">
                                                <CheckCircle2 className="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#2E7D32]" />
                                                <span>
                                                    {r.requirement_name} {r.is_mandatory ? '(Wajib)' : '(Opsional)'}
                                                </span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>

                                <div>
                                    <h3 className="text-xs font-bold uppercase text-[#14532D]">SOP Pemrosesan</h3>
                                    <p className="mt-1 text-xs leading-relaxed text-[#4B5E50]">{selectedService.sop_description}</p>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
