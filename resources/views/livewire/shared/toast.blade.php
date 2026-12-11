<div>
    {{-- Toast tampil saat ada event 'notify' dari komponen lain. Menghilang sendiri setelah 3,5 detik. --}}
    @if ($message)
        <div class="toast toast-{{ $type }}"
             wire:key="toast-{{ md5($message.$type) }}"
             x-data
             x-init="setTimeout(() => $wire.dismiss(), 3500)"
             role="status">
            <x-app-icon :name="$type === 'warning' ? 'alert' : 'check'" />
            <span>{{ $message }}</span>
            <button type="button" class="icon-btn" wire:click="dismiss" aria-label="Tutup">
                <x-app-icon name="x" />
            </button>
        </div>
    @endif
</div>
