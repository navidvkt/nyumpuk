@props(['title' => 'Belum ada data', 'hint' => null, 'icon' => 'book'])

{{-- empty-state = tampilan saat data masih kosong (lebih ramah daripada tabel kosong). --}}
<div class="empty">
    <span class="empty-icon"><x-app-icon :name="$icon" /></span>
    <strong>{{ $title }}</strong>
    @if ($hint)
        <p class="muted">{{ $hint }}</p>
    @endif
    {{ $slot }}
</div>
