<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\SubscriptionPlan;
use App\Models\Vendor;
use App\Models\VendorSubscription;
use App\Models\VendorAvailability;
use App\Models\ServicePackage;
use App\Models\Review;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Payout;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Core Users (Admin, Vendor, Customer)
        $admin = User::firstOrCreate(
            ['email' => 'admin@temujanji.com'],
            [
                'name' => 'Admin Temu Janji',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081122334455',
            ]
        );

        $vendorUserHarmoni = User::firstOrCreate(
            ['email' => 'vendor.harmoni@temujanji.com'],
            [
                'name' => 'Budi Santoso (Harmoni Gourmet)',
                'password' => Hash::make('password'),
                'role' => 'vendor',
                'phone' => '081234567801',
            ]
        );

        $vendorUserGlasshouse = User::firstOrCreate(
            ['email' => 'vendor.glasshouse@temujanji.com'],
            [
                'name' => 'Jessica Hartono (The Glass House)',
                'password' => Hash::make('password'),
                'role' => 'vendor',
                'phone' => '081234567802',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@temujanji.com'],
            [
                'name' => 'Raditya & Anindya',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '081234567890',
            ]
        );

        // 2. Seed Categories (with BR-05 min/max budget allocations)
        $catVenue = Category::firstOrCreate(['slug' => 'venue'], [
            'name' => 'Venue & Lokasi',
            'icon' => 'apartment',
            'is_required' => true,
            'min_budget_percent' => 25.0,
            'max_budget_percent' => 40.0,
            'description' => 'Ballroom, pavilion kaca, gedung, dan taman outdoor.',
        ]);

        $catKatering = Category::firstOrCreate(['slug' => 'katering'], [
            'name' => 'Katering & Jamuan',
            'icon' => 'restaurant',
            'is_required' => true,
            'min_budget_percent' => 30.0,
            'max_budget_percent' => 45.0,
            'description' => 'Prasmanan, live carving stalls, hidangan penutup dan minuman.',
        ]);

        $catDekorasi = Category::firstOrCreate(['slug' => 'dekorasi'], [
            'name' => 'Dekorasi & Florist',
            'icon' => 'local_florist',
            'is_required' => true,
            'min_budget_percent' => 10.0,
            'max_budget_percent' => 20.0,
            'description' => 'Pelaminan panggung, lorong bunga, photobooth, dan ambient lighting.',
        ]);

        $catFoto = Category::firstOrCreate(['slug' => 'fotografi'], [
            'name' => 'Foto & Sinematografi',
            'icon' => 'photo_camera',
            'is_required' => true,
            'min_budget_percent' => 8.0,
            'max_budget_percent' => 15.0,
            'description' => 'Dokumentasi foto album kulit, teaser Same Day Edit, dan drone 4K.',
        ]);

        $catRias = Category::firstOrCreate(['slug' => 'gaun-rias'], [
            'name' => 'Gaun & Rias Pengantin',
            'icon' => 'brush',
            'is_required' => true,
            'min_budget_percent' => 5.0,
            'max_budget_percent' => 12.0,
            'description' => 'MUA flawless akad/resepsi, busana pengantin dan orang tua.',
        ]);

        $catMusik = Category::firstOrCreate(['slug' => 'musik-mc'], [
            'name' => 'Musik & Pemandu Acara',
            'icon' => 'music_note',
            'is_required' => false,
            'min_budget_percent' => 3.0,
            'max_budget_percent' => 8.0,
            'description' => 'Akustik band, chamber ensemble, sound system, dan MC dwibahasa.',
        ]);

        // 3. Seed SaaS Subscription Plans (BR-10)
        $planFree = SubscriptionPlan::firstOrCreate(['slug' => 'free'], [
            'name' => 'Free Tier',
            'price' => 0,
            'service_limit' => 3,
            'commission_rate' => 10.00,
            'features' => ['Maksimal 3 layanan', 'Komisi 10% per transaksi', 'Dukungan standar'],
            'is_active' => true,
        ]);

        $planPro = SubscriptionPlan::firstOrCreate(['slug' => 'pro'], [
            'name' => 'Pro Partner',
            'price' => 299000,
            'service_limit' => 10,
            'commission_rate' => 7.00,
            'features' => ['Maksimal 10 layanan', 'Komisi hemat 7%', 'Badge Verified Partner', 'Prioritas AI Planner'],
            'is_active' => true,
        ]);

        $planPremium = SubscriptionPlan::firstOrCreate(['slug' => 'premium'], [
            'name' => 'Premium Platinum',
            'price' => 799000,
            'service_limit' => 50,
            'commission_rate' => 5.00,
            'features' => ['Layanan tak terbatas', 'Komisi terendah 5%', 'Banner Top Featured', 'Dedicated Account Manager'],
            'is_active' => true,
        ]);

        // 4. Seed Vendors
        // Vendor 1: Harmoni Gourmet (Katering)
        $harmoni = Vendor::updateOrCreate(
            ['slug' => 'harmoni-gourmet-banquet'],
            [
                'user_id' => $vendorUserHarmoni->id,
                'category_id' => $catKatering->id,
                'name' => 'Harmoni Gourmet Banquet',
                'category' => 'Katering',
                'city' => 'Jakarta Selatan',
                'rating' => 5.0,
                'reviews_count' => 142,
                'starting_price' => 18000000,
                'price_range' => 'Rp 18.000.000 - Rp 45.000.000',
                'capacity' => '100 - 500 Tamu',
                'badge' => 'Pilihan Temu Janji',
                'description' => 'Kurasi hidangan jamuan pernikahan berstandar bintang lima dengan sentuhan personal chef dan presentasi meja yang puitis. Harmoni Gourmet Banquet memadukan kehangatan cita rasa autentik Nusantara dengan elegansi penyajian fine-dining Western.',
                'address' => 'Jl. Senopati No. 42, Kebayoran Baru, Jakarta Selatan',
                'image_url' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1551218808-94e220e084d2?auto=format&fit=crop&w=800&q=80',
                ],
                'themes' => [
                    ['name' => 'Artisanal Appetizer Display', 'desc' => 'Canapé display dengan aksen dedaunan segar & wood platters'],
                    ['name' => 'Live Carving Station', 'desc' => 'Daging panggang wagyu/australian beef dengan chef langsung'],
                    ['name' => 'Dessert & Pastry Corner', 'desc' => 'Tatanan kue mini Prancis, macarons, dan cokelat praline'],
                ],
                'features' => [
                    'Menu Buffet 8 Pilihan Utama (Appetizer, Soup, Main Course, Dessert)',
                    '3 Food Stall Spesial @ 200 Porsi',
                    'Free Flow Infused Water, Es Teh Manis & Soft Drink Premium',
                    'Dekorasi Meja Buffet bertema Botanical/Rustic',
                    'Gratis Sesi Food Tasting untuk 6 Orang Keluarga Inti',
                ],
                'is_featured' => true,
                'status' => 'active',
                'commission_rate' => 7.00,
            ]
        );

        VendorSubscription::firstOrCreate(
            ['vendor_id' => $harmoni->id, 'subscription_plan_id' => $planPro->id],
            ['start_date' => now(), 'end_date' => now()->addYear(), 'status' => 'active', 'price_paid' => 299000]
        );

        $harmoniPkg1 = ServicePackage::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'name' => 'Paket Silver Elegance (300 Pax)'],
            [
                'category_id' => $catKatering->id,
                'tier' => 'silver',
                'price' => 18000000,
                'pax' => 300,
                'unit' => 'paket',
                'description' => 'Ideal untuk resepsi intimate dengan menu buffet lengkap dan 2 stall pilihan.',
                'features' => ['Prasmanan Utama 300 Porsi', '2 Food Stalls @ 150 Porsi', 'Dessert Corner 3 Varian', 'Food Tasting 4 Pax'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $harmoniPkg2 = ServicePackage::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'name' => 'Paket Signature Gourmet (500 Pax)'],
            [
                'category_id' => $catKatering->id,
                'tier' => 'gold',
                'price' => 29000000,
                'pax' => 500,
                'unit' => 'paket',
                'description' => 'Paket terfavorit dengan kurasi live carving station dan dekorasi VIP meja keluarga.',
                'features' => ['Prasmanan Utama 500 Porsi', '4 Food Stalls Pilihan @ 200 Porsi', 'Artisan Pastry & Macaron Tower', 'Food Tasting 6 Pax'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 2: The Glass House Pavilion (Venue)
        $glasshouse = Vendor::updateOrCreate(
            ['slug' => 'the-glass-house-pavilion'],
            [
                'user_id' => $vendorUserGlasshouse->id,
                'category_id' => $catVenue->id,
                'name' => 'The Glass House Pavilion',
                'category' => 'Venue',
                'city' => 'Bandung',
                'rating' => 4.9,
                'reviews_count' => 98,
                'starting_price' => 45000000,
                'price_range' => 'Rp 45.000.000 - Rp 95.000.000',
                'capacity' => '300 - 1.000 Tamu',
                'badge' => 'Top Pick Venue',
                'description' => 'Pavilion kaca megah bernuansa alam di dataran tinggi Bandung dengan panorama perbukitan hijau, pencahayaan alami dramatis, dan fasilitas ballroom ber-AC berstandar internasional.',
                'address' => 'Jl. Dago Giri No. 102, Ciburial, Bandung',
                'image_url' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',
                'gallery' => [
                    'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=800&q=80',
                ],
                'themes' => [
                    ['name' => 'Glass Conservatory Hall', 'desc' => 'Dinding kaca penuh 360 derajat dengan pemandangan pinus'],
                    ['name' => 'Outdoor Lawn Terrace', 'desc' => 'Area rumput terbuka untuk upacara pemberkatan atau akad nikah'],
                ],
                'features' => [
                    'Penggunaan Venue 8 Jam',
                    'Ruang Rias VIP Pengantin & 2 Ruang Ganti Keluarga',
                    'Kapasitas Parkir 150 Mobil + Layanan Valet',
                    'Daya Listrik Genset Silent 60 KVA Siaga',
                ],
                'is_featured' => true,
                'status' => 'active',
                'commission_rate' => 5.00,
            ]
        );

        $glassPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $glasshouse->id, 'name' => 'Paket Intimate Sunset (400 Pax)'],
            [
                'category_id' => $catVenue->id,
                'tier' => 'gold',
                'price' => 45000000,
                'pax' => 400,
                'unit' => 'paket',
                'description' => 'Sewa ballroom kaca eksklusif dan taman outdoor untuk resepsi senja romantis.',
                'features' => ['Pemakaian 8 Jam', 'Lawn & Ballroom', 'Ruang Rias VIP', 'Listrik 40 KVA', 'Free Valet Parking'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 3: Bloom & Birch Studio (Dekorasi)
        $bloom = Vendor::updateOrCreate(
            ['slug' => 'bloom-birch-studio'],
            [
                'category_id' => $catDekorasi->id,
                'name' => 'Bloom & Birch Studio',
                'category' => 'Dekorasi',
                'city' => 'Jakarta Selatan',
                'rating' => 4.9,
                'reviews_count' => 115,
                'starting_price' => 22000000,
                'price_range' => 'Rp 22.000.000 - Rp 50.000.000',
                'capacity' => 'Custom Sesuai Venue',
                'badge' => 'Artisan Floral',
                'description' => 'Desain dekorasi pernikahan artistik dengan bunga segar impor dan lokal, instalasi arsitektural minimalis modern, pencahayaan hangat, dan konsep panggung pengantin yang timeless.',
                'address' => 'Jl. Cipete Raya No. 18, Jakarta Selatan',
                'image_url' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1200&q=80',
                'features' => [
                    'Pelaminan Panggung 10 - 14 Meter dengan Bunga Segar Pilihan',
                    'Lorong Masuk (Entrance Gate) & Karpet Jalan Pengantin Estetik',
                    'Backdrop Photobooth 3D Interaktif & Meja Resepsionis',
                ],
                'is_featured' => true,
                'status' => 'active',
                'commission_rate' => 10.00,
            ]
        );

        $bloomPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $bloom->id, 'name' => 'Paket Botanical Romance'],
            [
                'category_id' => $catDekorasi->id,
                'tier' => 'gold',
                'price' => 22000000,
                'pax' => 500,
                'unit' => 'paket',
                'description' => 'Instalasi floral segar dominasi mawar putih, delphinium, dan dedaunan eucalyptus.',
                'features' => ['Pelaminan 12 Meter', 'Photobooth 3D', 'Lorong Bunga', 'Lighting Spotlight'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 4: Kencana Cinematography (Fotografi)
        $kencana = Vendor::updateOrCreate(
            ['slug' => 'kencana-cinematography'],
            [
                'category_id' => $catFoto->id,
                'name' => 'Kencana Cinematography',
                'category' => 'Fotografi',
                'city' => 'Bali',
                'rating' => 5.0,
                'reviews_count' => 86,
                'starting_price' => 16500000,
                'price_range' => 'Rp 16.500.000 - Rp 35.000.000',
                'capacity' => 'Full Day Coverage',
                'badge' => 'Cinema Master',
                'description' => 'Abadikan setiap detik emosional hari pernikahan Anda lewat lensa sinematik 4K, warna natural editorial berkelas, dan pilot drone bersertifikat yang menangkap kemegahan momen.',
                'address' => 'Jl. Sunset Road No. 88, Kuta, Bali',
                'image_url' => 'https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&w=1200&q=80',
                'features' => [
                    '2 Fotografer Senior & 2 Sinematografer Profesional',
                    'Same Day Edit (SDE) Video Teaser untuk Tayang di Resepsi',
                    'Liputan Drone Aerial Cinematic 4K',
                    'Album Eksklusif Kulit Premium 30x40 cm',
                ],
                'is_featured' => true,
                'status' => 'active',
                'commission_rate' => 10.00,
            ]
        );

        $kencanaPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $kencana->id, 'name' => 'Paket Masterpiece Cinematic (Full Day)'],
            [
                'category_id' => $catFoto->id,
                'tier' => 'gold',
                'price' => 16500000,
                'pax' => 500,
                'unit' => 'paket',
                'description' => 'Dokumentasi lengkap dari persiapan pagi, upacara, hingga after-party malam.',
                'features' => ['4 Crew Fotografer & Sinematografer', 'Same Day Edit Video Teaser', 'Liputan Drone 4K', '1 Album Leather Box'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 5: Griya MUA & Bridal Atelier (Gaun & Rias)
        $griya = Vendor::updateOrCreate(
            ['slug' => 'griya-mua-bridal-atelier'],
            [
                'category_id' => $catRias->id,
                'name' => 'Griya MUA & Bridal Atelier',
                'category' => 'Gaun & Rias',
                'city' => 'Yogyakarta',
                'rating' => 4.9,
                'reviews_count' => 74,
                'starting_price' => 12000000,
                'price_range' => 'Rp 12.000.000 - Rp 25.000.000',
                'capacity' => 'Pengantin & Keluarga',
                'badge' => 'Flawless Look',
                'description' => 'Rias wajah pengantin tahan lama dengan teknik complexion flawless tanpa rasa berat di kulit. Menyediakan koleksi kebaya adat kontemporer berpayet mutiara dan gaun modern internasional.',
                'address' => 'Jl. Sagan No. 24, Gondokusuman, Yogyakarta',
                'image_url' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1200&q=80',
                'features' => [
                    'Rias Pengantin Akad / Pemberkatan & Resepsi',
                    '1 Gaun Pengantin Perdana / Kebaya Exclusive + Beskap Pria',
                    'Rias & Busana untuk 2 Ibu Pengantin & 2 Ayah Pengantin',
                ],
                'is_featured' => true,
                'status' => 'active',
                'commission_rate' => 10.00,
            ]
        );

        $griyaPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $griya->id, 'name' => 'Paket Royal Bride Flawless'],
            [
                'category_id' => $catRias->id,
                'tier' => 'gold',
                'price' => 12000000,
                'pax' => 500,
                'unit' => 'paket',
                'description' => 'Makeup pengantin wanita + busana akad & resepsi lengkap dengan rias orang tua.',
                'features' => ['Makeup Retouch Hari H', '1 Pasang Busana Pengantin', 'Rias 2 Ibu & Busana 2 Ayah'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 6: Melodi Cinta Quintet (Musik & MC)
        $melodi = Vendor::updateOrCreate(
            ['slug' => 'melodi-cinta-quintet'],
            [
                'category_id' => $catMusik->id,
                'name' => 'Melodi Cinta Quintet',
                'category' => 'Musik & MC',
                'city' => 'Jakarta',
                'rating' => 4.8,
                'reviews_count' => 62,
                'starting_price' => 9500000,
                'price_range' => 'Rp 9.500.000 - Rp 18.000.000',
                'capacity' => '3 Jam Penampilan',
                'badge' => 'Harmonic Sound',
                'description' => 'Ensambel musik string & akustik chamber yang membawakan lagu-lagu romantis pop, jazz, dan orkestrasi klasik untuk mengiringi momen sakral prosesi dan perjamuan pesta Anda.',
                'address' => 'Jl. Tebet Barat Dalam No. 15, Jakarta Selatan',
                'image_url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1200&q=80',
                'features' => [
                    'Vokalis Pria & Wanita (Duet Harmonik)',
                    'Pemain Piano, Biola, Cello, dan Bass Akustik',
                    'MC Formal & Semi-Formal Dwibahasa',
                    'Sound System Resepsi 5.000 Watt',
                ],
                'is_featured' => true,
                'status' => 'active',
                'commission_rate' => 10.00,
            ]
        );

        $melodiPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $melodi->id, 'name' => 'Paket Acoustic Chamber Ensemble'],
            [
                'category_id' => $catMusik->id,
                'tier' => 'gold',
                'price' => 9500000,
                'pax' => 500,
                'unit' => 'paket',
                'description' => 'Penampilan akustik intim dengan alunan biola manis dan piano klasik.',
                'features' => ['2 Vokalis Duet', 'Pianis & Pemain Biola', 'MC Dwibahasa', 'Sound System 3000W'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // 5. Seed Vendor Availability Slots
        $eventDate = now()->addMonths(3)->format('Y-m-d');
        foreach ([$harmoni, $glasshouse, $bloom, $kencana, $griya, $melodi] as $v) {
            VendorAvailability::updateOrCreate(
                ['vendor_id' => $v->id, 'date' => $eventDate],
                ['status' => 'booked', 'notes' => 'Terkunci oleh pesanan TJ-DEMO-001']
            );
        }

        // 6. Seed Complete Demo Multi-Vendor Order (FR-24, FR-25)
        $order = Order::updateOrCreate(
            ['order_number' => 'TJ-' . date('Ymd') . '-001'],
            [
                'user_id' => $customer->id,
                'groom_name' => 'Dimas Raditya',
                'bride_name' => 'Anindya Larasati',
                'email' => 'dimas.anindya@gmail.com',
                'phone' => '081234567890',
                'event_date' => $eventDate,
                'event_location' => 'Grand Ballroom The Glass House, Bandung',
                'guest_count' => 500,
                'vendor_id' => $harmoni->id,
                'service_package_id' => $harmoniPkg2->id,
                'custom_bundle' => [
                    'package_type' => 'rekomendasi',
                    'package_name' => 'Paket Rekomendasi (6 Vendor)',
                ],
                'package_price' => 134000000,
                'discount' => 2500000,
                'service_fee' => 150000,
                'total_amount' => 131650000,
                'dp_amount' => 39495000, // 30% DP
                'remaining_amount' => 92155000, // 70% Pelunasan
                'payment_method' => 'midtrans',
                'status' => 'dp_paid',
                'notes' => 'Food tasting dijadwalkan pada hari Sabtu 2 minggu sebelum acara.',
            ]
        );

        // Seed Order Items for each category vendor
        $itemsData = [
            ['vendor' => $glasshouse, 'pkg' => $glassPkg, 'cat' => $catVenue, 'price' => 45000000],
            ['vendor' => $harmoni, 'pkg' => $harmoniPkg2, 'cat' => $catKatering, 'price' => 29000000],
            ['vendor' => $bloom, 'pkg' => $bloomPkg, 'cat' => $catDekorasi, 'price' => 22000000],
            ['vendor' => $kencana, 'pkg' => $kencanaPkg, 'cat' => $catFoto, 'price' => 16500000],
            ['vendor' => $griya, 'pkg' => $griyaPkg, 'cat' => $catRias, 'price' => 12000000],
            ['vendor' => $melodi, 'pkg' => $melodiPkg, 'cat' => $catMusik, 'price' => 9500000],
        ];

        foreach ($itemsData as $item) {
            $orderItem = OrderItem::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'vendor_id' => $item['vendor']->id,
                    'service_package_id' => $item['pkg']->id,
                ],
                [
                    'category_id' => $item['cat']->id,
                    'price' => $item['price'],
                    'status' => 'confirmed',
                ]
            );

            // Seed initial payout record (FR-34)
            $commRate = $item['vendor']->commission_rate;
            $commAmount = round($item['price'] * ($commRate / 100));
            $netAmount = $item['price'] - $commAmount;

            Payout::updateOrCreate(
                ['order_item_id' => $orderItem->id],
                [
                    'vendor_id' => $item['vendor']->id,
                    'gross_amount' => $item['price'],
                    'commission_rate' => $commRate,
                    'commission_amount' => $commAmount,
                    'net_amount' => $netAmount,
                    'status' => 'pending',
                ]
            );
        }

        // Seed Payment DP Record (FR-25)
        Payment::updateOrCreate(
            ['order_id' => $order->id, 'type' => 'dp'],
            [
                'amount' => 39495000,
                'payment_type' => 'bank_transfer',
                'gateway_status' => 'settlement',
                'status' => 'success',
                'transaction_id' => 'MIDTRANS-TRX-' . rand(100000, 999999),
                'paid_at' => now()->subDay(),
            ]
        );

        // 7. Seed Reviews
        Review::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'author_name' => 'Anindya Larasati'],
            [
                'user_id' => $customer->id,
                'couple_names' => 'Anindya L. & Dimas',
                'role_label' => 'Acara: September 2024 • Jakarta',
                'rating' => 5.0,
                'content' => 'Rasa makanannya luar biasa dipuji semua tamu, terutama Roast Beef dan Zuppa Soup-nya! Pelayanan tim di hari H sangat sigap, ramah, dan meja prasmanan selalu rapi terjaga.',
                'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80',
                'date_formatted' => 'September 2024',
            ]
        );

        Review::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'author_name' => 'Jessica Tanuwijaya'],
            [
                'couple_names' => 'Jessica & Michael',
                'role_label' => 'Acara: Juli 2024 • Bogor',
                'rating' => 5.0,
                'content' => 'Food tasting sangat menyenangkan, koki mendengarkan preferensi bumbu kami dengan detail. Alur prasmanan saat hari H mengalir lancar tanpa antrean menumpuk sama sekali.',
                'avatar_url' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=150&q=80',
                'date_formatted' => 'Juli 2024',
            ]
        );
    }
}
