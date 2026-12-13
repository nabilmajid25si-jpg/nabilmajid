<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_to_login_from_admin_resources(): void
    {
        $this->get(route('user.index'))->assertRedirect(route('login'));
        $this->get(route('product.index'))->assertRedirect(route('login'));
    }

    public function test_login_success_redirects_to_dashboard_and_stores_last_login(): void
    {
        $user = User::factory()->create(['email' => 'a@example.com', 'role' => 'Admin']);

        $this->post(route('login.process'), ['email' => 'a@example.com', 'password' => 'password'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('last_login');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'a@example.com']);

        $this->from(route('login'))
            ->post(route('login.process'), ['email' => 'a@example.com', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logged_in_user_cannot_open_login_page(): void
    {
        $this->actingAs($this->userWithRole('Pelanggan'))
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_shows_logged_in_user_name_and_logout_form(): void
    {
        $user = $this->userWithRole('Pelanggan');

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee(route('logout'));
    }

    public function test_logout_requires_post_and_ends_session(): void
    {
        $this->actingAs($this->userWithRole('Mitra'))
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get('/logout')->assertStatus(404);
    }

    public function test_only_super_admin_can_manage_users(): void
    {
        $this->actingAs($this->userWithRole('Admin'))->get(route('user.index'))->assertOk();
        $this->actingAs($this->userWithRole('Mitra'))->get(route('user.index'))->assertForbidden();
        $this->actingAs($this->userWithRole('Pelanggan'))->get(route('user.index'))->assertForbidden();
    }

    public function test_mitra_can_open_operational_data_but_pelanggan_cannot(): void
    {
        $this->actingAs($this->userWithRole('Mitra'))->get(route('product.index'))->assertOk();
        $this->actingAs($this->userWithRole('Pelanggan'))->get(route('product.index'))->assertForbidden();
    }

    public function test_super_admin_can_create_user_with_role(): void
    {
        $this->actingAs($this->userWithRole('Admin'))
            ->post(route('user.store'), [
                'name' => 'Baru', 'email' => 'baru@example.com',
                'password' => 'password123', 'password_confirmation' => 'password123',
                'role' => 'Mitra',
            ])->assertRedirect(route('user.index'));

        $this->assertDatabaseHas('users', ['email' => 'baru@example.com', 'role' => 'Mitra']);
    }

    public function test_invalid_role_is_rejected(): void
    {
        $this->actingAs($this->userWithRole('Admin'))
            ->post(route('user.store'), [
                'name' => 'X', 'email' => 'x@example.com',
                'password' => 'password123', 'password_confirmation' => 'password123',
                'role' => 'Hacker',
            ])->assertSessionHasErrors('role');
    }

    public function test_register_always_creates_pelanggan(): void
    {
        $this->post(route('register.process'), [
            'name' => 'Reg', 'email' => 'reg@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'role' => 'Admin',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', ['email' => 'reg@example.com', 'role' => 'Pelanggan']);
    }

    public function test_forgot_password_resets_with_new_password(): void
    {
        User::factory()->create(['email' => 'lupa@example.com']);

        $this->get(route('password.request'))->assertOk();

        $this->post(route('password.update'), [
            'email' => 'lupa@example.com',
            'password' => 'passwordbaru1', 'password_confirmation' => 'passwordbaru1',
        ])->assertRedirect(route('login'));

        $this->post(route('login.process'), ['email' => 'lupa@example.com', 'password' => 'passwordbaru1'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_forgot_password_rejects_unknown_email(): void
    {
        $this->post(route('password.update'), [
            'email' => 'tidakada@example.com',
            'password' => 'passwordbaru1', 'password_confirmation' => 'passwordbaru1',
        ])->assertSessionHasErrors('email');
    }

    public function test_role_name_is_shown_in_header(): void
    {
        $this->actingAs($this->userWithRole('Mitra'))->get(route('dashboard'))->assertSee('Mitra');
    }
}
