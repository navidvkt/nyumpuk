<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test pembatasan akses berdasarkan peran (middleware EnsureRole).
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/belajar')->assertRedirect(route('login'));
    }

    public function test_mahasiswa_bisa_membuka_beranda(): void
    {
        $student = User::factory()->mahasiswa()->create();

        $this->actingAs($student)->get('/belajar')->assertOk();
    }

    public function test_mahasiswa_tidak_bisa_membuka_halaman_admin(): void
    {
        $student = User::factory()->mahasiswa()->create();

        $this->actingAs($student)->get('/pengguna')->assertForbidden();
    }

    public function test_dosen_tidak_bisa_membuka_halaman_mahasiswa(): void
    {
        $dosen = User::factory()->dosen()->create();

        $this->actingAs($dosen)->get('/tugas')->assertForbidden();
    }

    public function test_admin_bisa_membuka_kelola_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/pengguna')->assertOk();
    }

    public function test_dosen_hanya_melihat_mahasiswa_bimbingannya(): void
    {
        $dosen = User::factory()->dosen()->create();
        $lain = User::factory()->mahasiswa()->create();
        $bimbingan = User::factory()->mahasiswa()->create();
        $dosen->mentoredStudents()->attach($bimbingan->id);

        // Mahasiswa yang bukan bimbingannya -> 404.
        $this->actingAs($dosen)->get('/pemantauan/'.$lain->id)->assertNotFound();

        // Mahasiswa bimbingannya -> OK.
        $this->actingAs($dosen)->get('/pemantauan/'.$bimbingan->id)->assertOk();
    }
}
