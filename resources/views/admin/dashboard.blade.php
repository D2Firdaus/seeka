@extends('layouts.app')

@section('title', 'Dashboard Admin — ' . config('app.name', 'SEEKA'))

@php
    $comparisons = $comparisons ?? [];

    $statCards = [
        ['key' => 'lost', 'label' => 'Laporan Kehilangan', 'value' => $stats['lost']],
        ['key' => 'found', 'label' => 'Laporan Penemuan', 'value' => $stats['found']],
        ['key' => 'claims_pending', 'label' => 'Klaim Menunggu', 'value' => $stats['claims_pending']],
        ['key' => 'disputes_open', 'label' => 'Banding Terbuka', 'value' => $stats['disputes_open']],
        ['key' => 'claims_approved', 'label' => 'Klaim Disetujui', 'value' => $stats['claims_approved']],
        ['key' => 'returned', 'label' => 'Barang Dikembalikan', 'value' => $stats['returned'] ?? 0],
    ];

    $deltaBadgeStyle = function (int $delta): array {
        if ($delta > 0) {
            return [
                'text' => '+' . $delta . '%',
                'badge' => 'bg-green-50 border-green-600/30 text-green-700',
                'circle' => 'bg-green-50 text-green-700',
                'direction' => 'up',
            ];
        }

        if ($delta < 0) {
            return [
                'text' => $delta . '%',
                'badge' => 'bg-primary/5 border-primary/25 text-primary',
                'circle' => 'bg-primary/10 text-primary',
                'direction' => 'down',
            ];
        }

        return [
            'text' => '0%',
            'badge' => 'bg-black/5 border-black/15 text-muted',
            'circle' => 'bg-black/5 text-muted',
            'direction' => 'flat',
        ];
    };

    $badgeClass = 'inline-flex shrink-0 items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold';

    $activityBadges = [
        'lost' => ['label' => 'Kehilangan', 'class' => 'bg-lost border-lost text-surface'],
        'found' => ['label' => 'Penemuan', 'class' => 'bg-found border-found text-surface'],
        'claim' => ['label' => 'Klaim', 'class' => 'bg-claimed border-claimed text-surface'],
        'dispute' => ['label' => 'Banding', 'class' => 'bg-open border-open text-surface'],
    ];

    $statusRows = [
        ['key' => 'open', 'label' => 'Terbuka', 'color' => 'bg-open'],
        ['key' => 'claimed', 'label' => 'Diklaim', 'color' => 'bg-claimed'],
        ['key' => 'returned', 'label' => 'Dikembalikan', 'color' => 'bg-returned'],
        ['key' => 'closed', 'label' => 'Ditutup', 'color' => 'bg-closed'],
    ];

    $trendCollection = collect($trend);
    $trendCount = max(1, $trendCollection->count());
    $latestMonth = $trendCollection->last() ?? ['label' => '-', 'full_label' => '-', 'count' => 0, 'lost' => 0, 'found' => 0];
    $prevMonth = $trendCollection->slice(-2, 1)->first() ?? ['count' => 0];
    $latestMonthCount = (int) ($latestMonth['count'] ?? 0);
    $prevMonthCount = (int) ($prevMonth['count'] ?? 0);
    $monthDelta = $prevMonthCount === 0
        ? ($latestMonthCount > 0 ? 100 : 0)
        : (int) round((($latestMonthCount - $prevMonthCount) / $prevMonthCount) * 100);
    $monthDeltaStyle = $deltaBadgeStyle($monthDelta);

    $barRawMax = max(1, (int) ($trendCollection->max('count') ?? 0));
    $barAxisMax = max(3, (int) (ceil($barRawMax / 3) * 3));
    $barTicks = [$barAxisMax, (int) ($barAxisMax * 2 / 3), (int) ($barAxisMax / 3), 0];

    $lineRawMax = max(1, (int) $trendCollection->max('lost'), (int) $trendCollection->max('found'));
    $lineAxisMax = max(3, (int) (ceil($lineRawMax / 3) * 3));
    $lineTicks = [$lineAxisMax, (int) ($lineAxisMax * 2 / 3), (int) ($lineAxisMax / 3), 0];

    $svgWidth = 480;
    $svgHeight = 176;
    $padX = 24;
    $padTop = 16;
    $padBottom = 16;
    $plotWidth = $svgWidth - ($padX * 2);
    $plotHeight = $svgHeight - $padTop - $padBottom;

    $buildPoints = function (string $key) use ($trendCollection, $trendCount, $padX, $padTop, $plotWidth, $plotHeight, $lineAxisMax): array {
        return $trendCollection->values()->map(function (array $item, int $index) use ($key, $trendCount, $padX, $padTop, $plotWidth, $plotHeight, $lineAxisMax): array {
            $x = $trendCount > 1
                ? $padX + ($index / ($trendCount - 1)) * $plotWidth
                : $padX + ($plotWidth / 2);
            $val = (int) ($item[$key] ?? 0);
            $y = $padTop + $plotHeight - (($val / $lineAxisMax) * $plotHeight);

            return [
                'x' => round($x, 1),
                'y' => round($y, 1),
                'val' => $val,
                'label' => $item['label'] ?? '',
                'full_label' => $item['full_label'] ?? ($item['label'] ?? ''),
            ];
        })->all();
    };

    $sharpPath = function (array $points): string {
        if ($points === []) {
            return '';
        }

        $d = 'M ' . $points[0]['x'] . ' ' . $points[0]['y'];
        for ($i = 1, $len = count($points); $i < $len; $i++) {
            $curr = $points[$i];
            $d .= " L {$curr['x']} {$curr['y']}";
        }

        return $d;
    };

    $lostPoints = $buildPoints('lost');
    $foundPoints = $buildPoints('found');
    $lostPath = $sharpPath($lostPoints);
    $foundPath = $sharpPath($foundPoints);

    $lostAreaPath = $lostPath !== ''
        ? $lostPath . ' L ' . $lostPoints[count($lostPoints) - 1]['x'] . ' ' . ($padTop + $plotHeight) . ' L ' . $lostPoints[0]['x'] . ' ' . ($padTop + $plotHeight) . ' Z'
        : '';
    $foundAreaPath = $foundPath !== ''
        ? $foundPath . ' L ' . $foundPoints[count($foundPoints) - 1]['x'] . ' ' . ($padTop + $plotHeight) . ' L ' . $foundPoints[0]['x'] . ' ' . ($padTop + $plotHeight) . ' Z'
        : '';

    $lostDeltaStyle = $deltaBadgeStyle((int) ($comparisons['lost']['delta'] ?? 0));
    $foundDeltaStyle = $deltaBadgeStyle((int) ($comparisons['found']['delta'] ?? 0));

    $totalStatuses = max(1, (int) $statusCounts->sum());
