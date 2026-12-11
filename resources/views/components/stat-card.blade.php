@props([
    'label' => '',
    'value' => '',
    'hint' => null,
    'icon' => 'chart',
    'tone' => 'default',
])

{{-- stat-card = kotak kecil penampil satu angka penting (mis. "12 jam belajar"). --}}
<div class="stat stat-{{ $tone }}">
    <span class="stat-icon"><x-app-icon :name="$icon" /></span>
    <div class="stat-text">
        <span class="stat-value tabular">{{ $value }}</span>
        <span class="stat-label">{{ $label }}</span>
        @if ($hint)
            <span class="stat-hint">{{ $hint }}</span>
        @endif
    </div>
</div>
