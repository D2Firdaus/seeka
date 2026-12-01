@props(['active'])

@php
    $tabClass = fn (bool $isActive) => [
        'items-center border-b-2 py-3 text-ink-soft',
        'border-primary' => $isActive,
        'border-transparent' => ! $isActive,
    ];
@endphp

<nav {{ $attributes->merge(['class' => 'mt-2 mb-5 flex items-stretch gap-x-5 border-b border-black/10 text-body sm:gap-x-6']) }}>
    <a href="{{ route('admin.metadata.kategori') }}" @class($tabClass($active === 'kategori'))>
        Kelola Kategori
    </a>

    <a href="{{ route('admin.metadata.lokasi') }}" @class($tabClass($active === 'lokasi'))>
        Kelola Lokasi
    </a>
</nav>
