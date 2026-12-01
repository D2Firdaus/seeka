@extends('layouts.app')

@section('title', 'Kelola Pengguna — ' . config('app.name', 'SEEKA'))

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Kelola Pengguna</h1>

        {{-- Form Pencarian & Filter --}}
        <form method="GET" action="{{ route('admin.users') }}" class="mt-6 mb-5">
            <div class="flex flex-wrap items-stretch gap-3">
                <div class="flex h-11 min-w-[12rem] flex-1 items-stretch lg:h-[3.125rem]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau NIM/NIP..."
                        class="w-full min-w-0 rounded-l-control border-[0.5px] border-r-0 border-line bg-white px-3.5 py-3 text-body outline-none transition hover:border-black/40 focus:border-primary" />

                    <button type="submit"
                        class="flex shrink-0 items-center justify-center gap-2 rounded-r-control bg-primary px-5 py-3 text-label text-white transition hover:bg-primary/90">
                        <x-icons.search class="h-5 w-5" />
                        <span class="hidden sm:inline">Cari</span>
                    </button>
                </div>

                <div class="relative flex h-11 shrink-0 items-stretch lg:h-[3.125rem]">
                    <select name="role" onchange="this.form.submit()"
                        class="h-full w-full cursor-pointer appearance-none rounded-control bg-primary py-2.5 pl-4 pr-10 text-label text-white transition hover:bg-primary/90">
                        <option value="" class="bg-white text-ink">Semua Peran</option>
                        <option value="admin" class="bg-white text-ink" @selected(request('role') === 'admin')>Admin</option>
                        <option value="user" class="bg-white text-ink" @selected(request('role') === 'user')>Pengguna</option>
                    </select>
                    <x-icons.chevron-right
                        class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 rotate-90 text-white" />
                </div>
            </div>
        </form>

        {{-- Status Filter Aktif & Jumlah Data --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 text-body-sm text-muted">
            <p>
                Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
            </p>

            @if (request()->hasAny(['q', 'role']))
                <a href="{{ route('admin.users') }}"
                    class="text-caption font-semibold text-primary transition hover:underline">
                    Reset Filter
                </a>
            @endif
        </div>

        {{-- Tabel Pengguna --}}
        <div class="overflow-x-auto rounded-control border-[0.5px] border-line bg-white">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-black/10 bg-black/[0.025]">
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Pengguna</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Email</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">NIM / NIP</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">No. Telepon</th>
                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Peran</th>
                        <th scope="col" class="px-4 py-3 text-right text-label text-ink-soft whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/10">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-black/[0.015]">
                            <td class="px-4 py-3.5">
                                <div class="flex min-w-[12rem] items-center gap-3.5">
                                    <div class="flex size-11 shrink-0 items-center justify-center rounded-control bg-black/5 text-muted">
                                        <x-icons.profile class="h-5 w-5 opacity-60" />
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-body font-semibold text-ink">
                                            {{ $user->name }}
                                            @if ($user->user_id === auth()->id())
                                                <span class="text-caption font-normal text-muted">(Anda)</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $user->email }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $user->nim_nip ?? '-' }}
                            </td>

                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                {{ $user->phone ?? '-' }}
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                    'bg-primary border-primary text-surface' => $user->role === 'admin',
                                    'bg-closed border-closed text-surface' => $user->role !== 'admin',
                                ])>
                                    {{ $user->role === 'admin' ? 'Admin' : 'Pengguna' }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-black/5 hover:text-primary"
                                        title="Edit Pengguna"
                                        aria-label="Edit Pengguna">
                                        <x-icons.edit class="h-5 w-5" />
                                    </a>

                                    @if ($user->user_id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex h-8 w-8 items-center justify-center rounded-control text-ink-soft transition hover:bg-primary/5 hover:text-primary"
                                                title="Hapus Pengguna"
                                                aria-label="Hapus Pengguna">
                                                <x-icons.trash class="h-5 w-5" />
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled
                                            class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-control text-ink-soft opacity-30"
                                            title="Anda tidak dapat menghapus akun Anda sendiri"
                                            aria-label="Hapus akun sendiri dinonaktifkan">
                                            <x-icons.trash class="h-5 w-5" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-body text-muted">
                                @if (request()->hasAny(['q', 'role']))
                                    Belum ada pengguna yang cocok dengan filter yang dipilih.
                                @else
                                    Belum ada pengguna.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="mt-6">
                {{ $users->links('pagination.compact') }}
            </div>
        @endif
    </main>
@endsection
