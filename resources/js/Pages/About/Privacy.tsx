import { Lock, ShieldCheck } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

export default function PrivacyPage({ privacyPolicy, villageInfo }: { privacyPolicy: string; villageInfo: any }) {
    return (
        <MainLayout title="Kebijakan Privasi & Perlindungan Data Pribadi">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-4xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Kepatuhan UU PDP &amp; KIP</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Kebijakan Privasi &amp; Perlindungan Data</h1>
                </div>
            </section>
            <section className="mx-auto max-w-4xl px-4 py-12 sm:px-6 space-y-6">
                <div className="rounded-3xl border border-[#14532D]/15 bg-white p-8 shadow-xs space-y-4">
                    <div className="flex items-center gap-2 text-[#14532D]">
                        <ShieldCheck className="h-6 w-6 text-[#2E7D32]" />
                        <h2 className="font-display text-2xl font-bold">Komitmen Perlindungan Data Pribadi Warga</h2>
                    </div>
                    <p className="text-sm leading-relaxed text-[#26352A]">{privacyPolicy}</p>
                    <ul className="space-y-2 rounded-2xl bg-[#DCFCE7]/50 p-5 text-xs text-[#14532D]">
                        <li className="flex items-center gap-2"><Lock className="h-4 w-4 shrink-0" /> NIK, Nomor KK, foto KTP, dan berkas persyaratan disimpan di penyimpanan privat terpisah (`storage/app/private`).</li>
                        <li className="flex items-center gap-2"><Lock className="h-4 w-4 shrink-0" /> Data sensitif dienkripsi di database dan tidak pernah ditampilkan di halaman publik maupun pelacakan tanpa verifikasi PIN.</li>
                        <li className="flex items-center gap-2"><Lock className="h-4 w-4 shrink-0" /> Website bebas iklan pihak ketiga dan seluruh aktivitas pengubahan data dicatat dalam Audit Log.</li>
                    </ul>
                    <div className="text-xs text-[#4B5E50]">
                        Hubungi PPID {villageInfo?.name} ({villageInfo?.email}) untuk permintaan pembaruan atau penghapusan data pribadi sesuai ketentuan peraturan perundang-undangan.
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
