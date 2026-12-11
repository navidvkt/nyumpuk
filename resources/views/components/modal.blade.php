@props(['title' => null, 'wide' => false])

{{--
    modal = jendela dialog di tengah layar.
    Pemakaian: bungkus dengan @if ($showModal) ... @endif di halaman pemanggil.
    Tombol tutup memanggil method Livewire (mis. wire:click="closeModal").
--}}
<div class="modal-backdrop" wire:key="modal" @keydown.escape.window="$wire.closeModal()">
    <div class="modal {{ $wide ? 'modal-wide' : '' }}" role="dialog" aria-modal="true">
        @if ($title)
            <div class="modal-head">
                <h2>{{ $title }}</h2>
                <button type="button" class="icon-btn" wire:click="closeModal" aria-label="Tutup">
                    <x-app-icon name="x" />
                </button>
            </div>
        @endif

        {{ $slot }}
    </div>
</div>
