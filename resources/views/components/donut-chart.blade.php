@props(['segments' => [], 'centerLabel' => null])

{{--
    donut-chart = grafik cincin SVG untuk menunjukkan proporsi (mis. status tugas).
    $segments berbentuk: [ ['label' => 'Selesai', 'value' => 3, 'tone' => 'teal'], ... ]
    Tiap segmen digambar sebagai bagian lingkaran memakai stroke-dasharray.
--}}
@php
    $total = array_sum(array_map(fn ($segment) => (int) $segment['value'], $segments));
    $radius = 54;
    $circumference = 2 * M_PI * $radius;
    $offset = 0.0;

    $parts = [];
    foreach ($segments as $segment) {
        $length = $total > 0 ? ($segment['value'] / $total) * $circumference : 0;
        $parts[] = [
            'length' => $length,
            'offset' => -$offset,
            'tone' => $segment['tone'] ?? 'muted',
        ];
        $offset += $length;
    }
@endphp

<div {{ $attributes->merge(['class' => 'donut-chart']) }}>
    <svg viewBox="0 0 140 140" role="img" aria-label="Grafik proporsi">
        <g transform="rotate(-90 70 70)">
            <circle cx="70" cy="70" r="{{ $radius }}" class="donut-track" />
            @foreach ($parts as $part)
                @if ($part['length'] > 0)
                    <circle cx="70" cy="70" r="{{ $radius }}"
                            class="donut-seg tone-{{ $part['tone'] }}"
                            stroke-dasharray="{{ round($part['length'], 2) }} {{ round($circumference - $part['length'], 2) }}"
                            stroke-dashoffset="{{ round($part['offset'], 2) }}" />
                @endif
            @endforeach
        </g>
        <text x="70" y="68" text-anchor="middle" class="donut-total">{{ $total }}</text>
        <text x="70" y="86" text-anchor="middle" class="donut-caption">{{ $centerLabel ?? 'total' }}</text>
    </svg>

    <ul class="donut-legend">
        @foreach ($segments as $segment)
            <li>
                <span class="legend-dot tone-{{ $segment['tone'] ?? 'muted' }}"></span>
                <span class="legend-label">{{ $segment['label'] }}</span>
                <strong class="tabular">{{ $segment['value'] }}</strong>
            </li>
        @endforeach
    </ul>
</div>
