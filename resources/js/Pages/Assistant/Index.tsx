import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { Bot, ExternalLink, HelpCircle, Send } from 'lucide-react';
import MainLayout from '@/Layouts/MainLayout';

interface Message {
    sender: 'user' | 'assistant';
    text: string;
    references?: { title: string; url: string; source?: string }[];
}

export default function AssistantPage({ faqs }: { faqs: any[] }) {
    const [input, setInput] = useState('');
    const [loading, setLoading] = useState(false);
    const [sessionToken, setSessionToken] = useState('');
    const [messages, setMessages] = useState<Message[]>([
        {
            sender: 'assistant',
            text: 'Selamat datang di Asisten Digital Desa Kamiri. Saya hanya menjawab berdasarkan database dan dokumen resmi Pemerintah Desa Kamiri. Apa yang ingin Anda ketahui hari ini?',
        },
    ]);

    const askQuestion = async (textOverride?: string) => {
        const text = (textOverride ?? input).trim();
        if (!text || loading) return;

        setMessages((prev) => [...prev, { sender: 'user', text }]);
        if (!textOverride) setInput('');
        setLoading(true);

        try {
            const res = await fetch('/asisten/tanya', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ message: text, session_token: sessionToken || undefined }),
            });
            const data = await res.json();
            if (data.session_token) setSessionToken(data.session_token);
            setMessages((prev) => [...prev, { sender: 'assistant', text: data.answer, references: data.references }]);
        } catch {
            setMessages((prev) => [
                ...prev,
                { sender: 'assistant', text: 'Maaf, terjadi gangguan saat memproses pertanyaan Anda.' },
            ]);
        } finally {
            setLoading(false);
        }
    };

    return (
        <MainLayout title="Asisten Digital Desa Kamiri">
            <section className="bg-[#14532D] py-12 text-white">
                <div className="mx-auto max-w-6xl px-4 sm:px-6">
                    <span className="text-xs font-bold uppercase tracking-widest text-[#D4A853]">Inovasi Layanan Digital</span>
                    <h1 className="mt-1 flex items-center gap-3 font-display text-3xl font-bold sm:text-4xl">
                        <Bot className="h-8 w-8 text-[#D4A853]" /> ASISTEN DIGITAL DESA KAMIRI
                    </h1>
                </div>
            </section>

            <section className="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div className="grid gap-8 lg:grid-cols-12">
                    <div className="lg:col-span-8 flex h-[540px] flex-col overflow-hidden rounded-3xl border border-[#14532D]/15 bg-white shadow-sm">
                        <div className="flex-1 space-y-4 overflow-y-auto bg-[#F5F0E2]/45 p-5">
                            {messages.map((m, idx) => (
                                <div key={idx} className={`flex ${m.sender === 'user' ? 'justify-end' : 'justify-start'}`}>
                                    <div
                                        className={`max-w-[85%] rounded-2xl px-4 py-3 text-sm whitespace-pre-line leading-relaxed ${
                                            m.sender === 'user'
                                                ? 'bg-[#14532D] text-white'
                                                : 'bg-white text-[#26352A] shadow-xs ring-1 ring-[#14532D]/10'
                                        }`}
                                    >
                                        {m.text}
                                        {m.references && m.references.length > 0 && (
                                            <div className="mt-2.5 flex flex-wrap gap-2 border-t pt-2">
                                                {m.references.map((r, i) => (
                                                    <Link
                                                        key={i}
                                                        href={r.url}
                                                        className="inline-flex items-center gap-1 rounded-lg bg-[#DCFCE7] px-2.5 py-1 text-xs font-bold text-[#14532D]"
                                                    >
                                                        {r.title} <ExternalLink className="h-3 w-3" />
                                                    </Link>
                                                ))}
                                            </div>
                                        )}
                                    </div>
                                </div>
                            ))}
                            {loading && <div className="text-xs italic text-[#4B5E50]">Mengambil data resmi Desa Kamiri...</div>}
                        </div>

                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                askQuestion();
                            }}
                            className="flex gap-2 border-t bg-white p-3.5"
                        >
                            <input
                                type="text"
                                value={input}
                                onChange={(e) => setInput(e.target.value)}
                                placeholder="Tanyakan sejarah, layanan surat, APBDes, berita, agenda, atau potensi desa..."
                                className="flex-1 rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-[#14532D] focus:outline-none"
                            />
                            <button
                                type="submit"
                                disabled={loading}
                                className="inline-flex items-center gap-1.5 rounded-xl bg-[#14532D] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#2E7D32]"
                            >
                                <Send className="h-4 w-4" /> Kirim
                            </button>
                        </form>
                    </div>

                    <div className="lg:col-span-4 space-y-4">
                        <div className="rounded-3xl border border-[#14532D]/15 bg-[#F5F0E2] p-6">
                            <h2 className="flex items-center gap-2 font-display text-lg font-bold text-[#14532D]">
                                <HelpCircle className="h-5 w-5 text-[#2E7D32]" /> Pertanyaan Sering Diajukan
                            </h2>
                            <div className="mt-4 space-y-3">
                                {faqs.map((f) => (
                                    <button
                                        key={f.id}
                                        type="button"
                                        onClick={() => askQuestion(f.question)}
                                        className="w-full rounded-xl bg-white p-3.5 text-left text-xs font-semibold text-[#14532D] shadow-xs hover:bg-[#DCFCE7]"
                                    >
                                        {f.question}
                                    </button>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </MainLayout>
    );
}
