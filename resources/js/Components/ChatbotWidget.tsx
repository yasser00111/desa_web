import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { Bot, ExternalLink, MessageCircle, Send, X } from 'lucide-react';

interface ChatMsg {
    sender: 'user' | 'assistant';
    text: string;
    references?: { title: string; url: string; source?: string }[];
}

export default function ChatbotWidget() {
    const [open, setOpen] = useState(false);
    const [input, setInput] = useState('');
    const [loading, setLoading] = useState(false);
    const [sessionToken, setSessionToken] = useState<string>('');
    const [messages, setMessages] = useState<ChatMsg[]>([
        {
            sender: 'assistant',
            text: 'Halo! Saya Asisten Digital Desa Kamiri. Tanyakan seputar sejarah desa, syarat surat layanan publik, APBDes 2026, agenda, atau potensi Desa Kamiri.',
        },
    ]);

    const sendQuestion = async (questionText?: string) => {
        const text = (questionText ?? input).trim();
        if (!text || loading) return;

        setMessages((prev) => [...prev, { sender: 'user', text }]);
        if (!questionText) setInput('');
        setLoading(true);

        try {
            const csrf = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
            const res = await fetch('/asisten/tanya', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                },
                body: JSON.stringify({
                    message: text,
                    session_token: sessionToken || undefined,
                }),
            });

            if (!res.ok) throw new Error('Request failed');
            const data = await res.json();
            if (data.session_token) setSessionToken(data.session_token);
            setMessages((prev) => [
                ...prev,
                {
                    sender: 'assistant',
                    text: data.answer,
                    references: data.references,
                },
            ]);
        } catch {
            setMessages((prev) => [
                ...prev,
                {
                    sender: 'assistant',
                    text: 'Maaf, terjadi gangguan koneksi saat menghubungi Asisten Digital. Silakan coba lagi atau kunjungi halaman Kontak Desa.',
                },
            ]);
        } finally {
            setLoading(false);
        }
    };

    const quickPrompts = ['Syarat surat domisili', 'Transparansi APBDes 2026', 'Potensi desa', 'Agenda desa'];

    return (
        <div className="fixed bottom-5 right-5 z-50">
            {open && (
                <div className="mb-3 flex h-[470px] w-[350px] max-w-[calc(100vw-2rem)] flex-col overflow-hidden rounded-2xl border border-[#14532D]/20 bg-white shadow-2xl">
                    <div className="flex items-center justify-between bg-[#14532D] px-4 py-3 text-white">
                        <div className="flex items-center gap-2.5">
                            <div className="flex h-9 w-9 items-center justify-center rounded-full bg-[#D4A853] text-[#14532D]">
                                <Bot className="h-5 w-5" />
                            </div>
                            <div>
                                <div className="text-sm font-bold leading-tight">Asisten Digital Desa Kamiri</div>
                                <div className="text-[11px] text-[#DCFCE7]">Berbasis Data Resmi Desa</div>
                            </div>
                        </div>
                        <button
                            type="button"
                            onClick={() => setOpen(false)}
                            className="rounded-lg p-1 text-white/80 hover:bg-white/10 hover:text-white"
                            aria-label="Tutup asisten digital"
                        >
                            <X className="h-4 w-4" />
                        </button>
                    </div>

                    <div className="flex-1 space-y-3 overflow-y-auto bg-[#F5F0E2]/45 p-3.5 text-sm">
                        {messages.map((m, idx) => (
                            <div key={idx} className={`flex ${m.sender === 'user' ? 'justify-end' : 'justify-start'}`}>
                                <div
                                    className={`max-w-[85%] rounded-2xl px-3.5 py-2.5 whitespace-pre-line leading-relaxed ${
                                        m.sender === 'user'
                                            ? 'bg-[#14532D] text-white'
                                            : 'bg-white text-[#26352A] shadow-xs ring-1 ring-[#14532D]/10'
                                    }`}
                                >
                                    <div>{m.text}</div>
                                    {m.references && m.references.length > 0 && (
                                        <div className="mt-2 flex flex-wrap gap-1.5 border-t border-gray-100 pt-2">
                                            {m.references.map((ref, rIdx) => (
                                                <Link
                                                    key={rIdx}
                                                    href={ref.url}
                                                    className="inline-flex items-center gap-1 rounded-md bg-[#DCFCE7] px-2 py-0.5 text-[11px] font-semibold text-[#14532D] hover:bg-[#14532D] hover:text-white"
                                                >
                                                    {ref.title}
                                                    <ExternalLink className="h-2.5 w-2.5" />
                                                </Link>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            </div>
                        ))}
                        {loading && (
                            <div className="text-xs italic text-[#4B5E50]">Mencari data resmi Desa Kamiri...</div>
                        )}
                    </div>

                    <div className="flex flex-wrap gap-1.5 border-t border-gray-100 bg-white px-3 py-2">
                        {quickPrompts.map((q) => (
                            <button
                                key={q}
                                type="button"
                                onClick={() => sendQuestion(q)}
                                className="rounded-full bg-[#F5F0E2] px-2.5 py-1 text-[11px] font-medium text-[#14532D] hover:bg-[#DCFCE7]"
                            >
                                {q}
                            </button>
                        ))}
                    </div>

                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            sendQuestion();
                        }}
                        className="flex items-center gap-2 border-t border-gray-200 bg-white p-2.5"
                    >
                        <input
                            type="text"
                            value={input}
                            onChange={(e) => setInput(e.target.value)}
                            placeholder="Tulis pertanyaan Anda..."
                            className="flex-1 rounded-xl border border-gray-200 px-3 py-2 text-sm focus:border-[#14532D] focus:outline-none"
                        />
                        <button
                            type="submit"
                            disabled={loading}
                            className="flex h-9 w-9 items-center justify-center rounded-xl bg-[#14532D] text-white transition hover:bg-[#2E7D32] disabled:opacity-50"
                            aria-label="Kirim pesan"
                        >
                            <Send className="h-4 w-4" />
                        </button>
                    </form>
                </div>
            )}

            <button
                type="button"
                onClick={() => setOpen((v) => !v)}
                className="inline-flex items-center gap-2 rounded-full bg-[#14532D] px-4 py-3 text-sm font-semibold text-white shadow-xl ring-2 ring-[#D4A853] transition hover:bg-[#2E7D32]"
            >
                <MessageCircle className="h-5 w-5 text-[#D4A853]" />
                <span className="hidden sm:inline">Asisten Desa</span>
            </button>
        </div>
    );
}
