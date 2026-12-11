import { Link } from '@inertiajs/react';
import { FileText, Newspaper, Search, Sprout, Store } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

export default function SearchPage({
    query,
    results,
}: {
    query: string;
    results: {
        news: any[];
        services: any[];
        potentials: any[];
        umkms: any[];
    };
}) {
    const total =
        (results.news?.length ?? 0) +
        (results.services?.length ?? 0) +
        (results.potentials?.length ?? 0) +
        (results.umkms?.length ?? 0);

    return (
        <MainLayout title={`Pencarian: ${query || 'Semua'}`}>
            <section className="bg-[#14532D] py-10 text-white">
                <div className="mx-auto max-w-5xl px-4 sm:px-6">
                    <h1 className="font-display text-3xl font-bold">Pencarian Informasi Desa Kamiri</h1>
                    <p className="mt-1 text-sm text-[#DCFCE7]">
                        {query ? `Menampilkan ${total} hasil untuk "${query}"` : 'Masukkan kata kunci untuk mencari layanan, berita, potensi, atau UMKM.'}
                    </p>
                </div>
            </section>

            <section className="mx-auto max-w-5xl px-4 py-10 sm:px-6 space-y-8">
                <form action="/cari" method="GET" className="flex gap-2">
                    <input
                        type="search"
                        name="q"
                        defaultValue={query}
                        placeholder="Cari surat, berita, komoditas, atau UMKM..."
                        className="flex-1 rounded-xl border border-[#14532D]/20 px-4 py-2.5 text-sm focus:border-[#14532D] focus:outline-none"
                    />
                    <button
                        type="submit"
                        className="inline-flex items-center gap-2 rounded-xl bg-[#14532D] px-5 py-2.5 text-sm font-bold text-white"
                    >
                        <Search className="h-4 w-4" /> Cari
                    </button>
                </form>

                {total === 0 && query && (
                    <div className="rounded-2xl bg-[#F5F0E2] p-6 text-sm text-[#4B5E50]">
                        Tidak ditemukan data yang cocok dengan "{query}". Coba kata kunci lain atau tanyakan ke Asisten Digital Desa Kamiri.
                    </div>
                )}

                {results.services?.length > 0 && (
                    <div>
                        <h2 className="mb-3 flex items-center gap-2 text-lg font-bold text-[#14532D]">
                            <FileText className="h-5 w-5" /> Layanan Publik
                        </h2>
                        <div className="grid gap-3 sm:grid-cols-2">
                            {results.services.map((s) => (
                                <Link key={s.id} href={`/layanan/ajukan?jenis=${s.slug}`} className="rounded-xl border p-4 hover:border-[#14532D]">
                                    <div className="font-bold text-[#14532D]">{s.name}</div>
                                    <div className="text-xs text-[#4B5E50]">{s.category} &bull; {s.official_fee}</div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}

                {results.news?.length > 0 && (
                    <div>
                        <h2 className="mb-3 flex items-center gap-2 text-lg font-bold text-[#14532D]">
                            <Newspaper className="h-5 w-5" /> Berita Desa
                        </h2>
                        <div className="grid gap-3 sm:grid-cols-2">
                            {results.news.map((n) => (
                                <Link key={n.id} href={`/berita/${n.slug}`} className="rounded-xl border p-4 hover:border-[#14532D]">
                                    <div className="font-bold text-[#14532D]">{n.title}</div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}

                {results.potentials?.length > 0 && (
                    <div>
                        <h2 className="mb-3 flex items-center gap-2 text-lg font-bold text-[#14532D]">
                            <Sprout className="h-5 w-5" /> Potensi Desa
                        </h2>
                        <div className="grid gap-3 sm:grid-cols-2">
                            {results.potentials.map((p) => (
                                <Link key={p.id} href="/potensi" className="rounded-xl border p-4 hover:border-[#14532D]">
                                    <div className="font-bold text-[#14532D]">{p.title}</div>
                                    <div className="text-xs text-[#4B5E50]">{p.summary}</div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}

                {results.umkms?.length > 0 && (
                    <div>
                        <h2 className="mb-3 flex items-center gap-2 text-lg font-bold text-[#14532D]">
                            <Store className="h-5 w-5" /> Direktori UMKM
                        </h2>
                        <div className="grid gap-3 sm:grid-cols-2">
                            {results.umkms.map((u) => (
                                <Link key={u.id} href="/potensi/umkm" className="rounded-xl border p-4 hover:border-[#14532D]">
                                    <div className="font-bold text-[#14532D]">{u.business_name}</div>
                                    <div className="text-xs text-[#4B5E50]">{u.category}</div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}
            </section>
        </MainLayout>
    );
}
