@extends('layouts.app')

@section('title', 'Kelola Metadata — ' . config('app.name', 'SEEKA'))

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Kelola Metadata</h1>

        <x-metadata-tabs active="lokasi" />

        @if ($errors->any())
            <x-alert type="error" class="mb-5">{{ $errors->first() }}</x-alert>
        @endif

        {{-- Form Pencarian & Tambah --}}
        <form method="GET" action="{{ route('admin.metadata.lokasi') }}" class="mb-5">
            <div class="flex flex-wrap items-stretch gap-3">
                <div class="flex h-11 min-w-[12rem] flex-1 items-stretch lg:h-[3.125rem]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, slug, atau deskripsi lokasi..."
                        class="w-full min-w-0 rounded-l-control border-[0.5px] border-r-0 border-line bg-white px-3.5 py-3 text-body outline-none transition hover:border-black/40 focus:border-primary" />

                    <button type="submit"
                        class="flex shrink-0 items-center justify-center gap-2 rounded-r-control bg-primary px-5 py-3 text-label text-white transition hover:bg-primary/90">
                        <x-icons.search class="h-5 w-5" />
                        <span class="hidden sm:inline">Cari</span>
                    </button>
                </div>

                <a href="{{ route('admin.metadata.lokasi.create') }}"
                    class="flex h-11 shrink-0 items-center justify-center rounded-control bg-primary px-5 text-label text-white transition hover:bg-primary/90 lg:h-[3.125rem]">
                    Tambah Lokasi
                </a>
            </div>
        </form>

        {{-- Status Filter Aktif & Jumlah Data --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 text-body-sm text-muted">
            <p>
                Menampilkan {{ $locations->firstItem() ?? 0 }}–{{ $locations->lastItem() ?? 0 }} dari {{ $locations->total() }} lokasi
            </p>

            @if (request()->filled('q'))
                <a href="{{ route('admin.metadata.lokasi') }}"
                    class="text-caption font-semibold text-primary transition hover:underline">
                    Reset Filter
                </a>
            @endif
        </div>

        {{-- Tabel Lokasi --}}
        <div class="overflow-x-auto rounded-control border-[0.5px] border-line bg-white">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-black/10 bg-black/[0.025]">
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Lokasi</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Slug</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Deskripsi</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Digunakan</th>
                        <th scope="col" class="px-4 py-3 text-right text-label text-ink-soft whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse ($locations as $location)
                        <tr class="transition hover:bg-black/[0.015]">
                            <td class="px-4 py-3.5 text-body font-semibold text-ink whitespace-nowrap">
                                {{ $location->name }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $location->slug }}
                            </td>

                            <td class="max-w-xs px-4 py-3.5 text-body-sm text-muted">
                                <span class="block truncate">{{ filled($location->description) ? $location->description : '-' }}</span>
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $location->items_count }} laporan
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.metadata.lokasi.edit', $location) }}"
                                        class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                        title="Edit Lokasi"
                                        aria-label="Edit Lokasi">
                                        <x-icons.edit class="h-5 w-5" />
                                    </a>

                                    @if (! $location->items_count)
                                        <form method="POST" action="{{ route('admin.metadata.lokasi.destroy', $location) }}"
                                            onsubmit="return confirm('Hapus lokasi ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-primary/5 hover:text-primary"
                                                title="Hapus Lokasi"
                                                aria-label="Hapus Lokasi">
                                                <x-icons.trash class="h-5 w-5" />
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Lokasi masih digunakan oleh {{ $location->items_count }} laporan"
                                            aria-label="Lokasi tidak dapat dihapus">
                                            <x-icons.trash class="h-5 w-5" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-body text-muted">
                                @if (request()->filled('q'))
                                    Belum ada lokasi yang cocok dengan pencarian.
                                @else
                                    Belum ada lokasi.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($locations->hasPages())
            <div class="mt-6">
                {{ $locations->links('pagination.compact') }}
            </div>
        @endif
    </main>
@endsection
