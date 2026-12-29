<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Menu;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\ReservationStatusHistory;
use App\Models\RestaurantSetting;
use App\Models\TableFeature;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder mengisi data awal development untuk DineReserve:
 * - Akun Admin & Customer demo
 * - Pengaturan restoran & rekening pembayaran DP
 * - Kategori & katalog menu contoh
 * - Meja makan & fitur meja
 * - Contoh data reservasi beserta pembayaran DP
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Customer demo (harus diganti di lingkungan produksi)
        $admin = User::updateOrCreate(
            ['email' => 'admin@dinereserve.test'],
            [
                'name' => 'Admin DineReserve',
                'phone' => '081234567890',
                'password' => Hash::make('Admin12345!'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081298765432',
                'password' => Hash::make('Customer123!'),
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'siti@example.com'],
            [
                'name' => 'Siti Rahma',
                'phone' => '085611223344',
                'password' => Hash::make('Customer123!'),
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        // 2. Pengaturan Restoran Tunggal
        RestaurantSetting::updateOrCreate(
            ['id' => 1],
            [
                'restaurant_name' => 'DineReserve Kitchen',
                'description' => 'Restoran modern minimalis yang menyajikan hidangan nusantara dan western pilihan dengan suasana hangat dan nyaman. Pesan meja favorit Anda secara online dengan mudah.',
                'address' => 'Jl. Melati Raya No. 25, Jakarta Selatan (Data Placeholder)',
                'phone' => '021-555-0199',
                'email' => 'halo@dinereserve.test',
                'opening_time' => '10:00:00',
                'closing_time' => '22:00:00',
                'reservation_duration_minutes' => 120,
                'dp_amount' => 50000,
                'bank_name' => 'BCA',
                'bank_account_number' => '8801234567',
                'bank_account_holder' => 'PT DineReserve Kuliner',
                'cancellation_hours_before' => 2,
                'cancellation_policy' => 'Pembatalan oleh pelanggan dapat dilakukan minimal 2 jam sebelum waktu kedatangan. DP yang sudah diverifikasi tidak hangus jika pembatalan sesuai ketentuan dan dapat dikonfirmasi melalui kontak restoran.',
                'maps_url' => 'https://maps.google.com/?q=Jakarta+Selatan',
            ]
        );

        // 3. Kategori Menu
        $categoryData = [
            ['name' => 'Makanan Utama', 'description' => 'Hidangan utama hangat pilihan chef.', 'is_active' => true],
            ['name' => 'Pembuka', 'description' => 'Sajian ringan pembuka selera.', 'is_active' => true],
            ['name' => 'Minuman', 'description' => 'Kopi, teh artisan, dan minuman segar.', 'is_active' => true],
            ['name' => 'Penutup', 'description' => 'Hidangan manis pelengkap santap malam.', 'is_active' => true],
        ];

        $categories = [];
        foreach ($categoryData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['name' => $cat['name']],
                $cat
            );
        }

        // 4. Katalog Menu Contoh (menggunakan gambar makanan Unsplash sebagai placeholder demo)
        $menus = [
            [
                'category' => 'Makanan Utama',
                'name' => 'Grilled Salmon Teriyaki',
                'description' => 'Salmon panggang lembut dengan saus teriyaki rumahan, nasi hangat, dan sayuran panggang segar.',
                'price' => 125000,
                'image' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
            ],
            [
                'category' => 'Makanan Utama',
                'name' => 'Nasi Goreng Kampoeng Spesial',
                'description' => 'Nasi goreng rempah autentik dengan ayam suwir, sate lilit, telur mata sapi, dan acar segar.',
                'price' => 58000,
                'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
            ],
            [
                'category' => 'Makanan Utama',
                'name' => 'Beef Ribeye Steak',
                'description' => 'Daging ribeye pilihan 200g dengan pilihan saus mushroom atau blackpepper, kentang wedges, dan salad.',
                'price' => 165000,
                'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
            ],
            [
                'category' => 'Makanan Utama',
                'name' => 'Creamy Chicken Pasta',
                'description' => 'Fettuccine dengan saus krim jamur gurih, potongan ayam panggang, dan taburan keju parmesan.',
                'price' => 78000,
                'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
            ],
            [
                'category' => 'Pembuka',
                'name' => 'Bruschetta Tomat & Basil',
                'description' => 'Roti baguette panggang renyah dengan topping tomat segar, daun basil, dan minyak zaitun extra virgin.',
                'price' => 42000,
                'image' => 'https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
            ],
            [
                'category' => 'Pembuka',
                'name' => 'Caesar Salad Klasik',
                'description' => 'Selada romaine segar dengan crouton renyah, parmesan serut, dan dressing caesar khas.',
                'price' => 48000,
                'image' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_UNAVAILABLE,
                'is_featured' => false,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Es Kopi Susu Gula Aren',
                'description' => 'Espresso arabika pilihan berpadu dengan susu segar creamy dan gula aren asli.',
                'price' => 28000,
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
            ],
            [
                'category' => 'Minuman',
                'name' => 'Fresh Lemon Lychee Tea',
                'description' => 'Teh melati dingin menyegarkan dengan perasan lemon asli dan buah leci utuh.',
                'price' => 25000,
                'image' => 'https://images.unsplash.com/photo-1556679344-c7306c1976bc?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
            ],
            [
                'category' => 'Penutup',
                'name' => 'Tiramisu Klasik',
                'description' => 'Lapisan sponge cake kopi lembut dengan krim mascarpone ringan dan taburan cokelat bubuk.',
                'price' => 45000,
                'image' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=800&q=80',
                'availability' => Menu::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['name' => $menu['name']],
                [
                    'category_id' => $categories[$menu['category']]->id,
                    'description' => $menu['description'],
                    'price' => $menu['price'],
                    'image' => $menu['image'],
                    'availability' => $menu['availability'],
                    'is_featured' => $menu['is_featured'],
                ]
            );
        }

        // 5. Fitur Meja
        $featureDefs = [
            ['name' => 'Dekat Jendela', 'description' => 'Pencahayaan alami dengan pemandangan luar.'],
            ['name' => 'Area Outdoor', 'description' => 'Suasana terbuka dan sejuk.'],
            ['name' => 'Ruang Privat', 'description' => 'Cocok untuk rapat atau acara keluarga tertutup.'],
            ['name' => 'Akses Kursi Roda', 'description' => 'Jalur akses luas dan ramah difabel.'],
            ['name' => 'Colokan Listrik', 'description' => 'Tersedia stopkontak di dekat meja.'],
        ];

        $features = [];
        foreach ($featureDefs as $feat) {
            $features[$feat['name']] = TableFeature::updateOrCreate(
                ['name' => $feat['name']],
                $feat
            );
        }

        // 6. Meja Restoran
        $tableDefs = [
            ['table_number' => 'T01', 'capacity' => 2, 'location' => 'Indoor', 'status' => 'available', 'features' => ['Dekat Jendela', 'Colokan Listrik']],
            ['table_number' => 'T02', 'capacity' => 2, 'location' => 'Indoor', 'status' => 'available', 'features' => ['Dekat Jendela']],
            ['table_number' => 'T03', 'capacity' => 4, 'location' => 'Indoor', 'status' => 'available', 'features' => ['Akses Kursi Roda']],
            ['table_number' => 'T04', 'capacity' => 4, 'location' => 'Indoor', 'status' => 'available', 'features' => ['Colokan Listrik', 'Akses Kursi Roda']],
            ['table_number' => 'T05', 'capacity' => 6, 'location' => 'Indoor', 'status' => 'available', 'features' => ['Akses Kursi Roda']],
            ['table_number' => 'T06', 'capacity' => 4, 'location' => 'Outdoor', 'status' => 'available', 'features' => ['Area Outdoor']],
            ['table_number' => 'T07', 'capacity' => 6, 'location' => 'Outdoor', 'status' => 'available', 'features' => ['Area Outdoor', 'Akses Kursi Roda']],
            ['table_number' => 'T08', 'capacity' => 8, 'location' => 'VIP', 'status' => 'available', 'features' => ['Ruang Privat', 'Colokan Listrik']],
            ['table_number' => 'T09', 'capacity' => 4, 'location' => 'Outdoor', 'status' => 'maintenance', 'features' => ['Area Outdoor']],
        ];

        $tables = [];
        foreach ($tableDefs as $td) {
            $table = DiningTable::updateOrCreate(
                ['table_number' => $td['table_number']],
                [
                    'capacity' => $td['capacity'],
                    'location' => $td['location'],
                    'status' => $td['status'],
                ]
            );
            $featureIds = array_map(fn ($name) => $features[$name]->id, $td['features']);
            $table->features()->sync($featureIds);
            $tables[$td['table_number']] = $table;
        }

        // 7. Data Contoh Reservasi & Pembayaran DP (agar dashboard & grafik langsung terisi)
        if (Reservation::count() === 0) {
            $today = Carbon::now('Asia/Jakarta')->toDateString();
            $tomorrow = Carbon::now('Asia/Jakarta')->addDay()->toDateString();
            $yesterday = Carbon::now('Asia/Jakarta')->subDay()->toDateString();

            $samples = [
                [
                    'user' => $customer1,
                    'table' => $tables['T03'],
                    'code' => 'DR-2026-DEMO01',
                    'date' => $yesterday,
                    'start' => '18:00:00',
                    'end' => '20:00:00',
                    'guests' => 4,
                    'status' => Reservation::STATUS_COMPLETED,
                    'notes' => 'Makan malam keluarga.',
                    'payment_status' => Payment::STATUS_VERIFIED,
                    'method' => Payment::METHOD_BANK_TRANSFER,
                ],
                [
                    'user' => $customer2,
                    'table' => $tables['T01'],
                    'code' => 'DR-2026-DEMO02',
                    'date' => $today,
                    'start' => '12:00:00',
                    'end' => '14:00:00',
                    'guests' => 2,
                    'status' => Reservation::STATUS_CONFIRMED,
                    'notes' => 'Minta dekat jendela jika memungkinkan.',
                    'payment_status' => Payment::STATUS_VERIFIED,
                    'method' => Payment::METHOD_QRIS,
                ],
                [
                    'user' => $customer1,
                    'table' => $tables['T08'],
                    'code' => 'DR-2026-DEMO03',
                    'date' => $tomorrow,
                    'start' => '19:00:00',
                    'end' => '21:00:00',
                    'guests' => 6,
                    'status' => Reservation::STATUS_PENDING,
                    'notes' => 'Acara ulang tahun kecil.',
                    'payment_status' => null, // Belum upload DP
                    'method' => null,
                ],
            ];

            foreach ($samples as $sample) {
                $res = Reservation::create([
                    'user_id' => $sample['user']->id,
                    'dining_table_id' => $sample['table']->id,
                    'booking_code' => $sample['code'],
                    'reservation_date' => $sample['date'],
                    'start_time' => $sample['start'],
                    'end_time' => $sample['end'],
                    'guest_count' => $sample['guests'],
                    'dp_amount' => 50000,
                    'status' => $sample['status'],
                    'customer_notes' => $sample['notes'],
                ]);

                ReservationStatusHistory::create([
                    'reservation_id' => $res->id,
                    'changed_by' => $sample['user']->id,
                    'old_status' => null,
                    'new_status' => Reservation::STATUS_PENDING,
                    'notes' => 'Reservasi dibuat (data contoh).',
                ]);

                if ($sample['payment_status'] === Payment::STATUS_VERIFIED) {
                    Payment::create([
                        'reservation_id' => $res->id,
                        'amount' => 50000,
                        'payment_method' => $sample['method'],
                        'sender_name' => $sample['user']->name,
                        'payment_status' => Payment::STATUS_VERIFIED,
                        'paid_at' => Carbon::now('Asia/Jakarta')->subHours(5),
                        'verified_by' => $admin->id,
                        'verified_at' => Carbon::now('Asia/Jakarta')->subHours(4),
                        'verification_notes' => 'DP diverifikasi (data contoh).',
                    ]);

                    ReservationStatusHistory::create([
                        'reservation_id' => $res->id,
                        'changed_by' => $admin->id,
                        'old_status' => Reservation::STATUS_PENDING,
                        'new_status' => $sample['status'],
                        'notes' => 'DP diverifikasi dan status diperbarui (data contoh).',
                    ]);
                }
            }
        }
    }
}
