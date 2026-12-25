@props(['name', 'size' => 20, 'stroke' => 2])

@php
    // Line icons drawn for this project on a 24 by 24 grid.
    $paths = [
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'home' => '<path d="M4 11l8-7 8 7M6 10v10h12V10"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'path' => '<circle cx="7" cy="6" r="2"/><circle cx="17" cy="18" r="2"/><path d="M9 6h5a3 3 0 0 1 3 3v7M7 8v10"/>',
        'check' => '<path d="M4 13l5 5L20 7"/>',
        'chevron' => '<path d="M5 9l7 7 7-7"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 7 9-7"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
        'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"/>',
        'chat' => '<path d="M4 5h16v11H10l-5 4v-4H4zM8 10h8"/>',
        'spark' => '<path d="M12 3l2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z"/>',
        'rule' => '<path d="M12 3l9 9-9 9-9-9z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'book' => '<path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3zM5 17a3 3 0 0 1 3-3h11"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'person' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/>',
        'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M4 4l16 16"/>',
    ];
@endphp

<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->class('flex-none') }}>{!! $paths[$name] !!}</svg>
