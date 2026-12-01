@extends('layouts.app')

@section('title', 'Klaim Saya — ' . config('app.name', 'SEEKA'))

@php
    $statusOptions = [
        '' => 'Semua Status',
        'pending' => 'Menunggu Verifikasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];
@endphp

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Klaim Saya</h1>

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('klaim.saya') }}" class="mt-6 mb-5">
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

                <label for="filter-modal-toggle"
                    class="flex h-11 cursor-pointer items-center gap-2 rounded-control bg-primary px-4 text-label text-white transition hover:bg-primary/90 lg:h-[3.125rem]">
                    Filter
                    <x-icons.filter class="h-5 w-5" />
                </label>
            </div>

            <x-filter-modal :categories="$categories" :locations="$locations" :showType="true" :statusOptions="$statusOptions" />
        </form>

        {{-- Status Filter Aktif & Jumlah Data --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 text-body-sm text-muted">
            <p>
                Menampilkan {{ $claims->firstItem() ?? 0 }}–{{ $claims->lastItem() ?? 0 }} dari {{ $claims->total() }} klaim
            </p>

            @if (request()->hasAny(['q', 'type', 'category', 'location', 'date_from', 'date_to', 'status']))
                <a href="{{ route('klaim.saya') }}"
                    class="text-caption font-semibold text-primary transition hover:underline">
                    Reset Filter
                </a>
            @endif
        </div>

        {{-- Tabel Klaim Saya --}}
        <div class="overflow-x-auto rounded-control border-[0.5px] border-line bg-white">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-black/10 bg-black/[0.025]">
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Barang</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Lokasi</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tanggal Klaim</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tipe</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Status</th>
                        <th scope="col" class="px-4 py-3 text-right text-label text-ink-soft whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse ($claims as $claim)
                        @php
                            $toggleId = 'detail-toggle-' . $claim->claim_id;
                        @endphp
                        <tr class="transition hover:bg-black/[0.015]">
                            <td class="px-4 py-3.5">
                                <label for="{{ $toggleId }}"
                                    class="group flex min-w-[14rem] max-w-xs cursor-pointer items-center gap-3.5">
                                    <div class="size-11 shrink-0 overflow-hidden rounded-control bg-black/5">
                                        @if ($claim->foundItem->images->isNotEmpty())
                                            <img src="{{ asset('storage/' . $claim->foundItem->images->first()->path) }}"
                                                alt="{{ $claim->foundItem->title }}" class="h-full w-full object-cover" />
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-muted">
                                                <x-icons.book class="h-5 w-5 opacity-40" />
                                            </div>
                                        @endif
                                    </div>

                                    <span class="truncate text-body font-semibold text-ink transition group-hover:text-primary">
                                        {{ $claim->foundItem->title }}
                                    </span>
                                </label>
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $claim->foundItem->category->name }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $claim->foundItem->location->name }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $claim->created_at->locale('id')->translatedFormat('j M Y') }}
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                    'bg-lost border-lost text-surface' => $claim->foundItem->type === 'lost',
                                    'bg-found border-found text-surface' => $claim->foundItem->type === 'found',
                                ])>
                                    {{ $claim->foundItem->type === 'lost' ? 'Kehilangan' : 'Penemuan' }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                    'bg-open border-open text-surface' => $claim->status === 'pending',
                                    'bg-returned border-returned text-surface' => $claim->status === 'approved',
                                    'bg-primary border-primary text-surface' => $claim->status === 'rejected',
                                ])>
                                    {{ match ($claim->status) {
                                        'pending' => 'Menunggu Verifikasi',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                    } }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <label for="{{ $toggleId }}"
                                        class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                        title="Detail Klaim"
                                        aria-label="Detail Klaim">
                                        <x-icons.search class="h-5 w-5" />
                                    </label>

                                    @if ($claim->status === 'pending')
                                        <a href="{{ route('klaim.edit', $claim) }}"
                                            class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                            title="Ubah Klaim"
                                            aria-label="Ubah Klaim">
                                            <x-icons.edit class="h-5 w-5" />
                                        </a>

                                        <form method="POST" action="{{ route('klaim.destroy', $claim) }}"
                                            onsubmit="return confirm('Tarik klaim ini? Klaim yang ditarik tidak dapat dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-primary/5 hover:text-primary"
                                                title="Tarik Klaim"
                                                aria-label="Tarik Klaim">
                                                <x-icons.trash class="h-5 w-5" />
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Klaim yang sudah diproses tidak dapat diubah"
                                            aria-label="Ubah klaim dinonaktifkan">
                                            <x-icons.edit class="h-5 w-5" />
                                        </button>

                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Klaim yang sudah diproses tidak dapat ditarik"
                                            aria-label="Tarik klaim dinonaktifkan">
                                            <x-icons.trash class="h-5 w-5" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-body text-muted">
                                @if (request()->hasAny(['q', 'type', 'category', 'location', 'date_from', 'date_to', 'status']))
                                    Belum ada klaim yang cocok dengan filter yang dipilih.
                                @else
                                    Anda belum mengajukan klaim apa pun.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach ($claims as $claim)
            <div>
                <input type="checkbox" id="detail-toggle-{{ $claim->claim_id }}" class="detail-toggle peer sr-only" />
                <x-item-detail-modal :item="$claim->foundItem" :toggleId="'detail-toggle-' . $claim->claim_id" :showAction="false">
                    <div class="border-t border-line/30 px-5 pt-4 pb-6">
                        <h3 class="text-subtitle font-display mb-2">Bukti Kepemilikan Anda</h3>
                        <p class="text-body-sm text-ink-soft whitespace-pre-line">{{ $claim->proof_description }}</p>
                        @if ($claim->proof_image)
                            <div class="mt-3 max-w-xs overflow-hidden rounded-control bg-black/5">
                                <img src="{{ asset('storage/' . $claim->proof_image) }}" alt="Bukti kepemilikan"
                                    class="w-full object-cover" />
                            </div>
                        @endif
                        @if ($claim->lostItem)
                            <p class="mt-3 text-caption text-muted">
                                Terhubung dengan laporan kehilangan:
                                <span class="font-medium text-ink">{{ $claim->lostItem->title }}</span>
                            </p>
                        @endif
                    </div>
                </x-item-detail-modal>
            </div>
        @endforeach

        {{-- Pagination --}}
        @if ($claims->hasPages())
            <div class="mt-6">
                {{ $claims->links('pagination.compact') }}
            </div>
        @endif
    </main>
@endsection
