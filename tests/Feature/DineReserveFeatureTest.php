<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Menu;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\RestaurantSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DineReserveFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private User $otherCustomer;
    private DiningTable $tableA;
    private DiningTable $tableB;
    private DiningTable $maintenanceTable;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        RestaurantSetting::create([
            'restaurant_name' => 'DineReserve Kitchen',
            'opening_time' => '10:00:00',
            'closing_time' => '22:00:00',
            'reservation_duration_minutes' => 120,
            'dp_amount' => 50000,
            'bank_name' => 'BCA',
            'bank_account_number' => '8801234567',
            'bank_account_holder' => 'PT DineReserve',
            'cancellation_hours_before' => 2,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@dinereserve.test',
            'phone' => '081200000001',
            'password' => Hash::make('Admin12345!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->customer = User::create([
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'phone' => '081200000002',
            'password' => Hash::make('Customer123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->otherCustomer = User::create([
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'phone' => '081200000003',
            'password' => Hash::make('Customer123!'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->category = Category::create([
            'name' => 'Makanan Utama',
            'is_active' => true,
        ]);

        $this->tableA = DiningTable::create([
            'table_number' => 'T01',
            'capacity' => 4,
            'location' => 'Indoor',
            'status' => DiningTable::STATUS_AVAILABLE,
        ]);

        $this->tableB = DiningTable::create([
            'table_number' => 'T02',
            'capacity' => 4,
            'location' => 'Outdoor',
            'status' => DiningTable::STATUS_AVAILABLE,
        ]);

        $this->maintenanceTable = DiningTable::create([
            'table_number' => 'T03',
            'capacity' => 4,
            'location' => 'VIP',
            'status' => DiningTable::STATUS_MAINTENANCE,
        ]);
    }

    public function test_public_pages_load_successfully(): void
    {
        $menu = Menu::create([
            'category_id' => $this->category->id,
            'name' => 'Nasi Goreng Spesial',
            'price' => 55000,
            'availability' => Menu::AVAILABILITY_AVAILABLE,
            'is_featured' => true,
        ]);

        $this->get('/')->assertOk()->assertSee('DineReserve Kitchen');
        $this->get('/menus')->assertOk()->assertSee('Nasi Goreng Spesial');
        $this->get('/menus/' . $menu->id)->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
    }

    public function test_customer_can_register_and_cannot_escalate_role_to_admin(): void
    {
        $response = $this->post('/customer/register', [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.com',
            'phone' => '081234567899',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin', // upaya manipulasi role
        ]);

        $response->assertRedirect(route('customer.reservations.create'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->customer)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@dinereserve.test',
            'password' => 'Admin12345!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin)
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_admin_cannot_login_via_customer_login_page(): void
    {
        $this->post('/customer/login', [
            'email' => 'admin@dinereserve.test',
            'password' => 'Admin12345!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_crud_menu_and_rejects_negative_price(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->post('/admin/menus', [
                'category_id' => $this->category->id,
                'name' => 'Menu Negatif',
                'price' => -1000,
                'availability' => 'available',
            ])->assertSessionHasErrors('price');

        $this->actingAs($this->admin)
            ->post('/admin/menus', [
                'category_id' => $this->category->id,
                'name' => 'Salmon Teriyaki',
                'description' => 'Enak dan segar',
                'price' => 120000,
                'availability' => 'available',
                'image' => UploadedFile::fake()->image('salmon.jpg'),
            ])->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('name', 'Salmon Teriyaki')->firstOrFail();
        $this->assertNotNull($menu->image);

        $this->actingAs($this->admin)
            ->put('/admin/menus/' . $menu->id, [
                'category_id' => $this->category->id,
                'name' => 'Salmon Teriyaki Updated',
                'price' => 130000,
                'availability' => 'available',
            ])->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseHas('menus', ['name' => 'Salmon Teriyaki Updated']);

        $this->actingAs($this->admin)
            ->delete('/admin/menus/' . $menu->id)
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_guest_is_redirected_when_trying_to_reserve(): void
    {
        $this->get('/customer/reservations/create')
            ->assertRedirect(route('customer.login'));
    }

    public function test_customer_can_create_reservation_and_upload_dp_and_admin_verifies(): void
    {
        Storage::fake('public');
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->toDateString();

        // 1. Customer membuat reservasi
        $response = $this->actingAs($this->customer)->post('/customer/reservations', [
            'reservation_date' => $tomorrow,
            'start_time' => '12:00',
            'guest_count' => 3,
            'dining_table_id' => $this->tableA->id,
            'customer_notes' => 'Dekat jendela',
        ]);

        $reservation = Reservation::firstOrFail();
        $response->assertRedirect(route('customer.reservations.show', $reservation));
        $this->assertEquals(Reservation::STATUS_PENDING, $reservation->status);
        $this->assertEquals('50000.00', $reservation->dp_amount);

        // 2. Admin tidak boleh mengonfirmasi sebelum DP diverifikasi
        $this->actingAs($this->admin)->patch("/admin/reservations/{$reservation->id}/status", [
            'status' => 'confirmed',
        ])->assertSessionHas('error');

        // 3. Customer lain tidak boleh mengakses / upload DP untuk reservasi Budi
        $this->actingAs($this->otherCustomer)
            ->get("/customer/reservations/{$reservation->id}")
            ->assertForbidden();

        // 4. Upload file tidak valid ditolak
        $this->actingAs($this->customer)->post("/customer/reservations/{$reservation->id}/payments", [
            'payment_method' => 'bank_transfer',
            'sender_name' => 'Budi',
            'proof_image' => UploadedFile::fake()->create('script.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('proof_image');

        // 5. Customer mengunggah bukti DP valid
        $this->actingAs($this->customer)->post("/customer/reservations/{$reservation->id}/payments", [
            'payment_method' => 'bank_transfer',
            'sender_name' => 'Budi Santoso',
            'proof_image' => UploadedFile::fake()->image('bukti-dp.jpg'),
        ])->assertSessionHas('success');

        $payment = Payment::firstOrFail();
        $this->assertEquals(Payment::STATUS_WAITING_VERIFICATION, $payment->payment_status);

        // 5b. Akses file bukti DP melalui route aman: pemilik & admin boleh, customer lain ditolak
        $this->actingAs($this->customer)->get(route('payments.proof', $payment))->assertOk();
        $this->actingAs($this->admin)->get(route('payments.proof', $payment))->assertOk();
        $this->actingAs($this->otherCustomer)->get(route('payments.proof', $payment))->assertForbidden();

        // 6. Admin memverifikasi bukti DP -> status reservasi otomatis confirmed
        $this->actingAs($this->admin)->post("/admin/reservations/{$reservation->id}/payments/{$payment->id}/verify", [
            'action' => 'approve',
            'verification_notes' => 'Nominal sesuai',
        ])->assertSessionHas('success');

        $this->assertEquals(Payment::STATUS_VERIFIED, $payment->fresh()->payment_status);
        $this->assertEquals(Reservation::STATUS_CONFIRMED, $reservation->fresh()->status);

        // 7. Riwayat status tercatat
        $this->assertGreaterThanOrEqual(3, $reservation->statusHistories()->count());
    }

    public function test_reservation_prevents_overlap_but_allows_sequential_and_different_table(): void
    {
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->toDateString();

        // Reservasi pertama: 12:00 - 14:00 di Meja T01
        $this->actingAs($this->customer)->post('/customer/reservations', [
            'reservation_date' => $tomorrow,
            'start_time' => '12:00',
            'guest_count' => 2,
            'dining_table_id' => $this->tableA->id,
        ]);

        // Bentrok waktu (13:00 - 15:00 di meja yang sama) -> DITOLAK
        $this->actingAs($this->otherCustomer)->post('/customer/reservations', [
            'reservation_date' => $tomorrow,
            'start_time' => '13:00',
            'guest_count' => 2,
            'dining_table_id' => $this->tableA->id,
        ])->assertSessionHasErrors('reservation');

        // Berurutan tepat saat berakhir (14:00 - 16:00 di meja yang sama) -> DITERIMA
        $this->actingAs($this->otherCustomer)->post('/customer/reservations', [
            'reservation_date' => $tomorrow,
            'start_time' => '14:00',
            'guest_count' => 2,
            'dining_table_id' => $this->tableA->id,
        ])->assertSessionHasNoErrors();

        // Waktu sama di meja berbeda (12:00 - 14:00 di Meja T02) -> DITERIMA
        $this->actingAs($this->otherCustomer)->post('/customer/reservations', [
            'reservation_date' => $tomorrow,
            'start_time' => '12:00',
            'guest_count' => 2,
            'dining_table_id' => $this->tableB->id,
        ])->assertSessionHasNoErrors();

        $this->assertEquals(3, Reservation::count());
    }

    public function test_reservation_rejects_past_date_over_capacity_and_maintenance_table(): void
    {
        $yesterday = Carbon::now('Asia/Jakarta')->subDay()->toDateString();
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->toDateString();

        // Tanggal lampau
        $this->actingAs($this->customer)->post('/customer/reservations', [
            'reservation_date' => $yesterday,
            'start_time' => '12:00',
            'guest_count' => 2,
            'dining_table_id' => $this->tableA->id,
        ])->assertSessionHasErrors('reservation');

        // Melebihi kapasitas (kapasitas 4, tamu 6)
        $this->actingAs($this->customer)->post('/customer/reservations', [
            'reservation_date' => $tomorrow,
            'start_time' => '12:00',
            'guest_count' => 6,
            'dining_table_id' => $this->tableA->id,
        ])->assertSessionHasErrors('reservation');

        // Meja maintenance
        $this->actingAs($this->customer)->post('/customer/reservations', [
            'reservation_date' => $tomorrow,
            'start_time' => '12:00',
            'guest_count' => 2,
            'dining_table_id' => $this->maintenanceTable->id,
        ])->assertSessionHasErrors('reservation');

        $this->assertEquals(0, Reservation::count());
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->toDateString();

        $reservation = Reservation::create([
            'user_id' => $this->customer->id,
            'dining_table_id' => $this->tableA->id,
            'booking_code' => 'DR-2026-TEST01',
            'reservation_date' => $tomorrow,
            'start_time' => '12:00:00',
            'end_time' => '14:00:00',
            'guest_count' => 2,
            'dp_amount' => 50000,
            'status' => Reservation::STATUS_COMPLETED,
        ]);

        $this->actingAs($this->admin)->patch("/admin/reservations/{$reservation->id}/status", [
            'status' => 'seated',
        ])->assertSessionHas('error');

        $this->assertEquals(Reservation::STATUS_COMPLETED, $reservation->fresh()->status);
    }
}
