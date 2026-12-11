@props(['difficulty'])

@php
    // Ubah nilai difficulty menjadi warna badge yang sesuai.
    $tone = match ($difficulty) {
        'sulit' => 'rose',
        'mudah' => 'teal',
        default => 'accent',
    };
@endphp

<x-badge :tone="$tone">{{ ucfirst($difficulty) }}</x-badge>
