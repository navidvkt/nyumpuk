<?php

namespace App\Livewire\Student;

use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * MessageInbox = kotak pesan mahasiswa dari dosen wali.
 *
 * REALTIME: view memakai "wire:poll.5s". Jadi ketika dosen mengirim pesan
 * bimbingan, mahasiswa melihatnya muncul sendiri dalam beberapa detik.
 */
#[Title('Pesan Dosen')]
class MessageInbox extends Component
{
    /** ID pesan yang sedang dibuka (dibaca). */
    public ?int $openId = null;

    /** Buka pesan: tandai sudah dibaca dan tampilkan isinya. */
    public function open(int $id): void
    {
        $message = auth()->user()->guidanceReceived()->findOrFail($id);

        if (! $message->isRead()) {
            $message->update(['read_at' => now()]);
        }

        $this->openId = $id;
    }

    public function close(): void
    {
        $this->openId = null;
    }

    public function render()
    {
        $messages = auth()->user()->guidanceReceived()
            ->with('dosen')
            ->latest()
            ->get();

        return view('livewire.student.message-inbox', [
            'messages' => $messages,
            'opened' => $this->openId === null
                ? null
                : $messages->firstWhere('id', $this->openId),
        ]);
    }
}
