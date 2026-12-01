@extends('layouts.app')

@section('title', 'Laporan Saya — ' . config('app.name', 'SEEKA'))

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Laporan Saya</h1>

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('laporan.saya') }}" class="mt-6 mb-5">
            <div class="flex flex-wrap items-stretch gap-3">
                <div class="flex h-11 min-w-[12rem] flex-1 items-stretch lg:h-[3.125rem]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul laporan..."
                        class="w-full min-w-0 rounded-l-control border-[0.5px] border-r-0 border-line bg-white px-3.5 py-3 text-body outline-none transition hover:border-black/40 focus:border-primary" />

                    <button type="submit"
                        class="flex shrink-0 items-center justify-center gap-2 rounded-r-control bg-primary px-5 py-3 text-label text-white transition hover:bg-primary/90">
                        <x-icons.search class="h-5 w-5" />
                        <span class="hidden sm:inline">Cari</span>
                    </button>
                </div>

                <label for="filter-modal-toggle"
                    class="flex h-11 cursor-pointer items-center gap-2 rounded-control bg-primary px-4 text-label text-white transition hover:bg-primary/90 lg:h-[3.125rem]">
                    Filter
                    <x-icons.filter class="h-5 w-5" />
                </label>
            </div>

            <x-filter-modal :categories="$categories" :locations="$locations" :showType="true" :includeClosed="true" />
        </form>

        {{-- Status Filter Aktif & Jumlah Data --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 text-body-sm text-muted">
            <p>
                Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} laporan
            </p>

            @if (request()->hasAny(['q', 'type', 'category', 'location', 'date_from', 'date_to', 'status']))
                <a href="{{ route('laporan.saya') }}"
                    class="text-caption font-semibold text-primary transition hover:underline">
                    Reset Filter
                </a>
            @endif
        </div>

        {{-- Tabel Laporan Saya --}}
        <div class="overflow-x-auto rounded-control border-[0.5px] border-line bg-white">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-black/10 bg-black/[0.025]">
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Barang</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Lokasi</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tanggal</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tipe</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Status</th>
                        <th scope="col" class="px-4 py-3 text-right text-label text-ink-soft whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse ($items as $item)
                        @php
                            $toggleId = 'detail-toggle-' . $item->item_id;
                        @endphp
                        <tr class="transition hover:bg-black/[0.015]">
                            <td class="px-4 py-3.5">
                                <label for="{{ $toggleId }}" class="group flex min-w-[14rem] max-w-xs cursor-pointer items-center gap-3.5">
                                    <div class="size-11 shrink-0 overflow-hidden rounded-control bg-black/5">
                                        @if ($item->images->isNotEmpty())
                                            <img src="{{ asset('storage/' . $item->images->first()->path) }}"
                                                alt="{{ $item->title }}" class="h-full w-full object-cover" />
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-muted">
                                                <x-icons.book class="h-5 w-5 opacity-40" />
                                            </div>
                                        @endif
                                    </div>

                                    <span class="truncate text-body font-semibold text-ink transition group-hover:text-primary">
                                        {{ $item->title }}
                                    </span>
                                </label>
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $item->category->name }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $item->location->name }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $item->date_event->locale('id')->translatedFormat('j M Y') }}
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                    'bg-lost border-lost text-surface' => $item->type === 'lost',
                                    'bg-found border-found text-surface' => $item->type === 'found',
                                ])>
                                    {{ $item->type === 'lost' ? 'Kehilangan' : 'Penemuan' }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                    'bg-open border-open text-surface' => $item->status === 'open',
                                    'bg-claimed border-claimed text-surface' => $item->status === 'claimed',
                                    'bg-returned border-returned text-surface' => $item->status === 'returned',
                                    'bg-closed border-closed text-surface' => $item->status === 'closed',
                                ])>
                                    {{ match ($item->status) {
                                        'claimed' => 'Diklaim',
                                        'returned' => 'Dikembalikan',
                                        'closed' => 'Ditutup',
                                        default => 'Terbuka',
                                    } }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <label for="{{ $toggleId }}"
                                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                        title="Detail Laporan"
                                        aria-label="Detail Laporan">
                                        <x-icons.search class="h-5 w-5" />
                                    </label>

                                    @if ($item->status === 'open')
                                        <a href="{{ route('laporan.edit', $item) }}"
                                            class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                            title="Edit Laporan"
                                            aria-label="Edit Laporan">
                                            <x-icons.edit class="h-5 w-5" />
                                        </a>

                                        <form method="POST" action="{{ route('laporan.close', $item) }}"
                                            onsubmit="return confirm('Tutup laporan ini? Laporan tidak akan muncul di pencarian publik lagi.')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-primary/5 hover:text-primary"
                                                title="Tutup Laporan"
                                                aria-label="Tutup Laporan">
                                                <x-icons.trash class="h-5 w-5" />
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Laporan yang sudah tidak terbuka tidak dapat diubah"
                                            aria-label="Edit laporan dinonaktifkan">
                                            <x-icons.edit class="h-5 w-5" />
                                        </button>

                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Laporan sudah tidak berstatus terbuka"
                                            aria-label="Tutup laporan dinonaktifkan">
                                            <x-icons.trash class="h-5 w-5" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-body text-muted">
                                @if (request()->hasAny(['q', 'type', 'status', 'category', 'location', 'date_from', 'date_to']))
                                    Belum ada laporan yang cocok dengan filter yang dipilih.
                                @else
                                    Anda belum membuat laporan apa pun.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach ($items as $item)
            <div>
                <input type="checkbox" id="detail-toggle-{{ $item->item_id }}" class="detail-toggle peer sr-only" />
                <x-item-detail-modal :item="$item" :toggleId="'detail-toggle-' . $item->item_id" :owner="true" />
            </div>
        @endforeach

        {{-- Pagination --}}
        @if ($items->hasPages())
            <div class="mt-6">
                {{ $items->links('pagination.compact') }}
            </div>
        @endif
    </main>
@endsection
