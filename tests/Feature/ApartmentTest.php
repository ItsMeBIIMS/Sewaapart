<?php

namespace Tests\Feature;

use App\Models\Apartment;
use App\Models\ApartmentImage;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApartmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_apartments_and_observation_status(): void
    {
        $available = Apartment::factory()->create([
            'name' => 'Apartemen Tersedia Indah',
            'status' => 'available',
        ]);

        $observasi = Apartment::factory()->create([
            'name' => 'Apartemen Observasi Baru',
            'status' => 'observation',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Apartemen Tersedia Indah');
        $response->assertSee('Apartemen Observasi Baru');
        $response->assertSee('Observasi');
    }

    public function test_apartments_can_be_filtered_by_observation_status(): void
    {
        Apartment::factory()->create([
            'name' => 'Unit Tersedia',
            'status' => 'available',
        ]);

        Apartment::factory()->create([
            'name' => 'Unit Dalam Observasi',
            'status' => 'observation',
        ]);

        $response = $this->get('/?status=observation');

        $response->assertStatus(200);
        $response->assertSee('Unit Dalam Observasi');
        $response->assertDontSee('Unit Tersedia');
    }

    public function test_apartment_detail_page_loads_with_whatsapp_inquiry(): void
    {
        $apartment = Apartment::factory()->create([
            'name' => 'Apartemen Mewah Kuningan',
            'status' => 'observation',
        ]);

        $response = $this->get('/apartments/'.$apartment->id);

        $response->assertStatus(200);
        $response->assertSee('Apartemen Mewah Kuningan');
        $response->assertSee('Dalam Observasi');
        $response->assertSee('Pilih Pertanyaan');
        $response->assertSee('Kirim Pertanyaan via WhatsApp');
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_dashboard_and_see_observation_stats(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Apartment::factory()->count(2)->create(['status' => 'observation']);
        Apartment::factory()->count(3)->create(['status' => 'available']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dalam Observasi');
        $response->assertSee('Total Apartemen');
    }

    public function test_admin_can_update_apartment_status_to_observation(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $apartment = Apartment::factory()->create(['status' => 'available']);

        $response = $this->actingAs($admin)
            ->patch("/admin/apartments/{$apartment->id}/status", [
                'status' => 'observation',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('apartments', [
            'id' => $apartment->id,
            'status' => 'observation',
        ]);
    }

    public function test_admin_and_staff_can_filter_apartments_by_status(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $aptAvailable = Apartment::factory()->create([
            'name' => 'Unit Grand Tersedia',
            'status' => 'available',
        ]);
        $aptObservation = Apartment::factory()->create([
            'name' => 'Unit Tower Observasi',
            'status' => 'observation',
        ]);
        $aptRented = Apartment::factory()->create([
            'name' => 'Unit Deluxe Disewa',
            'status' => 'rented',
        ]);

        // Filter status = observation by Admin
        $responseAdmin = $this->actingAs($admin)->get(route('admin.apartments.index', ['status' => 'observation']));
        $responseAdmin->assertOk();
        $responseAdmin->assertSee('Unit Tower Observasi');
        $responseAdmin->assertDontSee('Unit Grand Tersedia');
        $responseAdmin->assertDontSee('Unit Deluxe Disewa');
        $responseAdmin->assertSee('Semua Status');
        $responseAdmin->assertSee('Tersedia');
        $responseAdmin->assertSee('Observasi');

        // Filter status = rented by Staff
        $responseStaff = $this->actingAs($staff)->get(route('admin.apartments.index', ['status' => 'rented']));
        $responseStaff->assertOk();
        $responseStaff->assertSee('Unit Deluxe Disewa');
        $responseStaff->assertDontSee('Unit Grand Tersedia');
        $responseStaff->assertDontSee('Unit Tower Observasi');
    }

    public function test_admin_can_search_apartments_by_keyword(): void
    {
        $admin = User::factory()->admin()->create();

        Apartment::factory()->create(['name' => 'Apartemen Melati Sudirman', 'status' => 'available']);
        Apartment::factory()->create(['name' => 'Apartemen Mawar Thamrin', 'status' => 'available']);

        $response = $this->actingAs($admin)->get(route('admin.apartments.index', ['search' => 'Melati']));
        $response->assertOk();
        $response->assertSee('Apartemen Melati Sudirman');
        $response->assertDontSee('Apartemen Mawar Thamrin');
    }

    public function test_non_admin_user_cannot_login(): void
    {
        $regularUser = User::factory()->regular()->create([
            'email' => 'biasa@example.com',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => 'biasa@example.com',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_booking_submission_stores_rental_duration(): void
    {
        $apartment = Apartment::factory()->create();

        $response = $this->post('/bookings', [
            'apartment_id' => $apartment->id,
            'name' => 'Calon Penyewa',
            'email' => 'penyewa@example.com',
            'phone' => '081234567890',
            'rental_duration' => '6 Bulan',
            'message' => 'Catatan sewa',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'apartment_id' => $apartment->id,
            'name' => 'Calon Penyewa',
            'rental_duration' => '6 Bulan',
        ]);
    }

    public function test_admin_can_export_bookings_to_excel_csv(): void
    {
        $admin = User::factory()->admin()->create();
        $apartment = Apartment::factory()->create(['name' => 'Apartemen Eksklusif']);
        Booking::factory()->create([
            'apartment_id' => $apartment->id,
            'name' => 'Penyewa Export Test',
            'rental_duration' => '1 Tahun (12 Bulan)',
        ]);

        $response = $this->actingAs($admin)->get('/admin/bookings/export');

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
        $this->assertTrue(str_contains($response->headers->get('content-disposition'), 'attachment'));
    }

    public function test_admin_can_create_apartment_with_multiple_images_and_view_in_carousel(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $image1 = UploadedFile::fake()->image('living_room.jpg', 800, 600);
        $image2 = UploadedFile::fake()->image('bedroom.png', 800, 600);
        $image3 = UploadedFile::fake()->image('kitchen.webp', 800, 600);

        $response = $this->actingAs($admin)->post(route('admin.apartments.store'), [
            'name' => 'Apartemen Mewah 3 Foto',
            'description' => 'Apartemen dengan banyak foto.',
            'price' => 5000000,
            'type' => '2BR',
            'status' => 'available',
            'floor' => 12,
            'area_sqm' => 65.5,
            'address' => 'Jl. Jendral Sudirman Kav 21',
            'facilities' => ['AC', 'WiFi', 'Gym'],
            'images' => [$image1, $image2, $image3],
        ]);

        $response->assertRedirect(route('admin.apartments.index'));

        $apartment = Apartment::where('name', 'Apartemen Mewah 3 Foto')->first();
        $this->assertNotNull($apartment);
        $this->assertCount(3, $apartment->images);

        $primaryImage = $apartment->images()->where('is_primary', true)->first();
        $this->assertNotNull($primaryImage);

        foreach ($apartment->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }

        // Check public show page renders carousel with multiple images
        $showResponse = $this->get(route('apartments.show', $apartment));
        $showResponse->assertOk();
        $showResponse->assertSee('Foto <strong x-text="active + 1"></strong> / 3', false);
        $showResponse->assertSee('next()', false);
        $showResponse->assertSee('prev()', false);
    }

    public function test_admin_can_delete_apartment_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $apartment = Apartment::factory()->create();

        $imageFile = UploadedFile::fake()->image('photo_to_delete.jpg');
        $path = $imageFile->store('apartments', 'public');

        $image = ApartmentImage::create([
            'apartment_id' => $apartment->id,
            'image_path' => $path,
            'is_primary' => true,
        ]);

        Storage::disk('public')->assertExists($path);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.apartments.images.destroy', [$apartment, $image]));
        $deleteResponse->assertRedirect();

        $this->assertDatabaseMissing('apartment_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
