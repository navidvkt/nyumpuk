<?php

namespace App\Livewire\Shared;

use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Toast = pesan singkat yang muncul lalu hilang sendiri (mis. "Tugas disimpan").
 *
 * Komponen lain memanggilnya lewat event:
 *   $this->dispatch('notify', message: 'Tugas disimpan.', type: 'success');
 *
 * #[On('notify')] membuat method show() dijalankan saat event itu diterima.
 */
class Toast extends Component
{
    public ?string $message = null;

    public string $type = 'success';

    #[On('notify')]
    public function show(string $message, string $type = 'success'): void
    {
        $this->message = $message;
        $this->type = $type;
    }

    /** Dipanggil (otomatis) oleh view setelah beberapa detik untuk menyembunyikan toast. */
    public function dismiss(): void
    {
        $this->message = null;
    }

    public function render()
    {
        return view('livewire.shared.toast');
    }
}