@endphp

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Dashboard Admin</h1>

        {{-- Kartu Statistik --}}
        <section class="mt-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($statCards as $card)
                    @php
                        $delta = (int) ($comparisons[$card['key']]['delta'] ?? 0);
                        $style = $deltaBadgeStyle($delta);
                    @endphp
                    <div class="rounded-control border-[0.5px] border-line bg-white p-5 shadow-2xs transition hover:border-black/40">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-body-sm text-muted">{{ $card['label'] }}</p>
                            <span class="inline-flex shrink-0 items-center rounded-control border-[0.5px] px-2 py-0.5 text-caption font-semibold tabular-nums {{ $style['badge'] }}">
                                {{ $style['text'] }}
                            </span>
                        </div>

                        <div class="mt-3 flex items-center gap-2.5">
                            <p class="text-headline font-display text-ink tabular-nums">
                                {{ number_format((int) $card['value'], 0, ',', '.') }}
                            </p>
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full {{ $style['circle'] }}" aria-hidden="true">
                                @if ($style['direction'] === 'up')
                                    <svg class="h-3 w-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 12.5V3.5M4 7.5L8 3.5l4 4" />
                                    </svg>
                                @elseif ($style['direction'] === 'down')
                                    <svg class="h-3 w-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 3.5v9M4 8.5l4 4 4-4" />
                                    </svg>
                                @else
                                    <svg class="h-3 w-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                        <path d="M4.5 8h7" />
                                    </svg>
                                @endif
                            </span>
                        </div>

                        <p class="mt-2 text-caption text-muted">Dibanding 30 hari sebelumnya</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Tren Laporan (2 Grafik Utama + Distribusi Status) --}}
        <section class="mt-8">
            <h2 class="text-title font-display">Tren Laporan</h2>

            <div class="mt-4 grid grid-cols-1 gap-6 lg:grid-cols-2">
                {{-- Grafik Batang: Laporan per Bulan --}}
                <div class="rounded-control border-[0.5px] border-line bg-white p-5 shadow-2xs" data-bar-chart>
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="text-subtitle font-display">Laporan per Bulan</h3>
                            <p class="mt-0.5 text-caption text-muted">{{ $trendRange ?? 'Enam bulan terakhir' }}</p>
                        </div>

                        <div class="text-right">
                            <p class="text-caption text-muted">Bulan Ini</p>
                            <div class="mt-0.5 flex items-center justify-end gap-2">
                                <span class="text-headline font-display text-ink tabular-nums">{{ $latestMonthCount }}</span>
                                <span class="inline-flex items-center rounded-control border-[0.5px] px-2 py-0.5 text-caption font-semibold tabular-nums {{ $monthDeltaStyle['badge'] }}">
                                    {{ $monthDeltaStyle['text'] }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="relative mt-6 flex gap-3">
                        {{-- Sumbu Y --}}
                        <div class="flex h-44 flex-col justify-between pb-7 text-right text-caption text-muted tabular-nums">
                            @foreach ($barTicks as $tick)
                                <span>{{ $tick }}</span>
                            @endforeach
                        </div>

                        {{-- Area Batang --}}
                        <div class="relative flex-1">
                            {{-- Garis Grid Horizontal --}}
                            <div class="pointer-events-none absolute inset-x-0 top-1.5 bottom-7 flex flex-col justify-between" aria-hidden="true">
                                @foreach ($barTicks as $tick)
                                    <div class="w-full border-b border-dashed border-black/10"></div>
                                @endforeach
                            </div>

                            {{-- Tooltip Interaktif --}}
                            <div
                                data-bar-tooltip
                                class="pointer-events-none absolute -top-2 z-10 -translate-x-1/2 rounded-control border-[0.5px] border-line bg-white px-3 py-1.5 shadow-md transition-all duration-150 opacity-0"
                            >
                                <p data-bar-tooltip-title class="whitespace-nowrap text-caption text-muted"></p>
                                <p data-bar-tooltip-value class="whitespace-nowrap text-label text-ink tabular-nums"></p>
                            </div>

                            {{-- Kolom Batang --}}
                            <div class="relative flex h-44 items-end gap-3 pt-4">
                                @foreach ($trend as $index => $month)
                                    @php
                                        $heightPct = $barAxisMax > 0 ? round(($month['count'] / $barAxisMax) * 100, 1) : 0;
                                        $isLast = $index === count($trend) - 1;
                                    @endphp
                                    <button
                                        type="button"
                                        data-bar-col
                                        data-full-label="{{ $month['full_label'] ?? $month['label'] }}"
                                        data-count="{{ $month['count'] }}"
                                        class="group flex h-full flex-1 cursor-pointer flex-col items-center justify-end gap-2 focus:outline-none"
                                    >
                                        <span class="flex w-full flex-1 items-end justify-center px-1.5">
                                            <span
                                                data-bar-fill
                                                class="block w-full max-w-6 transition-colors duration-150 {{ $isLast ? 'bg-primary' : 'bg-black/15' }}"
                                                style="height: {{ $heightPct }}%; min-height: 4px;"
                                            ></span>
                                        </span>
                                        <span
                                            data-bar-label
                                            class="rounded-control px-2 py-0.5 text-caption transition-colors duration-150 {{ $isLast ? 'bg-ink font-semibold text-surface' : 'text-muted' }}"
                                        >
                                            {{ $month['label'] }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Grafik Garis: Kehilangan vs Penemuan --}}
                <div class="rounded-control border-[0.5px] border-line bg-white p-5 shadow-2xs" data-line-chart>
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="text-subtitle font-display">Kehilangan vs Penemuan</h3>
                            <p class="mt-0.5 text-caption text-muted">{{ $trendRange ?? 'Enam bulan terakhir' }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-5">
                            <div>
                                <div class="flex items-center gap-1.5 text-caption text-muted">
                                    <span class="inline-block h-2 w-2 rounded-full bg-lost"></span>
                                    <span>Kehilangan</span>
                                </div>
                                <div class="mt-0.5 flex items-center gap-1.5">
                                    <span class="text-headline font-display text-ink tabular-nums">{{ $stats['lost'] }}</span>
                                    <span class="inline-flex items-center rounded-control border-[0.5px] px-1.5 py-0.5 text-caption font-semibold tabular-nums {{ $lostDeltaStyle['badge'] }}">
                                        {{ $lostDeltaStyle['text'] }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center gap-1.5 text-caption text-muted">
                                    <span class="inline-block h-2 w-2 rounded-full bg-found"></span>
                                    <span>Penemuan</span>
                                </div>
                                <div class="mt-0.5 flex items-center gap-1.5">
                                    <span class="text-headline font-display text-ink tabular-nums">{{ $stats['found'] }}</span>
                                    <span class="inline-flex items-center rounded-control border-[0.5px] px-1.5 py-0.5 text-caption font-semibold tabular-nums {{ $foundDeltaStyle['badge'] }}">
                                        {{ $foundDeltaStyle['text'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative mt-6 flex gap-3">
                        {{-- Sumbu Y --}}
                        <div class="flex h-44 flex-col justify-between pb-7 text-right text-caption text-muted tabular-nums">
                            @foreach ($lineTicks as $tick)
                                <span>{{ $tick }}</span>
                            @endforeach
                        </div>

                        {{-- Area SVG + Label Sumbu X --}}
                        <div class="relative flex-1">
                            {{-- Tooltip Interaktif --}}
                            <div
                                data-line-tooltip
                                class="pointer-events-none absolute -top-2 z-10 -translate-x-1/2 rounded-control border-[0.5px] border-line bg-white px-3 py-1.5 shadow-md transition-all duration-150 opacity-0"
                            >
                                <p data-line-tooltip-title class="whitespace-nowrap text-caption text-muted"></p>
                                <div class="mt-0.5 flex items-center gap-3 whitespace-nowrap text-caption font-semibold text-ink tabular-nums">
                                    <span class="inline-flex items-center gap-1">
                                        <span class="inline-block h-2 w-2 rounded-full bg-lost"></span>
                                        <span data-line-tooltip-lost>0</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="inline-block h-2 w-2 rounded-full bg-found"></span>
                                        <span data-line-tooltip-found>0</span>
                                    </span>
                                </div>
                            </div>

                            <div class="relative h-[9.25rem]">
                                <svg
                                    viewBox="0 0 {{ $svgWidth }} {{ $svgHeight }}"
                                    preserveAspectRatio="none"
                                    class="h-full w-full overflow-visible"
                                    aria-label="Grafik garis laporan kehilangan dan penemuan"
                                >
                                    <defs>
                                        <linearGradient id="seekaFoundGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#1E6B3A" stop-opacity="0.14" />
                                            <stop offset="100%" stop-color="#1E6B3A" stop-opacity="0" />
                                        </linearGradient>
                                        <linearGradient id="seekaLostGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#921300" stop-opacity="0.12" />
                                            <stop offset="100%" stop-color="#921300" stop-opacity="0" />
                                        </linearGradient>
                                    </defs>

                                    {{-- Garis Grid Horizontal --}}
                                    @foreach ([0, 1, 2, 3] as $step)
                                        @php
                                            $gridY = round($padTop + ($step / 3) * $plotHeight, 1);
                                        @endphp
                                        <line
                                            x1="0"
                                            y1="{{ $gridY }}"
                                            x2="{{ $svgWidth }}"
                                            y2="{{ $gridY }}"
                                            stroke="#000000"
                                            stroke-opacity="0.08"
                                            stroke-dasharray="4 4"
                                        />
                                    @endforeach

                                    {{-- Area lembut di bawah kurva --}}
                                    @if ($foundAreaPath !== '')
                                        <path d="{{ $foundAreaPath }}" fill="url(#seekaFoundGrad)" />
                                    @endif
                                    @if ($lostAreaPath !== '')
                                        <path d="{{ $lostAreaPath }}" fill="url(#seekaLostGrad)" />
                                    @endif

                                    {{-- Garis Vertikal Panduan Hover --}}
                                    <line
                                        data-line-guide
                                        x1="{{ $lostPoints[count($lostPoints) - 1]['x'] ?? 0 }}"
                                        y1="{{ $padTop }}"
                                        x2="{{ $lostPoints[count($lostPoints) - 1]['x'] ?? 0 }}"
                                        y2="{{ $padTop + $plotHeight }}"
                                        stroke="#141414"
                                        stroke-opacity="0.2"
                                        stroke-width="1"
                                    />

                                    {{-- Garis Penemuan & Kehilangan --}}
                                    @if ($foundPath !== '')
                                        <path d="{{ $foundPath }}" fill="none" stroke="#1E6B3A" stroke-width="2" stroke-linejoin="miter" vector-effect="non-scaling-stroke" />
                                    @endif
                                    @if ($lostPath !== '')
                                        <path d="{{ $lostPath }}" fill="none" stroke="#921300" stroke-width="2" stroke-linejoin="miter" vector-effect="non-scaling-stroke" />
                                    @endif

                                    {{-- Titik Aktif --}}
                                    <circle
                                        data-line-dot-found
                                        cx="{{ $foundPoints[count($foundPoints) - 1]['x'] ?? 0 }}"
                                        cy="{{ $foundPoints[count($foundPoints) - 1]['y'] ?? 0 }}"
                                        r="4.5"
                                        fill="#1E6B3A"
                                        stroke="#FFFFFF"
                                        stroke-width="2"
                                    />
                                    <circle
                                        data-line-dot-lost
                                        cx="{{ $lostPoints[count($lostPoints) - 1]['x'] ?? 0 }}"
                                        cy="{{ $lostPoints[count($lostPoints) - 1]['y'] ?? 0 }}"
                                        r="4.5"
                                        fill="#921300"
                                        stroke="#FFFFFF"
                                        stroke-width="2"
                                    />
                                </svg>

                                {{-- Zona Interaksi Hover per Bulan --}}
                                <div class="absolute inset-0 flex">
                                    @foreach ($trend as $index => $month)
                                        <button
                                            type="button"
                                            data-line-hit
                                            data-x="{{ $lostPoints[$index]['x'] ?? 0 }}"
                                            data-y-lost="{{ $lostPoints[$index]['y'] ?? 0 }}"
                                            data-y-found="{{ $foundPoints[$index]['y'] ?? 0 }}"
                                            data-lost="{{ $month['lost'] ?? 0 }}"
                                            data-found="{{ $month['found'] ?? 0 }}"
                                            data-full-label="{{ $month['full_label'] ?? $month['label'] }}"
                                            aria-label="{{ ($month['full_label'] ?? $month['label']) . ': Kehilangan ' . ($month['lost'] ?? 0) . ', Penemuan ' . ($month['found'] ?? 0) }}"
                                            class="h-full flex-1 cursor-pointer bg-transparent focus:outline-none"
                                        ></button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Label Sumbu X --}}
                            <div class="mt-2 flex items-center justify-between gap-2">
                                @foreach ($trend as $index => $month)
                                    @php $isLast = $index === count($trend) - 1; @endphp
                                    <span
                                        data-line-label
                                        class="rounded-control px-2 py-0.5 text-center text-caption transition-colors duration-150 {{ $isLast ? 'bg-ink font-semibold text-surface' : 'text-muted' }}"
                                    >
                                        {{ $month['label'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Laporan per Status --}}
            <div class="mt-6 rounded-control border-[0.5px] border-line bg-white p-5 shadow-2xs">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h3 class="text-subtitle font-display">Laporan per Status</h3>
                    <p class="text-caption text-muted">Distribusi seluruh laporan</p>
                </div>

                <ul class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($statusRows as $row)
                        @php
                            $count = (int) ($statusCounts[$row['key']] ?? 0);
                            $percent = (int) round($count / $totalStatuses * 100);
                        @endphp
                        <li>
                            <div class="flex items-center justify-between gap-3 text-body-sm">
                                <span class="text-ink-soft">{{ $row['label'] }}</span>
                                <span class="font-semibold text-ink tabular-nums">{{ $count }} <span class="font-normal text-muted">({{ $percent }}%)</span></span>
                            </div>
                            <div class="mt-2 h-2 rounded-control bg-black/5">
                                <div class="h-full rounded-control {{ $row['color'] }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Hal yang Menunggu Tindakan --}}
        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
            <section>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-title font-display">Klaim Menunggu</h2>

                    <a href="{{ route('admin.verifikasi.klaim') }}" class="shrink-0 text-label text-primary transition hover:underline">Lihat semua</a>
                </div>

                <ul class="mt-4 divide-y divide-black/10 rounded-control border-[0.5px] border-line bg-white shadow-2xs">
                    @forelse ($pendingClaims as $claim)
                        <li class="flex items-center gap-4 p-4">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-body font-semibold text-ink">
                                    {{ $claim->foundItem?->title ?? 'Barang temuan' }}
                                </p>
                                <p class="truncate text-body-sm text-muted">
                                    {{ $claim->claimant?->name ?? 'Pengguna' }} ·
                                    {{ $claim->created_at->locale('id')->translatedFormat('j F Y') }}
                                </p>
                            </div>

                            <span class="{{ $badgeClass }} bg-open border-open text-surface">Menunggu Verifikasi</span>
                        </li>
                    @empty
                        <li class="p-4 text-body-sm text-muted">Belum ada klaim yang menunggu verifikasi.</li>
                    @endforelse
                </ul>
            </section>

            <section>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-title font-display">Banding Terbuka</h2>

                    <a href="{{ route('admin.verifikasi.banding') }}" class="shrink-0 text-label text-primary transition hover:underline">Lihat semua</a>
                </div>

                <ul class="mt-4 divide-y divide-black/10 rounded-control border-[0.5px] border-line bg-white shadow-2xs">
                    @forelse ($openDisputes as $dispute)
                        <li class="flex items-center gap-4 p-4">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-body font-semibold text-ink">
                                    {{ $dispute->claim?->foundItem?->title ?? 'Barang temuan' }}
                                </p>
                                <p class="truncate text-body-sm text-muted">
                                    {{ $dispute->reportedBy?->name ?? 'Pengguna' }} ·
                                    {{ $dispute->created_at->locale('id')->translatedFormat('j F Y') }}
                                </p>
                            </div>

                            <span class="{{ $badgeClass }} bg-open border-open text-surface">Terbuka</span>
                        </li>
                    @empty
                        <li class="p-4 text-body-sm text-muted">Belum ada banding yang terbuka.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        {{-- Aktivitas Terbaru --}}
        <section class="mt-8">
            <h2 class="text-title font-display">Aktivitas Terbaru</h2>

            <ul class="mt-4 divide-y divide-black/10 rounded-control border-[0.5px] border-line bg-white shadow-2xs">
                @forelse ($activities as $activity)
                    <li class="flex items-center gap-4 p-4">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-body font-semibold text-ink">{{ $activity['title'] }}</p>
                            <p class="truncate text-body-sm text-muted">
                                {{ $activity['subtitle'] }} ·
                                {{ $activity['at']->locale('id')->translatedFormat('j F Y') }}
                            </p>
                        </div>

                        <span class="{{ $badgeClass }} {{ $activityBadges[$activity['type']]['class'] }}">
                            {{ $activityBadges[$activity['type']]['label'] }}
                        </span>
                    </li>
                @empty
                    <li class="p-4 text-body-sm text-muted">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </section>
    </main>
@endsection
