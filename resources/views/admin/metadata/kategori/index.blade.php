@extends('layouts.app')

@section('title', 'Kelola Metadata — ' . config('app.name', 'SEEKA'))

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Kelola Metadata</h1>

        <x-metadata-tabs active="kategori" />

        @if ($errors->any())
            <x-alert type="error" class="mb-5">{{ $errors->first() }}</x-alert>
        @endif

        {{-- Form Pencarian & Tambah --}}
        <form method="GET" action="{{ route('admin.metadata.kategori') }}" class="mb-5">
            <div class="flex flex-wrap items-stretch gap-3">
                <div class="flex h-11 min-w-[12rem] flex-1 items-stretch lg:h-[3.125rem]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau slug kategori..."
                        class="w-full min-w-0 rounded-l-control border-[0.5px] border-r-0 border-line bg-white px-3.5 py-3 text-body outline-none transition hover:border-black/40 focus:border-primary" />

                    <button type="submit"
                        class="flex shrink-0 items-center justify-center gap-2 rounded-r-control bg-primary px-5 py-3 text-label text-white transition hover:bg-primary/90">
                        <x-icons.search class="h-5 w-5" />
                        <span class="hidden sm:inline">Cari</span>
                    </button>
                </div>

                <a href="{{ route('admin.metadata.kategori.create') }}"
                    class="flex h-11 shrink-0 items-center justify-center rounded-control bg-primary px-5 text-label text-white transition hover:bg-primary/90 lg:h-[3.125rem]">
                    Tambah Kategori
                </a>
            </div>
        </form>

        {{-- Status Filter Aktif & Jumlah Data --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 text-body-sm text-muted">
            <p>
                Menampilkan {{ $categories->firstItem() ?? 0 }}–{{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
            </p>

            @if (request()->filled('q'))
                <a href="{{ route('admin.metadata.kategori') }}"
                    class="text-caption font-semibold text-primary transition hover:underline">
                    Reset Filter
                </a>
            @endif
        </div>

        {{-- Tabel Kategori --}}
        <div class="overflow-x-auto rounded-control border-[0.5px] border-line bg-white">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-black/10 bg-black/[0.025]">
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Kategori</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Slug</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Digunakan</th>
                        <th scope="col" class="px-4 py-3 text-right text-label text-ink-soft whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-black/[0.015]">
                            <td class="px-4 py-3.5 text-body font-semibold text-ink whitespace-nowrap">
                                {{ $category->name }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $category->slug }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $category->items_count }} laporan
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.metadata.kategori.edit', $category) }}"
                                        class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                        title="Edit Kategori"
                                        aria-label="Edit Kategori">
                                        <x-icons.edit class="h-5 w-5" />
                                    </a>

                                    @if (! $category->items_count)
                                        <form method="POST" action="{{ route('admin.metadata.kategori.destroy', $category) }}"
                                            onsubmit="return confirm('Hapus kategori ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-primary/5 hover:text-primary"
                                                title="Hapus Kategori"
                                                aria-label="Hapus Kategori">
                                                <x-icons.trash class="h-5 w-5" />
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Kategori masih digunakan oleh {{ $category->items_count }} laporan"
                                            aria-label="Kategori tidak dapat dihapus">
                                            <x-icons.trash class="h-5 w-5" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-body text-muted">
                                @if (request()->filled('q'))
                                    Belum ada kategori yang cocok dengan pencarian.
                                @else
                                    Belum ada kategori.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($categories->hasPages())
            <div class="mt-6">
                {{ $categories->links('pagination.compact') }}
            </div>
        @endif
    </main>
@endsection
