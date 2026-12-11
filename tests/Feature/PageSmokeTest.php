<?php

namespace Tests\Feature;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test "asap": memastikan setiap halaman utama bisa dibuka (status 200)
 * oleh peran yang berhak. Ini menangkap error di view/template.
 */
class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_mahasiswa_bisa_dibuka(): void
    {
        ProgramStudy::factory()->create();
        $student = User::factory()->mahasiswa()->create();

        foreach (['/belajar', '/tugas', '/study-log', '/ai-advisor', '/pesan', '/profil'] as $url) {
            $this->actingAs($student)->get($url)->assertOk();
        }
    }

    public function test_semua_halaman_dosen_bisa_dibuka(): void
    {
        $dosen = User::factory()->dosen()->create();
        $student = User::factory()->mahasiswa()->create();
        $dosen->mentoredStudents()->attach($student->id);

        $this->actingAs($dosen)->get('/pemantauan')->assertOk();
        $this->actingAs($dosen)->get('/pemantauan/'.$student->id)->assertOk();
        $this->actingAs($dosen)->get('/profil')->assertOk();
    }

    public function test_semua_halaman_admin_bisa_dibuka(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/pengguna')->assertOk();
        $this->actingAs($admin)->get('/master-data')->assertOk();
        $this->actingAs($admin)->get('/profil')->assertOk();
    }
}
