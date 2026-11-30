@props(['categories', 'locations', 'showType' => true, 'includeClosed' => false, 'statusOptions' => null])

@php
    $typeValues = array_filter((array) request('type'));
@endphp

<input type="checkbox" id="filter-modal-toggle" class="filter-toggle sr-only" />

<label for="filter-modal-toggle"
    class="filter-overlay fixed inset-0 z-50 cursor-pointer bg-black/50"
    aria-hidden="true"></label>

<aside
    class="filter-panel fixed right-0 top-0 z-50 flex h-full w-full max-w-sm flex-col rounded-l-control border-y-[0.5px] border-l-[0.5px] border-line bg-surface shadow-2xl">
    <div class="flex items-center justify-between border-b border-line/30 px-5 py-4">
        <h2 class="text-subtitle font-display">Filter</h2>
        <label for="filter-modal-toggle"
            class="cursor-pointer rounded-control p-1.5 text-ink-soft transition hover:bg-black/5 hover:text-ink"
            aria-label="Tutup filter">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </label>
    </div>

    <div class="flex-1 overflow-y-auto">
        <div class="border-b border-line/30 px-5 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-label">Kategori</h3>
                <button type="button" data-reset="category"
                    class="rounded-control text-label text-primary transition hover:underline">Reset</button>
            </div>
            <div class="relative mt-3">
                <select name="category"
                    class="w-full appearance-none rounded-control border-[0.5px] border-line bg-surface py-2.5 pl-3 pr-10 text-body outline-none transition hover:border-black/40 has-[option[value='']:checked]:text-black/40 focus:border-primary">
                    <option value="" class="text-ink">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->category_id }}" class="text-ink"
                            @selected(request('category') == $category->category_id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-icons.chevron-right
                    class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 rotate-90 text-muted" />
            </div>
        </div>

        <div class="border-b border-line/30 px-5 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-label">Lokasi</h3>
                <button type="button" data-reset="location"
                    class="rounded-control text-label text-primary transition hover:underline">Reset</button>
            </div>
            <div class="relative mt-3">
                <select name="location"
                    class="w-full appearance-none rounded-control border-[0.5px] border-line bg-surface py-2.5 pl-3 pr-10 text-body outline-none transition hover:border-black/40 has-[option[value='']:checked]:text-black/40 focus:border-primary">
                    <option value="" class="text-ink">Semua Lokasi</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->location_id }}" class="text-ink"
                            @selected(request('location') == $location->location_id)>{{ $location->name }}</option>
                    @endforeach
                </select>
                <x-icons.chevron-right
                    class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 rotate-90 text-muted" />
            </div>
        </div>

        <div class="border-b border-line/30 px-5 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-label">Tanggal</h3>
                <button type="button" data-reset="date"
                    class="rounded-control text-label text-primary transition hover:underline">Reset</button>
            </div>
            <div class="relative mt-3">
                <input type="text" id="date-range" readonly placeholder="Semua Tanggal"
                    class="w-full cursor-pointer appearance-none rounded-control border-[0.5px] border-line bg-surface py-2.5 pl-3 pr-10 text-body outline-none transition hover:border-black/40 placeholder:text-black/40 focus:border-primary" />
                <x-icons.chevron-right
                    class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 rotate-90 text-muted" />
                <input type="hidden" name="date_from" value="{{ request('date_from') }}" />
                <input type="hidden" name="date_to" value="{{ request('date_to') }}" />
            </div>
        </div>

        @if ($showType)
            <div class="border-b border-line/30 px-5 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-label">Tipe</h3>
                    <button type="button" data-reset="type"
                        class="rounded-control text-label text-primary transition hover:underline">Reset</button>
                </div>
                <div class="mt-3 space-y-2">
                    <label class="flex items-center gap-2.5 text-body">
                        <input type="checkbox" name="type[]" value="lost" @checked(in_array('lost', $typeValues, true))
                            class="h-4 w-4 rounded-control border-line accent-primary" />
                        Kehilangan
                    </label>
                    <label class="flex items-center gap-2.5 text-body">
                        <input type="checkbox" name="type[]" value="found" @checked(in_array('found', $typeValues, true))
                            class="h-4 w-4 rounded-control border-line accent-primary" />
                        Penemuan
                    </label>
                </div>
            </div>
        @endif

        <div class="border-b border-line/30 px-5 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-label">Status</h3>
                <button type="button" data-reset="status"
                    class="rounded-control text-label text-primary transition hover:underline">Reset</button>
            </div>
            <div class="relative mt-3">
                <select name="status"
                    class="w-full appearance-none rounded-control border-[0.5px] border-line bg-surface py-2.5 pl-3 pr-10 text-body outline-none transition hover:border-black/40 has-[option[value='']:checked]:text-black/40 focus:border-primary">
                    @if ($statusOptions)
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" class="text-ink" @selected(request('status') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    @else
                        <option value="" class="text-ink">Semua Status</option>
                        <option value="open" class="text-ink" @selected(request('status') == 'open')>Terbuka</option>
                        <option value="claimed" class="text-ink" @selected(request('status') == 'claimed')>Diklaim</option>
                        <option value="returned" class="text-ink" @selected(request('status') == 'returned')>Dikembalikan</option>
                        @if ($includeClosed)
                            <option value="closed" class="text-ink" @selected(request('status') == 'closed')>Ditutup</option>
                        @endif
                    @endif
                </select>
                <x-icons.chevron-right
                    class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 rotate-90 text-muted" />
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between gap-3 border-t border-line/30 px-5 py-4">
        <button type="button" data-reset="all"
            class="rounded-control border-[0.5px] border-line px-5 py-2.5 text-label transition hover:border-black/40">
            Reset All
        </button>
        <button type="submit"
            class="flex-1 rounded-control bg-primary px-5 py-2.5 text-label text-white transition hover:bg-primary/90">
            Terapkan
        </button>
    </div>
</aside>