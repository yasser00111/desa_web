<x-filament-panels::page>
    @php
        $report = $this->report;
        $statusLabels = [
            'belum_tersedia' => 'Belum Tersedia',
            'belum_lengkap' => 'Belum Lengkap',
            'lengkap' => 'Lengkap',
            'perlu_verifikasi' => 'Perlu Verifikasi',
        ];
        $statusColors = [
            'belum_tersedia' => '#b91c1c',
            'belum_lengkap' => '#b45309',
            'lengkap' => '#15803d',
            'perlu_verifikasi' => '#1d4ed8',
        ];
    @endphp

    <div style="display:flex;flex-direction:column;gap:1.5rem;">
        <div style="background:linear-gradient(135deg,#14532D,#2E7D32);color:#fff;border-radius:1rem;padding:1.75rem;">
            <p style="font-size:.8rem;letter-spacing:.08em;text-transform:uppercase;opacity:.85;margin:0 0 .4rem;">
                Dashboard Internal
            </p>
            <h2 style="font-size:1.6rem;font-weight:700;margin:0 0 .5rem;">
                Kesiapan Lomba Website Desa
            </h2>
            <p style="margin:0;max-width:60rem;line-height:1.6;opacity:.92;">{{ $report['disclaimer'] ?? '' }}</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
            <div style="background:#DCFCE7;border:1px solid #bbf7d0;border-radius:1rem;padding:1.25rem;">
                <p style="margin:0;font-size:.8rem;color:#166534;font-weight:600;text-transform:uppercase;">Total Kesiapan Internal</p>
                <p style="margin:.35rem 0 0;font-size:2.4rem;font-weight:800;color:#14532D;">
                    {{ number_format($report['total_readiness_percentage'] ?? 0, 1, ',', '.') }}%
                </p>
                <p style="margin:.25rem 0 0;color:#166534;font-size:.8rem;">Bukan nilai resmi juri.</p>
            </div>
            <div style="background:#F5F0E2;border:1px solid #eadfc4;border-radius:1rem;padding:1.25rem;">
                <p style="margin:0;font-size:.8rem;color:#7c5e1a;font-weight:600;text-transform:uppercase;">Pemeriksaan Terakhir</p>
                <p style="margin:.35rem 0 0;font-size:1.35rem;font-weight:700;color:#26352A;">
                    {{ $report['last_checked_at'] ?? '-' }}
                </p>
            </div>
            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:1rem;padding:1.25rem;">
                <p style="margin:0;font-size:.8rem;color:#4b5563;font-weight:600;text-transform:uppercase;">Indikator Kekurangan</p>
                <p style="margin:.35rem 0 0;font-size:2.4rem;font-weight:800;color:#b45309;">
                    {{ count($report['gaps'] ?? []) }}
                </p>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:1rem;">
            @foreach (($report['aspects'] ?? []) as $aspect)
                <section style="background:#fff;border:1px solid #e5e7eb;border-radius:1rem;padding:1.25rem;">
                    <header style="display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;justify-content:space-between;">
                        <div>
                            <h3 style="margin:0;font-size:1.05rem;font-weight:700;color:#14532D;">
                                {{ $aspect['code'] }}. {{ $aspect['name'] }}
                            </h3>
                            <p style="margin:.2rem 0 0;font-size:.82rem;color:#6b7280;">
                                Bobot {{ $aspect['weight_percentage'] }}% &middot; Kontribusi {{ $aspect['weighted_score'] }} poin
                            </p>
                        </div>
                        <strong style="font-size:1.35rem;color:#14532D;">
                            {{ number_format($aspect['completeness_percentage'], 1, ',', '.') }}%
                        </strong>
                    </header>

                    <div style="height:.6rem;background:#e5e7eb;border-radius:999px;margin:.85rem 0 1rem;overflow:hidden;">
                        <div style="height:100%;width:{{ min(100, $aspect['completeness_percentage']) }}%;background:linear-gradient(90deg,#2E7D32,#D4A853);"></div>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:.5rem;">
                        @foreach ($aspect['indicators'] as $indicator)
                            <div style="display:flex;gap:.75rem;align-items:flex-start;padding:.6rem .75rem;border-radius:.6rem;background:#f9fafb;">
                                <span style="flex:0 0 auto;font-size:.68rem;font-weight:700;padding:.2rem .5rem;border-radius:999px;color:#fff;background:{{ $statusColors[$indicator['status']] ?? '#4b5563' }};white-space:nowrap;">
                                    {{ $statusLabels[$indicator['status']] ?? $indicator['status'] }}
                                </span>
                                <div style="min-width:0;">
                                    <p style="margin:0;font-size:.88rem;font-weight:600;color:#26352A;">
                                        {{ $indicator['name'] }}
                                        @if ($indicator['requires_external_verification'])
                                            <span style="font-size:.68rem;color:#1d4ed8;font-weight:700;">(verifikasi eksternal)</span>
                                        @endif
                                    </p>
                                    @if (! empty($indicator['recommendation']))
                                        <p style="margin:.15rem 0 0;font-size:.78rem;color:#6b7280;">{{ $indicator['recommendation'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        @if (! empty($report['recommendations']))
            <section style="background:#fff;border:1px solid #e5e7eb;border-radius:1rem;padding:1.25rem;">
                <h3 style="margin:0 0 .75rem;font-size:1.05rem;font-weight:700;color:#14532D;">Rekomendasi Perbaikan</h3>
                <ul style="margin:0;padding-left:1.2rem;color:#374151;line-height:1.7;">
                    @foreach ($report['recommendations'] as $recommendation)
                        <li>{{ $recommendation }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-filament-panels::page>
