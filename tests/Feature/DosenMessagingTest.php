<?php

namespace Tests\Feature;

use App\Livewire\Dosen\Monitoring;
use App\Livewire\Dosen\StudentDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Test alur pesan bimbingan dosen.
 *
 * Latar belakang: dulu kedua komponen memakai route('pesan') yang tidak ada,
 * sehingga mengirim pesan menghasilkan 500 setelah data pesan tersimpan.
 * Test ini menjaga agar kesalahan itu tidak muncul lagi.
 */
class DosenMessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_bisa_mengirim_pesan_dari_halaman_pemantauan(): void
    {
        $dosen = User::factory()->dosen()->create();
        $student = User::factory()->mahasiswa()->create();
        $dosen->mentoredStudents()->attach($student->id);

        Livewire::actingAs($dosen)
            ->test(Monitoring::class)
            ->call('openMessage', $student->id)
            ->set('subject', 'Bimbingan belajar')
            ->set('body', 'Mohon atur ulang jadwal belajarmu.')
            ->call('sendMessage')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('guidance_messages', [
            'dosen_id' => $dosen->id,
            'mahasiswa_id' => $student->id,
            'subject' => 'Bimbingan belajar',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $student->id,
            'link' => route('student.messages'),
        ]);
    }

    public function test_dosen_bisa_mengirim_pesan_dari_halaman_detail_mahasiswa(): void
    {
        $dosen = User::factory()->dosen()->create();
        $student = User::factory()->mahasiswa()->create();
        $dosen->mentoredStudents()->attach($student->id);

        Livewire::actingAs($dosen)
            ->test(StudentDetail::class, ['user' => $student])
            ->call('openMessage')
            ->set('subject', 'Arahan tugas')
            ->set('body', 'Kerjakan tugas Basis Data lebih dulu.')
            ->call('sendMessage')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('guidance_messages', [
            'dosen_id' => $dosen->id,
            'mahasiswa_id' => $student->id,
            'subject' => 'Arahan tugas',
        ]);
    }
}