@extends('layouts.app')

@section('title', 'Profil — ' . config('app.name', 'SEEKA'))

@php
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->take(2)
        ->join('');

    $joinedLabel = $user->created_at->locale('id')->translatedFormat('j F Y');

    $readonlyClass = 'w-full cursor-not-allowed rounded-control border-[0.5px] border-line bg-black/5 px-3.5 py-3 text-body text-muted outline-none';
    $inputClass = 'w-full rounded-control border-[0.5px] border-line bg-white px-3.5 py-3 text-body text-ink outline-none transition placeholder:text-faint hover:border-black/40 focus:border-primary';
@endphp

@section('content')
    <main class="mx-auto w-full max-w-7xl flex-1 px-5 pb-16 pt-6 sm:px-8">
        <h1 class="text-display font-display mb-[1.15em]">Profil Saya</h1>

        <div class="mt-6 flex flex-col gap-6 lg:flex-row lg:gap-8">
            <aside class="w-full shrink-0 lg:sticky lg:top-6 lg:self-start lg:w-80">
                <div class="rounded-control border-[0.5px] border-line bg-white p-5 sm:p-6">
                    <input type="checkbox" id="profile-edit-toggle" class="peer sr-only" @checked($errors->any()) />

                    <div class="flex items-center gap-4">
                        <div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary text-title font-display text-white"
                            aria-hidden="true">
                            {{ $initials }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 class="break-words text-title font-display text-ink">{{ $user->name }}</h2>
                            <span @class([
                                'mt-1 inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                'bg-primary border-primary text-surface' => $user->isAdmin(),
                                'bg-closed border-closed text-surface' => ! $user->isAdmin(),
                            ])>
                                {{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}
                            </span>
                        </div>
                    </div>

                    <dl class="mt-5 divide-y divide-black/10 border-t border-black/10 peer-checked:hidden">
                        <div class="py-3">
                            <dt class="text-caption text-muted">Email</dt>
                            <dd class="mt-0.5 break-all text-body-sm font-medium text-ink">{{ $user->email }}</dd>
                        </div>

                        <div class="py-3">
                            <dt class="text-caption text-muted">Verifikasi Email</dt>
                            <dd class="mt-0.5">
                                <span @class([
                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                    'bg-returned border-returned text-surface' => $user->hasVerifiedEmail(),
                                    'bg-open border-open text-surface' => ! $user->hasVerifiedEmail(),
                                ])>
                                    {{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum Diverifikasi' }}
                                </span>
                            </dd>
                        </div>

                        <div class="py-3">
                            <dt class="text-caption text-muted">NIM / NIP</dt>
                            <dd class="mt-0.5 text-body-sm font-medium text-ink">{{ $user->nim_nip ?: 'Belum diisi' }}</dd>
                        </div>

                        <div class="py-3">
                            <dt class="text-caption text-muted">No. HP</dt>
                            <dd class="mt-0.5 text-body-sm font-medium text-ink">{{ $user->phone ?: 'Belum diisi' }}</dd>
                        </div>

                        <div class="py-3">
                            <dt class="text-caption text-muted">Peran</dt>
                            <dd class="mt-0.5 text-body-sm font-medium text-ink">{{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}</dd>
                        </div>

                        <div class="pt-3">
                            <dt class="text-caption text-muted">Bergabung Sejak</dt>
                            <dd class="mt-0.5 text-body-sm font-medium text-ink">{{ $joinedLabel }}</dd>
                        </div>
                    </dl>

                    <label for="profile-edit-toggle"
                        class="peer-checked:hidden mt-5 flex w-full cursor-pointer items-center justify-center rounded-control bg-primary px-5 py-2.5 text-label text-white transition hover:bg-primary/90">
                        Ubah Profil
                    </label>

                    <form method="POST" action="{{ route('profile.update') }}" class="mt-5 hidden gap-3 border-t border-black/10 pt-5 peer-checked:grid">
                        @csrf
                        @method('PATCH')

                        @if ($errors->any())
                            <x-alert type="error">{{ $errors->first() }}</x-alert>
                        @endif

                        <div>
                            <label for="profile-name" class="block text-label text-ink-soft">Nama</label>
                            <input id="profile-name" name="name" type="text" value="{{ old('name', $user->name) }}"
                                required class="mt-1.5 {{ $inputClass }}" />
                        </div>

                        <div>
                            <label for="profile-phone" class="block text-label text-ink-soft">No. HP</label>
                            <input id="profile-phone" name="phone" type="text"
                                value="{{ old('phone', $user->phone) }}" placeholder="6281234567890"
                                class="mt-1.5 {{ $inputClass }}" />
                        </div>

                        <div>
                            <label for="profile-email" class="block text-label text-ink-soft">Email</label>
                            <input id="profile-email" type="text" value="{{ $user->email }}" readonly
                                class="mt-1.5 {{ $readonlyClass }}" />
                        </div>

                        <div>
                            <label for="profile-verified" class="block text-label text-ink-soft">Verifikasi Email</label>
                            <input id="profile-verified" type="text"
                                value="{{ $user->hasVerifiedEmail() ? 'Terverifikasi' : 'Belum Diverifikasi' }}" readonly
                                class="mt-1.5 {{ $readonlyClass }}" />
                        </div>

                        <div>
                            <label for="profile-nim-nip" class="block text-label text-ink-soft">NIM / NIP</label>
                            <input id="profile-nim-nip" name="nim_nip" type="text"
                                value="{{ old('nim_nip', $user->nim_nip) }}" placeholder="Isi NIM/NIP"
                                @readonly(filled($user->nim_nip))
                                class="mt-1.5 {{ filled($user->nim_nip) ? $readonlyClass : $inputClass }}" />
                        </div>

                        <div>
                            <label for="profile-role" class="block text-label text-ink-soft">Peran</label>
                            <input id="profile-role" type="text"
                                value="{{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}" readonly
                                class="mt-1.5 {{ $readonlyClass }}" />
                        </div>

                        <div>
                            <label for="profile-joined" class="block text-label text-ink-soft">Bergabung Sejak</label>
                            <input id="profile-joined" type="text" value="{{ $joinedLabel }}" readonly
                                class="mt-1.5 {{ $readonlyClass }}" />
                        </div>

                        <div class="flex flex-wrap gap-2 pt-1">
                            <button type="submit"
                                class="flex-1 rounded-control bg-primary px-5 py-2.5 text-label text-white transition hover:bg-primary/90">
                                Simpan
                            </button>

                            <label for="profile-edit-toggle"
                                class="inline-flex cursor-pointer items-center justify-center rounded-control border-[0.5px] border-line px-5 py-2.5 text-label text-ink transition hover:border-black/40">
                                Batal
                            </label>
                        </div>
                    </form>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                {{-- Kartu Statistik --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <section class="rounded-control border-[0.5px] border-line bg-white p-5 shadow-2xs transition hover:border-black/40">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-body-sm text-muted">Laporan</p>
                            <span class="inline-flex shrink-0 items-center rounded-control border-[0.5px] border-black/15 bg-black/5 px-2 py-0.5 text-caption font-semibold text-muted tabular-nums">
                                {{ $stats['openReports'] }} terbuka
                            </span>
                        </div>
                        <p class="mt-3 text-headline font-display text-ink tabular-nums">
                            {{ number_format($stats['lostReports'] + $stats['foundReports'], 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-caption text-muted">
                            {{ $stats['lostReports'] }} kehilangan · {{ $stats['foundReports'] }} penemuan
                        </p>
                    </section>

                    <section class="rounded-control border-[0.5px] border-line bg-white p-5 shadow-2xs transition hover:border-black/40">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-body-sm text-muted">Klaim</p>
                            <span class="inline-flex shrink-0 items-center rounded-control border-[0.5px] border-green-600/30 bg-green-50 px-2 py-0.5 text-caption font-semibold text-green-700 tabular-nums">
                                {{ $stats['approvedClaims'] }} disetujui
                            </span>
                        </div>
                        <p class="mt-3 text-headline font-display text-ink tabular-nums">
                            {{ number_format($stats['claims'], 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-caption text-muted">{{ $stats['pendingClaims'] }} menunggu verifikasi</p>
                    </section>

                    <section class="rounded-control border-[0.5px] border-line bg-white p-5 shadow-2xs transition hover:border-black/40">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-body-sm text-muted">Banding</p>
                            <span class="inline-flex shrink-0 items-center rounded-control border-[0.5px] border-green-600/30 bg-green-50 px-2 py-0.5 text-caption font-semibold text-green-700 tabular-nums">
                                {{ $stats['resolvedDisputes'] }} diterima
                            </span>
                        </div>
                        <p class="mt-3 text-headline font-display text-ink tabular-nums">
                            {{ number_format($stats['disputes'], 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-caption text-muted">
                            {{ $stats['openDisputes'] }} terbuka
                        </p>
                    </section>
                </div>

                {{-- Laporan Terbaru --}}
                <section class="mt-8">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-title font-display">Laporan Terbaru</h2>

                        <a href="{{ route('laporan.saya') }}" class="shrink-0 text-label text-primary transition hover:underline">Lihat semua</a>
                    </div>

                    <div class="mt-4 overflow-x-auto rounded-control border-[0.5px] border-line bg-white shadow-2xs">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="border-b border-black/10 bg-black/[0.025]">
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Barang</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Kategori</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Lokasi</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tanggal</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tipe</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10">
                                @forelse ($user->items as $item)
                                    @php
                                        $itemToggleId = 'profile-item-detail-' . $item->item_id;
                                    @endphp
                                    <tr class="transition hover:bg-black/[0.015]">
                                        <td class="px-4 py-3.5">
                                            <label for="{{ $itemToggleId }}" class="group flex min-w-[12rem] max-w-xs cursor-pointer items-center gap-3.5">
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

                                                <span class="truncate text-body font-semibold text-ink transition group-hover:text-primary">{{ $item->title }}</span>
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-6 text-center text-body-sm text-muted">
                                            Belum ada laporan.
                                            <a href="{{ route('lapor.kehilangan') }}" class="font-semibold text-primary transition hover:underline">Buat laporan kehilangan</a>
                                            atau
                                            <a href="{{ route('lapor.penemuan') }}" class="font-semibold text-primary transition hover:underline">laporan penemuan</a>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @foreach ($user->items as $item)
                        <div>
                            <input type="checkbox" id="profile-item-detail-{{ $item->item_id }}" class="detail-toggle peer sr-only" />
                            <x-item-detail-modal :item="$item" :toggleId="'profile-item-detail-' . $item->item_id" :owner="true" />
                        </div>
                    @endforeach
                </section>

                {{-- Klaim Terbaru --}}
                <section class="mt-8">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-title font-display">Klaim Terbaru</h2>

                        <a href="{{ route('klaim.saya') }}" class="shrink-0 text-label text-primary transition hover:underline">Lihat semua</a>
                    </div>

                    <div class="mt-4 overflow-x-auto rounded-control border-[0.5px] border-line bg-white shadow-2xs">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="border-b border-black/10 bg-black/[0.025]">
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Barang</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Kategori</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Lokasi</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tanggal Klaim</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tipe</th>
                                    <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/10">
                                @forelse ($user->claims as $claim)
                                    @php
                                        $claimToggleId = 'profile-claim-detail-' . $claim->claim_id;
                                    @endphp
                                    <tr class="transition hover:bg-black/[0.015]">
                                        <td class="px-4 py-3.5">
                                            @if ($claim->foundItem)
                                                <label for="{{ $claimToggleId }}" class="group flex min-w-[12rem] max-w-xs cursor-pointer items-center gap-3.5">
                                            @else
                                                <div class="flex min-w-[12rem] max-w-xs items-center gap-3.5">
                                            @endif
                                                <div class="size-11 shrink-0 overflow-hidden rounded-control bg-black/5">
                                                    @if ($claim->foundItem?->images?->isNotEmpty())
                                                        <img src="{{ asset('storage/' . $claim->foundItem->images->first()->path) }}"
                                                            alt="{{ $claim->foundItem->title }}" class="h-full w-full object-cover" />
                                                    @else
                                                        <div class="flex h-full w-full items-center justify-center text-muted">
                                                            <x-icons.book class="h-5 w-5 opacity-40" />
                                                        </div>
                                                    @endif
                                                </div>

                                                <span @class([
                                                    'truncate text-body font-semibold text-ink',
                                                    'transition group-hover:text-primary' => (bool) $claim->foundItem,
                                                ])>
                                                    {{ $claim->foundItem?->title ?? 'Barang temuan' }}
                                                </span>
                                            @if ($claim->foundItem)
                                                </label>
                                            @else
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                            {{ $claim->foundItem?->category?->name ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                            {{ $claim->foundItem?->location?->name ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                            {{ $claim->created_at->locale('id')->translatedFormat('j M Y') }}
                                        </td>

                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            @if ($claim->foundItem)
                                                <span @class([
                                                    'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                                    'bg-lost border-lost text-surface' => $claim->foundItem->type === 'lost',
                                                    'bg-found border-found text-surface' => $claim->foundItem->type === 'found',
                                                ])>
                                                    {{ $claim->foundItem->type === 'lost' ? 'Kehilangan' : 'Penemuan' }}
                                                </span>
                                            @else
                                                <span class="text-body-sm text-muted">-</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            <span @class([
                                                'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                                'bg-open border-open text-surface' => $claim->status === 'pending',
                                                'bg-returned border-returned text-surface' => $claim->status === 'approved',
                                                'bg-primary border-primary text-surface' => $claim->status === 'rejected',
                                            ])>
                                                {{ match ($claim->status) {
                                                    'approved' => 'Disetujui',
                                                    'rejected' => 'Ditolak',
                                                    default => 'Menunggu Verifikasi',
                                                } }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-6 text-center text-body-sm text-muted">Belum ada pengajuan klaim.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @foreach ($user->claims as $claim)
                        @if ($claim->foundItem)
                            <div>
                                <input type="checkbox" id="profile-claim-detail-{{ $claim->claim_id }}" class="detail-toggle peer sr-only" />
                                <x-item-detail-modal :item="$claim->foundItem" :toggleId="'profile-claim-detail-' . $claim->claim_id" :showAction="false">
                                    <div class="border-t border-line/30 px-5 pt-4 pb-6">
                                        <h3 class="text-subtitle font-display mb-2">Bukti Kepemilikan Anda</h3>
                                        <p class="text-body-sm text-ink-soft whitespace-pre-line">{{ $claim->proof_description }}</p>

                                        @if ($claim->admin_note)
                                            <div class="mt-4">
                                                <h4 class="text-label text-ink mb-1">Catatan Admin</h4>
                                                <p class="text-body-sm text-muted whitespace-pre-line">{{ $claim->admin_note }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </x-item-detail-modal>
                            </div>
                        @endif
                    @endforeach
                </section>

                {{-- Banding Terbaru --}}
                @if ($user->disputesReported->isNotEmpty())
                    <section class="mt-8">
                        <h2 class="text-title font-display">Banding Terbaru</h2>

                        <div class="mt-4 overflow-x-auto rounded-control border-[0.5px] border-line bg-white shadow-2xs">
                            <table class="w-full border-collapse text-left">
                                <thead>
                                    <tr class="border-b border-black/10 bg-black/[0.025]">
                                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Barang</th>
                                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Kategori</th>
                                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Tanggal Banding</th>
                                        <th scope="col" class="px-4 py-3 text-label text-ink-soft whitespace-nowrap">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-black/10">
                                    @foreach ($user->disputesReported as $dispute)
                                        <tr class="transition hover:bg-black/[0.015]">
                                            <td class="px-4 py-3.5">
                                                <div class="flex min-w-[12rem] max-w-xs items-center gap-3.5">
                                                    <div class="size-11 shrink-0 overflow-hidden rounded-control bg-black/5">
                                                        @if ($dispute->claim?->foundItem?->images?->isNotEmpty())
                                                            <img src="{{ asset('storage/' . $dispute->claim->foundItem->images->first()->path) }}"
                                                                alt="{{ $dispute->claim->foundItem->title }}" class="h-full w-full object-cover" />
                                                        @else
                                                            <div class="flex h-full w-full items-center justify-center text-muted">
                                                                <x-icons.book class="h-5 w-5 opacity-40" />
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <span class="truncate text-body font-semibold text-ink">
                                                        {{ $dispute->claim?->foundItem?->title ?? 'Klaim' }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="px-4 py-3.5 text-body-sm text-muted whitespace-nowrap">
                                                {{ $dispute->claim?->foundItem?->category?->name ?? '-' }}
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
                                                        default => 'Terbuka',
                                                    } }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif

                {{-- Notifikasi --}}
                <section class="mt-8">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-title font-display">Notifikasi</h2>

                        <a href="{{ route('pengaturan') }}" class="shrink-0 text-label text-primary transition hover:underline">Atur</a>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-x-8 gap-y-3 rounded-control border-[0.5px] border-line bg-white p-5 text-body-sm text-ink-soft">
                        <p class="flex items-center gap-2">
                            <span>Email:</span>
                            <span @class([
                                'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                'bg-returned border-returned text-surface' => $user->notify_email,
                                'bg-closed border-closed text-surface' => ! $user->notify_email,
                            ])>
                                {{ $user->notify_email ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </p>
                        <p class="flex items-center gap-2">
                            <span>WhatsApp:</span>
                            <span @class([
                                'inline-flex items-center rounded-control border-[0.5px] px-2.5 py-0.5 text-caption font-semibold',
                                'bg-returned border-returned text-surface' => $user->notify_whatsapp,
                                'bg-closed border-closed text-surface' => ! $user->notify_whatsapp,
                            ])>
                                {{ $user->notify_whatsapp ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection
