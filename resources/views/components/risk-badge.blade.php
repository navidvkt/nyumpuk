@props(['level'])

@php
    // Ubah level risiko (dari StudentAnalytics) menjadi badge berwarna.
    [$tone, $label] = match ($level) {
        'tinggi' => ['danger', 'Risiko tinggi'],
        'sedang' => ['warning', 'Perlu dipantau'],
        default => ['success', 'Aman'],
    };
@endphp

<x-badge :tone="$tone">{{ $label }}</x-badge>
