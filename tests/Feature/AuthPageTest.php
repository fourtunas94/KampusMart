<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_routes_share_the_switchable_auth_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.index')
            ->assertSee('data-active-form="login"', false)
            ->assertSee('id="login-panel"', false)
            ->assertSee('id="register-panel"', false)
            ->assertSee('action="'.route('login').'"', false)
            ->assertSee('action="'.route('register').'"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertViewIs('auth.index')
            ->assertSee('data-active-form="register"', false)
            ->assertSee('id="login-tab"', false)
            ->assertSee('id="register-tab"', false);
    }

    public function test_registration_still_creates_a_general_user_and_returns_to_login(): void
    {
        $this->post(route('register'), [
            'jenis_pengguna' => 'umum',
            'nama_lengkap' => 'New KampusMart User',
            'email' => 'new-user@example.test',
            'nomor_hp' => '081234567890',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'new-user@example.test',
            'nama_lengkap' => 'New KampusMart User',
            'status_akun' => 'disetujui',
        ]);
    }
}
