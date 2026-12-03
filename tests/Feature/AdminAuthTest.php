<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_protected_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.menus.index'))->assertRedirect(route('login'));
        $this->get(route('admin.articles.index'))->assertRedirect(route('login'));
        $this->get(route('admin.company-profiles.index'))->assertRedirect(route('login'));
        $this->get(route('admin.galleries.index'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.menus'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_with_hashed_password_and_logout(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Ruang Seduh',
            'email' => 'admin@ruangseduh.test',
            'password' => Hash::make('password123'),
        ]);

        $this->get(route('login'))->assertOk();

        $this->post(route('login.process'), [
            'email' => 'admin@ruangseduh.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.process'), [
            'email' => 'admin@ruangseduh.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_user_id', $admin->id);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin Ruang Seduh');

        $this->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionMissing('admin_user_id');

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_form_requires_valid_email_and_password(): void
    {
        $this->post(route('login.process'), [
            'email' => 'not-an-email',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);
    }
}
