@props(['series' => [], 'unit' => 'jam', 'height' => 190])

{{--
    line-chart = grafik garis SVG (tanpa pustaka JavaScript, jadi ringan & offline).
    $series berbentuk: [ ['label' => 'Sen', 'hours' => 1.5], ... ]
    Kita tinggal menghitung koordinat titik, lalu menggambar garis + area di bawahnya.
--}}
@php
    $values = array_map(fn ($point) => (float) $point['hours'], $series);
    $labels = array_map(fn ($point) => $point['label'], $series);
    $count = count($values);
    $max = max(1.0, $values ? max($values) : 0);

    $width = 600;
    $padX = 34;
    $padY = 26;
    $baseline = $height - $padY;
    $step = $count > 1 ? ($width - $padX * 2) / ($count - 1) : 0;

    $points = [];
    foreach ($values as $index => $value) {
        $x = $padX + $index * $step;
        $y = $baseline - ($value / $max) * ($baseline - $padY);
        $points[] = [$x, $y];
    }

    $linePath = collect($points)
        ->map(fn ($point, $index) => ($index === 0 ? 'M' : 'L').round($point[0], 1).','.round($point[1], 1))
        ->implode(' ');

    $areaPath = $points
        ? $linePath.' L'.round(end($points)[0], 1).','.$baseline.' L'.round($points[0][0], 1).','.$baseline.' Z'
        : '';
@endphp

<div {{ $attributes->merge(['class' => 'line-chart']) }}>
    <svg viewBox="0 0 {{ $width }} {{ $height }}" preserveAspectRatio="none" role="img"
         aria-label="Grafik tren belajar 7 hari terakhir">
        {{-- garis bantu horizontal --}}
        @foreach ([0, 1, 2, 3] as $grid)
            @php $gy = $padY + $grid * (($baseline - $padY) / 3); @endphp
            <line x1="{{ $padX }}" x2="{{ $width - $padX }}" y1="{{ $gy }}" y2="{{ $gy }}" class="chart-grid" />
        @endforeach

        @if ($areaPath)
            <path d="{{ $areaPath }}" class="chart-area" />
            <path d="{{ $linePath }}" class="chart-line" />
            @foreach ($points as $index => $point)
                <circle cx="{{ round($point[0], 1) }}" cy="{{ round($point[1], 1) }}" r="4" class="chart-dot">
                    <title>{{ $labels[$index] }}: {{ $values[$index] }} {{ $unit }}</title>
                </circle>
            @endforeach
        @endif
    </svg>

    <div class="line-chart-labels">
        @foreach ($labels as $index => $label)
            <span title="{{ $values[$index] }} {{ $unit }}">{{ $label }}</span>
        @endforeach
    </div>
</div>
