<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test alur autentikasi: registrasi, login, dan blokir akun nonaktif.
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_bisa_dibuka(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
    }

    public function test_mahasiswa_bisa_mendaftar_dan_langsung_masuk(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Aminah',
            'nim' => '20231234',
            'email' => 'siti@nyumpuk.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'siti@nyumpuk.test', 'role' => 'mahasiswa']);
    }

    public function test_login_gagal_dengan_kata_sandi_salah(): void
    {
        $user = User::factory()->mahasiswa()->create(['email' => 'andi@nyumpuk.test']);

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $user = User::factory()->mahasiswa()->create([
            'email' => 'nonaktif@nyumpuk.test',
            'is_active' => false,
        ]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
