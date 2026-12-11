import { Camera } from 'lucide-react';

export function KamiriEmblem({ className = 'w-11 h-11' }: { className?: string }) {
    return (
        <svg viewBox="0 0 64 64" className={className} fill="none" aria-label="Lambang Pemerintah Desa Kamiri">
            <path
                d="M32 4L56 14V31C56 45.5 45.6 56.8 32 60C18.4 56.8 8 45.5 8 31V14L32 4Z"
                fill="#14532D"
                stroke="#D4A853"
                strokeWidth="2.5"
            />
            <path
                d="M32 10L50 17.8V31C50 42.1 42 50.8 32 53.6C22 50.8 14 42.1 14 31V17.8L32 10Z"
                stroke="#D4A853"
                strokeWidth="1"
                strokeOpacity="0.6"
            />
            {/* Siluet Atap Rumah Bugis / Bola Soba */}
            <path d="M20 31L32 20L44 31H20Z" fill="#D4A853" />
            <rect x="23" y="31" width="18" height="10" rx="1" fill="#F5F0E2" />
            {/* Butir Padi & Kemakmuran */}
            <path d="M18 44C23 47 28 48 32 48C36 48 41 47 46 44" stroke="#DCFCE7" strokeWidth="2.2" strokeLinecap="round" />
            <circle cx="32" cy="15.5" r="2" fill="#DCFCE7" />
        </svg>
    );
}

export function BugisDivider() {
    return (
        <div className="flex items-center justify-center gap-3 my-2" aria-hidden="true">
            <span className="h-[1px] w-12 bg-[#D4A853]/60" />
            <svg width="24" height="16" viewBox="0 0 24 16" fill="none">
                <path d="M12 1L22 8L12 15L2 8L12 1Z" stroke="#D4A853" strokeWidth="1.5" fill="#14532D" fillOpacity="0.12" />
                <circle cx="12" cy="8" r="2.2" fill="#D4A853" />
            </svg>
            <span className="h-[1px] w-12 bg-[#D4A853]/60" />
        </div>
    );
}

export function DemoBadge({ isDemo, label = 'DEMO' }: { isDemo?: boolean; label?: string }) {
    if (!isDemo) return null;
    return (
        <span className="inline-flex items-center rounded-full border border-[#D4A853]/50 bg-[#F5F0E2] px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-[#785914]">
            {label}
        </span>
    );
}

export function OfficialImage({
    src,
    alt,
    placeholderLabel = 'Menunggu Foto Resmi Desa Kamiri',
    className = 'h-48 w-full object-cover',
}: {
    src?: string | null;
    alt: string;
    placeholderLabel?: string;
    className?: string;
}) {
    if (src) {
        return <img src={`/storage/${src}`} alt={alt} loading="lazy" className={className} />;
    }

    return (
        <div
            className={`relative flex flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-[#14532D] via-[#1B6638] to-[#2E7D32] text-white ${className}`}
            role="img"
            aria-label={alt}
        >
            <div className="bugis-pattern absolute inset-0 opacity-40" />
            <div className="relative z-10 flex flex-col items-center px-4 text-center">
                <div className="mb-2 rounded-full bg-white/15 p-2.5 ring-1 ring-[#D4A853]/50">
                    <Camera className="h-5 w-5 text-[#F5F0E2]" />
                </div>
                <span className="text-xs font-semibold tracking-wide text-[#F5F0E2]">{placeholderLabel}</span>
                <span className="mt-0.5 text-[11px] text-[#DCFCE7]/85">Unggah dokumentasi asli Desa Kamiri via Admin</span>
            </div>
        </div>
    );
}
