@extends('layouts.app')

@section('title', 'Verifikasi Laporan — ' . config('app.name', 'SEEKA'))

@php
    $statusOptions = [
        'all' => 'Semua Status',
        'open' => 'Menunggu',
        'resolved' => 'Diterima',
        'dismissed' => 'Ditolak',
    ];
@endphp

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Verifikasi Laporan</h1>

        <x-verifikasi-tabs active="banding" />

        @if ($errors->any())
            <x-alert type="error" class="mb-5">{{ $errors->first() }}</x-alert>
        @endif

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('admin.verifikasi.banding') }}" class="mb-5">
            <div class="flex flex-wrap items-stretch gap-3">
                <div class="flex h-11 min-w-[12rem] flex-1 items-stretch lg:h-[3.125rem]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul barang..."
                        class="w-full min-w-0 rounded-l-control border-[0.5px] border-r-0 border-line bg-white px-3.5 py-3 text-body outline-none transition hover:border-black/40 focus:border-primary" />

                    <button type="submit"
                        class="flex shrink-0 items-center justify-center gap-2 rounded-r-control bg-primary px-5 py-3 text-label text-white transition hover:bg-primary/90">
                        <x-icons.search class="h-5 w-5" />
                        <span class="hidden sm:inline">Cari</span>
                    </button>
                </div>

                <div class="relative flex h-11 shrink-0 items-stretch lg:h-[3.125rem]">
                    <select name="status" onchange="this.form.submit()"
                        class="h-full cursor-pointer appearance-none rounded-control bg-primary py-2.5 pl-4 pr-10 text-label text-white transition hover:bg-primary/90">
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" class="bg-white text-ink" @selected(request('status', 'open') == $value)>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                    <x-icons.chevron-right
                        class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 rotate-90 text-white" />
                </div>
            </div>
        </form>

        {{-- Status Filter Aktif & Jumlah Data --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 text-body-sm text-muted">
            <p>
                Menampilkan {{ $disputes->firstItem() ?? 0 }}–{{ $disputes->lastItem() ?? 0 }} dari {{ $disputes->total() }} banding
            </p>

            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.verifikasi.banding') }}" class="text-caption font-semibold text-primary transition hover:underline">
                    Reset Filter
                </a>
            @endif
        </div>

        {{-- Tabel Verifikasi Banding --}}
        <div class="overflow-x-auto rounded-control border-[0.5px] border-line bg-white">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-black/10 bg-black/[0.025]">
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Barang</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Pengaju Banding</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tanggal Banding</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Status</th>
                        <th scope="col" class="px-4 py-3 text-right text-label text-ink-soft whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse ($disputes as $dispute)
                        <tr class="transition hover:bg-black/[0.015]">
                            <td class="px-4 py-3.5">
                                <a href="{{ route('admin.verifikasi.banding.show', $dispute) }}"
                                    class="group flex min-w-[14rem] max-w-xs items-center gap-3.5">
                                    <div class="size-11 shrink-0 overflow-hidden rounded-control bg-black/5">
                                        @if ($dispute->claim->foundItem->images->isNotEmpty())
                                            <img src="{{ asset('storage/' . $dispute->claim->foundItem->images->first()->path) }}"
                                                alt="{{ $dispute->claim->foundItem->title }}" class="h-full w-full object-cover" />
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-muted">
                                                <x-icons.book class="h-5 w-5 opacity-40" />
                                            </div>
                                        @endif
                                    </div>

                                    <span class="truncate text-body font-semibold text-ink transition group-hover:text-primary">
                                        {{ $dispute->claim->foundItem->title }}
                                    </span>
                                </a>
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $dispute->claim->foundItem->category->name }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                <span class="font-medium text-ink">{{ $dispute->reportedBy->name }}</span>
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $dispute->created_at->locale('id')->translatedFormat('j M Y') }}
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                    'bg-open border-open text-surface' => $dispute->status === 'open',
                                    'bg-returned border-returned text-surface' => $dispute->status === 'resolved',
                                    'bg-primary border-primary text-surface' => $dispute->status === 'dismissed',
                                ])>
                                    {{ match ($dispute->status) {
                                        'resolved' => 'Diterima',
                                        'dismissed' => 'Ditolak',
                                        default => 'Menunggu',
                                    } }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.verifikasi.banding.show', $dispute) }}"
                                        class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                        title="{{ $dispute->status === 'open' ? 'Periksa Banding' : 'Lihat Detail Banding' }}"
                                        aria-label="{{ $dispute->status === 'open' ? 'Periksa Banding' : 'Lihat Detail Banding' }}">
                                        <x-icons.search class="h-5 w-5" />
                                    </a>

                                    @if ($dispute->status === 'open')
                                        @if ($dispute->reported_by !== auth()->id())
                                            <form method="POST" action="{{ route('admin.verifikasi.banding.terima', $dispute) }}"
                                                onsubmit="return confirm('Terima banding ini? Klaim terdahulu akan dicabut dan status barang kembali terbuka.')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-returned/10 hover:text-returned"
                                                    title="Terima Banding"
                                                    aria-label="Terima Banding">
                                                    <x-icons.check class="h-5 w-5" />
                                                </button>
                                            </form>

                                            <label for="tolak-toggle-{{ $dispute->dispute_id }}"
                                                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-control text-ink-soft transition hover:bg-primary/5 hover:text-primary"
                                                title="Tolak Banding"
                                                aria-label="Tolak Banding">
                                                <x-icons.trash class="h-5 w-5" />
                                            </label>
                                        @else
                                            <button type="button" disabled
                                                class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                                title="Anda tidak dapat memutuskan banding yang Anda ajukan sendiri"
                                                aria-label="Tidak dapat menerima banding sendiri">
                                                <x-icons.check class="h-5 w-5" />
                                            </button>

                                            <button type="button" disabled
                                                class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                                title="Anda tidak dapat memutuskan banding yang Anda ajukan sendiri"
                                                aria-label="Tidak dapat menolak banding sendiri">
                                                <x-icons.trash class="h-5 w-5" />
                                            </button>
                                        @endif
                                    @else
                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Banding yang sudah diputuskan tidak dapat diproses kembali"
                                            aria-label="Terima banding dinonaktifkan">
                                            <x-icons.check class="h-5 w-5" />
                                        </button>

                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Banding yang sudah diputuskan tidak dapat diproses kembali"
                                            aria-label="Tolak banding dinonaktifkan">
                                            <x-icons.trash class="h-5 w-5" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-body text-muted">
                                @if (request()->hasAny(['q', 'status']))
                                    Belum ada banding yang cocok dengan filter yang dipilih.
                                @else
                                    Belum ada banding yang masuk untuk diperiksa.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach ($disputes as $dispute)
            @if ($dispute->status === 'open' && $dispute->reported_by !== auth()->id())
                <div>
                    <input type="checkbox" id="tolak-toggle-{{ $dispute->dispute_id }}" class="peer sr-only" />
                    <div class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-[2px] peer-checked:flex">
                        <label for="tolak-toggle-{{ $dispute->dispute_id }}" class="absolute inset-0 cursor-pointer" aria-hidden="true"></label>
                        <div class="relative z-10 w-full max-w-md rounded-control border-[0.5px] border-line bg-white p-6 shadow-2xl">
                            <div class="flex items-center justify-between gap-3">
                                <h2 class="text-title font-display text-ink">Tolak Banding</h2>
                                <label for="tolak-toggle-{{ $dispute->dispute_id }}"
                                    class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-ink"
                                    aria-label="Tutup">
                                    <x-icons.close class="h-5 w-5" />
                                </label>
                            </div>
                            <p class="mt-1 text-body-sm text-muted">
                                Tolak banding untuk <span class="font-semibold text-ink">{{ $dispute->claim->foundItem->title }}</span> dari {{ $dispute->reportedBy->name }}.
                            </p>

                            <form method="POST" action="{{ route('admin.verifikasi.banding.tolak', $dispute) }}" class="mt-4 grid gap-4">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="resolution-note-{{ $dispute->dispute_id }}" class="block text-label text-ink-soft">Alasan Penolakan</label>
                                    <textarea id="resolution-note-{{ $dispute->dispute_id }}" name="resolution_note" rows="3" required minlength="10"
                                        placeholder="Tulis alasan penolakan minimal 10 karakter..."
                                        class="mt-1.5 w-full resize-none rounded-control border-[0.5px] border-line bg-white px-3.5 py-3 text-body text-ink outline-none transition placeholder:text-faint hover:border-black/40 focus:border-primary"></textarea>
                                </div>

                                <div class="flex items-center justify-end gap-3">
                                    <label for="tolak-toggle-{{ $dispute->dispute_id }}"
                                        class="cursor-pointer rounded-control border-[0.5px] border-line px-4 py-2 text-label text-ink transition hover:border-black/40">
                                        Batal
                                    </label>
                                    <button type="submit"
                                        class="rounded-control bg-primary px-4 py-2 text-label text-white transition hover:bg-primary/90">
                                        Tolak Banding
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Pagination --}}
        @if ($disputes->hasPages())
            <div class="mt-6">
                {{ $disputes->links('pagination.compact') }}
            </div>
        @endif
    </main>
@endsection
