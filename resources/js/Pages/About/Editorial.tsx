import { Users } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

export default function EditorialPage({ editorialTeam, villageInfo }: { editorialTeam: string; villageInfo: any }) {
    return (
        <MainLayout title="Tim Redaksi & Pengelola Website">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-4xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Tentang Website</span>
                    <h1 className="mt-1 font-display text-3xl font-bold sm:text-4xl">Tim Redaksi &amp; Pengelola Website</h1>
                </div>
            </section>
            <section className="mx-auto max-w-4xl px-4 py-12 sm:px-6 space-y-6">
                <div className="rounded-3xl border border-[#14532D]/15 bg-white p-8 shadow-xs space-y-4">
                    <div className="flex items-center gap-2 text-[#14532D]">
                        <Users className="h-6 w-6 text-[#2E7D32]" />
                        <h2 className="font-display text-2xl font-bold">Pengelola Resmi Portal Smart Village</h2>
                    </div>
                    <p className="text-sm leading-relaxed text-[#26352A]">{editorialTeam}</p>
                    <div className="rounded-2xl bg-[#F5F0E2] p-4 text-xs text-[#4B5E50]">
                        <strong>Alamat Redaksi:</strong> {villageInfo?.office_address} &bull; Email: {villageInfo?.email}
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
