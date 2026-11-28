<?php

namespace Tests\Feature;

use App\Models\Apartment;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardAndUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_rental_trends_and_chart_data(): void
    {
        $admin = User::factory()->admin()->create();

        $apartment = Apartment::factory()->create();

        // Create some bookings in current month and last month
        Booking::create([
            'apartment_id' => $apartment->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '08123456789',
            'start_date' => now()->subMonth()->format('Y-m-d'),
            'end_date' => now()->subMonth()->addDays(5)->format('Y-m-d'),
            'rental_duration' => '5 Hari',
            'status' => 'approved',
            'created_at' => now()->subMonth(),
        ]);

        Booking::create([
            'apartment_id' => $apartment->id,
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '08987654321',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(10)->format('Y-m-d'),
            'rental_duration' => '10 Hari',
            'status' => 'approved',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('chartLabels');
        $response->assertViewHas('chartTotalBookings');
        $response->assertViewHas('chartApprovedBookings');
        $response->assertViewHas('trendStatus');
        $response->assertViewHas('currentMonthCount');
        $response->assertViewHas('lastMonthCount');
        $response->assertSee('rentalTrendChart');
        $response->assertSee('Grafik Tren Sewa');
    }

    public function test_kepala_can_create_admin_and_staff_users(): void
    {
        $kepala = User::factory()->kepala()->create();

        $createAdmin = $this->actingAs($kepala)->post(route('admin.users.store'), [
            'name' => 'Bulu Admin',
            'email' => 'bulu.admin@example.com',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $createAdmin->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'bulu.admin@example.com',
            'role' => 'admin',
        ]);

        $createStaff = $this->actingAs($kepala)->post(route('admin.users.store'), [
            'name' => 'Staff Baru',
            'email' => 'staff.baru@example.com',
            'role' => 'staff',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $createStaff->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'staff.baru@example.com',
            'role' => 'staff',
        ]);
    }

    public function test_regular_admin_can_only_create_staff(): void
    {
        $admin = User::factory()->admin()->create();

        // Regular admin creates staff -> success
        $createStaff = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Staff dari Admin',
            'email' => 'staff.admin@example.com',
            'role' => 'staff',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $createStaff->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'staff.admin@example.com', 'role' => 'staff']);

        // Regular admin attempts to create admin -> fails validation
        $createAdmin = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Admin Baru',
            'email' => 'admin.terlarang@example.com',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $createAdmin->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'admin.terlarang@example.com']);
    }

    public function test_regular_admin_cannot_edit_or_delete_non_staff(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $kepala = User::factory()->kepala()->create();
        $staff = User::factory()->staff()->create();

        // Attempt to edit other admin -> 403
        $this->actingAs($admin)->get(route('admin.users.edit', $otherAdmin))->assertStatus(403);
        $this->actingAs($admin)->put(route('admin.users.update', $otherAdmin), [
            'name' => 'Ubah Nama',
            'email' => $otherAdmin->email,
            'role' => 'staff',
        ])->assertStatus(403);

        // Attempt to delete kepala -> 403
        $this->actingAs($admin)->delete(route('admin.users.destroy', $kepala))->assertStatus(403);

        // Can edit staff -> success
        $this->actingAs($admin)->get(route('admin.users.edit', $staff))->assertOk();
        $updateStaff = $this->actingAs($admin)->put(route('admin.users.update', $staff), [
            'name' => 'Staff Terupdate',
            'email' => $staff->email,
            'role' => 'staff',
        ]);
        $updateStaff->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $staff->id, 'name' => 'Staff Terupdate']);

        // Can delete staff -> success
        $deleteStaff = $this->actingAs($admin)->delete(route('admin.users.destroy', $staff));
        $deleteStaff->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_kepala_can_create_another_kepala_account(): void
    {
        $kepala = User::factory()->kepala()->create();

        $createKepala = $this->actingAs($kepala)->post(route('admin.users.store'), [
            'name' => 'Kepala Kedua',
            'email' => 'kepala2@example.com',
            'role' => 'kepala',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $createKepala->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Kepala Kedua',
            'email' => 'kepala2@example.com',
            'role' => 'kepala',
            'is_admin' => true,
        ]);
    }

    public function test_admin_and_kepala_can_edit_contact_settings_and_staff_cannot(): void
    {
        $kepala = User::factory()->kepala()->create();
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        // 1. Staff is forbidden
        $this->actingAs($staff)->get(route('admin.contact.edit'))->assertStatus(403);
        $this->actingAs($staff)->put(route('admin.contact.update'), [
            'email' => 'hacked@example.com',
            'phone' => '12345',
            'address' => 'Nowhere',
        ])->assertStatus(403);

        // 2. Regular Admin can view and update contacts
        $this->actingAs($admin)->get(route('admin.contact.edit'))->assertOk();
        $updateByAdmin = $this->actingAs($admin)->put(route('admin.contact.update'), [
            'email' => 'cs.admin@sewaapart.com',
            'phone' => '(021) 9999-8888',
            'whatsapp' => '089999999999',
            'address' => 'Bandung, Indonesia',
            'description' => 'Apartemen nyaman dan strategis.',
        ]);
        $updateByAdmin->assertRedirect(route('admin.contact.edit'));
        $this->assertDatabaseHas('contact_settings', [
            'email' => 'cs.admin@sewaapart.com',
            'phone' => '(021) 9999-8888',
            'address' => 'Bandung, Indonesia',
        ]);

        // 3. Kepala can view and update contacts
        $this->actingAs($kepala)->get(route('admin.contact.edit'))->assertOk();
        $updateByKepala = $this->actingAs($kepala)->put(route('admin.contact.update'), [
            'email' => 'halo@sewaapart.com',
            'phone' => '(021) 5555-4444',
            'whatsapp' => '081122334455',
            'address' => 'Jakarta Selatan, Indonesia',
            'description' => 'Sewa apartemen aman dan terpercaya se-Indonesia.',
        ]);
        $updateByKepala->assertRedirect(route('admin.contact.edit'));
        $this->assertDatabaseHas('contact_settings', [
            'email' => 'halo@sewaapart.com',
            'phone' => '(021) 5555-4444',
            'address' => 'Jakarta Selatan, Indonesia',
        ]);

        // 4. Public homepage footer displays updated contacts
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('halo@sewaapart.com');
        $homeResponse->assertSee('(021) 5555-4444');
        $homeResponse->assertSee('Jakarta Selatan, Indonesia');
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($staff)->get(route('admin.users.create'))->assertStatus(403);
    }
}
