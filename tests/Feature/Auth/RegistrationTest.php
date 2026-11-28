<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_is_disabled_and_redirects_to_login(): void
    {
        $response = $this->get('/register');
        $response->assertRedirect(route('login'));

        $postResponse = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $postResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_kepala_admin_can_create_new_admin_accounts(): void
    {
        $kepala = User::factory()->kepala()->create();

        $response = $this->actingAs($kepala)->post('/admin/users', [
            'name' => 'Bulu',
            'email' => 'bulu@example.com',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Bulu',
            'email' => 'bulu@example.com',
            'role' => 'admin',
            'is_admin' => true,
        ]);
    }

    public function test_regular_admin_can_access_users_page_and_create_staff_but_cannot_create_admin(): void
    {
        $admin = User::factory()->admin()->create();

        // Regular admin can access the user management index
        $indexResponse = $this->actingAs($admin)->get('/admin/users');
        $indexResponse->assertOk();

        // Regular admin can create a staff member
        $staffResponse = $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Staff Baru',
            'email' => 'staffbaru@example.com',
            'role' => 'staff',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $staffResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Staff Baru',
            'email' => 'staffbaru@example.com',
            'role' => 'staff',
        ]);

        // Regular admin CANNOT create an admin account (validation fails)
        $invalidResponse = $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Admin Baru',
            'email' => 'adminbaru@example.com',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $invalidResponse->assertSessionHasErrors('role');
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $staff = User::factory()->staff()->create();

        $response = $this->actingAs($staff)->get('/admin/users');
        $response->assertStatus(403);
    }
}
