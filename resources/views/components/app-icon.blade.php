@props(['name' => 'home'])

{{--
    app-icon = komponen ikon sederhana (SVG) yang bisa dipanggil dengan nama.
    Contoh: <x-app-icon name="bell" />
    Semua ikon memakai gaya garis (stroke) agar seragam dan mudah diwarnai.
--}}
@php
    $icons = [
        'home' => '<path d="M3 10.5 12 4l9 6.5"/><path d="M5 9.5V20h14V9.5"/>',
        'kanban' => '<rect x="3" y="4" width="5" height="16" rx="1.5"/><rect x="9.5" y="4" width="5" height="12" rx="1.5"/><rect x="16" y="4" width="5" height="8" rx="1.5"/>',
        'clock' => '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>',
        'spark' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'user' => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c1.5-3.5 4-5 7-5s5.5 1.5 7 5"/>',
        'users' => '<circle cx="9" cy="8" r="3"/><path d="M3 19c1.2-3 3.3-4.5 6-4.5s4.8 1.5 6 4.5"/><path d="M16 5.5a3 3 0 0 1 0 5.6"/><path d="M18 14c2 .6 3.2 2 4 5"/>',
        'layers' => '<path d="m12 3 8 4.5-8 4.5-8-4.5z"/><path d="m4 12 8 4.5 8-4.5"/><path d="m4 16.5 8 4.5 8-4.5"/>',
        'logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 12H3"/><path d="m6 8-4 4 4 4"/>',
        'bell' => '<path d="M6 9a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6"/><path d="M10 19a2 2 0 0 0 4 0"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M4 20h4l10-10-4-4L4 16z"/><path d="m14 6 4 4"/>',
        'trash' => '<path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M6 7l1 13h10l1-13"/>',
        'check' => '<path d="m5 13 4 4L19 7"/>',
        'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'alert' => '<path d="M12 3 2 20h20z"/><path d="M12 10v4"/><path d="M12 17h.01"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9h18M8 3v4M16 3v4"/>',
        'book' => '<path d="M4 5a2 2 0 0 1 2-2h12v16H6a2 2 0 0 0-2 2z"/><path d="M4 19h14"/>',
        'chart' => '<path d="M4 20V10M10 20V4M16 20v-7"/><path d="M2 20h20"/>',
        'target' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3.5"/>',
        'flame' => '<path d="M12 3c3 4 5 6 5 9a5 5 0 0 1-10 0c0-1.5.8-2.6 1.6-3.6"/>',
        'bulb' => '<path d="M9 18h6"/><path d="M10 21h4"/><path d="M12 3a6 6 0 0 0-4 10.5V16h8v-2.5A6 6 0 0 0 12 3z"/>',
        'arrow' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'send' => '<path d="M4 12 20 4l-6 16-3-7z"/>',
        'filter' => '<path d="M3 5h18l-7 8v6l-4-2v-4z"/>',
        'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off' => '<path d="m3 3 18 18"/><path d="M10.6 10.6a3 3 0 0 0 4.2 4.2"/><path d="M9.9 4.6A10.5 10.5 0 0 1 12 4.4c6.5 0 10 7.6 10 7.6a17 17 0 0 1-3.2 4.2"/><path d="M6.6 6.6A17 17 0 0 0 2 12s3.5 7.6 10 7.6a10.4 10.4 0 0 0 4.3-.9"/>',
    ];
@endphp

<svg {{ $attributes->merge([
    'class' => 'icon',
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '1.8',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
]) }}>{!! $icons[$name] ?? $icons['home'] !!}</svg>
