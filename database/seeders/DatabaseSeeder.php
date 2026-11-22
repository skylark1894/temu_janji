<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Review;
use App\Models\ServicePackage;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use App\Models\VendorSubscription;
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

        $vendorUserPending = User::firstOrCreate(
            ['email' => 'vendor.pending@temujanji.com'],
            [
                'name' => 'Raka Pratama (Svarna Heritage)',
                'password' => Hash::make('password'),
                'role' => 'vendor',
                'phone' => '081234567809',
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
        $catVenue = Category::updateOrCreate(['slug' => 'venue'], [
            'name' => 'Venue & Lokasi',
            'icon' => 'apartment',
            'is_required' => true,
            'min_budget_percent' => 25.0,
            'max_budget_percent' => 40.0,
            'description' => 'Ballroom, pavilion kaca, gedung, dan taman outdoor.',
        ]);

        $catKatering = Category::updateOrCreate(['slug' => 'katering'], [
            'name' => 'Katering & Jamuan',
            'icon' => 'restaurant',
            'is_required' => true,
            'min_budget_percent' => 30.0,
            'max_budget_percent' => 45.0,
            'description' => 'Prasmanan, live carving stalls, hidangan penutup dan minuman.',
        ]);

        $catDekorasi = Category::updateOrCreate(['slug' => 'dekorasi'], [
            'name' => 'Dekorasi & Florist',
            'icon' => 'local_florist',
            'is_required' => true,
            'min_budget_percent' => 10.0,
            'max_budget_percent' => 20.0,
            'description' => 'Pelaminan panggung, lorong bunga, photobooth, dan ambient lighting.',
        ]);

        $catFoto = Category::updateOrCreate(['slug' => 'fotografi'], [
            'name' => 'Foto & Sinematografi',
            'icon' => 'photo_camera',
            'is_required' => true,
            'min_budget_percent' => 8.0,
            'max_budget_percent' => 15.0,
            'description' => 'Dokumentasi foto album kulit, teaser Same Day Edit, dan drone 4K.',
        ]);

        $catRias = Category::updateOrCreate(['slug' => 'gaun-rias'], [
            'name' => 'Gaun & Rias Pengantin',
            'icon' => 'brush',
            'is_required' => true,
            'min_budget_percent' => 5.0,
            'max_budget_percent' => 12.0,
            'description' => 'MUA flawless akad/resepsi, busana pengantin dan orang tua.',
        ]);

        $catMusik = Category::updateOrCreate(['slug' => 'musik-mc'], [
            'name' => 'Musik & Pemandu Acara',
            'icon' => 'music_note',
            'is_required' => false,
            'min_budget_percent' => 3.0,
            'max_budget_percent' => 8.0,
            'description' => 'Akustik band, chamber ensemble, sound system, dan MC dwibahasa.',
        ]);

        // 3. Seed SaaS Subscription Plans (Exact Business Model Sec 3 + BR-10)
        $planFree = SubscriptionPlan::updateOrCreate(['slug' => 'free'], [
            'name' => 'Free',
            'price' => 0,
            'price_monthly' => 0,
            'price_yearly' => 0,
            'service_limit' => 5,
            'max_services' => 5,
            'max_images_per_service' => 3,
            'max_staff' => 1,
            'commission_rate' => 10.00,
            'catalog_priority' => 1,
            'badge_label' => null,
            'trial_days' => 0,
            'has_csv_export' => false,
            'support_level' => 'Dokumentasi',
            'features' => [
                'Maksimal 5 layanan aktif',
                'Maksimal 3 foto per layanan',
                '1 akun staf vendor',
                'Komisi 10% per transaksi',
                'Dashboard dasar (pesanan & pendapatan)',
                'Dukungan Dokumentasi',
            ],
            'is_active' => true,
        ]);

        $planPro = SubscriptionPlan::updateOrCreate(['slug' => 'pro'], [
            'name' => 'Pro',
            'price' => 99000,
            'price_monthly' => 99000,
            'price_yearly' => 990000, // Pay 10 months
            'service_limit' => 25,
            'max_services' => 25,
            'max_images_per_service' => 10,
            'max_staff' => 3,
            'commission_rate' => 7.00,
            'catalog_priority' => 2,
            'badge_label' => 'Pro',
            'trial_days' => 14,
            'has_csv_export' => false,
            'support_level' => 'Email',
            'features' => [
                'Maksimal 25 layanan aktif',
                'Maksimal 10 foto per layanan',
                '3 akun staf vendor',
                'Komisi hemat 7% per transaksi',
                'Badge Pro & prioritas menengah di katalog',
                'Statistik dasar & uji coba gratis 14 hari',
            ],
            'is_active' => true,
        ]);

        $planPremium = SubscriptionPlan::updateOrCreate(['slug' => 'premium'], [
            'name' => 'Premium',
            'price' => 249000,
            'price_monthly' => 249000,
            'price_yearly' => 2490000, // Pay 10 months
            'service_limit' => 9999,
            'max_services' => null, // Unlimited
            'max_images_per_service' => 20,
            'max_staff' => 10,
            'commission_rate' => 5.00,
            'catalog_priority' => 3,
            'badge_label' => 'Premium',
            'trial_days' => 14,
            'has_csv_export' => true,
            'support_level' => 'Prioritas',
            'features' => [
                'Layanan aktif tanpa batas',
                'Maksimal 20 foto per layanan',
                '10 akun staf vendor',
                'Komisi terendah 5% per transaksi',
                'Badge Premium & prioritas tertinggi di katalog',
                'Statistik lengkap, ekspor CSV & dukungan prioritas',
            ],
            'is_active' => true,
        ]);

        // 4. Seed Vendors
        // Vendor 1: Harmoni Gourmet (Katering - Pro Plan)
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
                'document_notes' => 'SIUP / NIB #812039481029 • Sertifikat Halal MUI & Laik Higiene Jasa Boga Golongan A2',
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
                'bank_name' => 'BCA',
                'bank_account_number' => '88201928441',
                'bank_account_holder' => 'PT Harmoni Gourmet Indonesia',
            ]
        );

        VendorSubscription::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'subscription_plan_id' => $planPro->id],
            [
                'billing_cycle' => 'monthly',
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->addDays(20)->toDateString(),
                'status' => 'active',
                'price_paid' => 99000,
                'payment_ref' => 'SUB-SEED-HARMONI',
            ]
        );

        $harmoniPkg0 = ServicePackage::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'name' => 'Paket Nusantara Intimate (350 Pax)'],
            [
                'category_id' => $catKatering->id,
                'tier' => 'bronze',
                'price' => 12000000,
                'pax' => 350,
                'unit' => 'paket',
                'city' => 'Jakarta Selatan',
                'description' => 'Hidangan prasmanan Nusantara hangat untuk resepsi intimate 350 tamu tanpa kompromi rasa.',
                'features' => ['Prasmanan Utama 350 Porsi', '1 Stall Tradisional 150 Porsi', 'Minuman Free Flow'],
                'images' => ['https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $harmoniPkg1 = ServicePackage::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'name' => 'Paket Silver Elegance (300 Pax)'],
            [
                'category_id' => $catKatering->id,
                'tier' => 'silver',
                'price' => 18000000,
                'pax' => 400,
                'unit' => 'paket',
                'city' => 'Jakarta Selatan',
                'description' => 'Ideal untuk resepsi hingga 400 tamu dengan menu buffet lengkap dan 2 stall pilihan.',
                'features' => ['Prasmanan Utama 400 Porsi', '2 Food Stalls @ 150 Porsi', 'Dessert Corner 3 Varian', 'Food Tasting 4 Pax'],
                'images' => ['https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80'],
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
                'pax' => 600,
                'unit' => 'paket',
                'city' => 'Jakarta Selatan',
                'description' => 'Paket terfavorit dengan kurasi live carving station dan dekorasi VIP meja keluarga hingga 600 tamu.',
                'features' => ['Prasmanan Utama 600 Porsi', '4 Food Stalls Pilihan @ 200 Porsi', 'Artisan Pastry & Macaron Tower', 'Food Tasting 6 Pax'],
                'images' => ['https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 2: The Glass House Pavilion (Venue - Premium Plan)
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
                'document_notes' => 'IMB & Izin Operasional Gedung Pertemuan #441/BG/2025',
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
                'bank_name' => 'Mandiri',
                'bank_account_number' => '1310099887766',
                'bank_account_holder' => 'PT Glass House Bandung',
            ]
        );

        VendorSubscription::updateOrCreate(
            ['vendor_id' => $glasshouse->id, 'subscription_plan_id' => $planPremium->id],
            [
                'billing_cycle' => 'yearly',
                'start_date' => now()->subMonth()->toDateString(),
                'end_date' => now()->addMonths(11)->toDateString(),
                'status' => 'active',
                'price_paid' => 2490000,
                'payment_ref' => 'SUB-SEED-GLASSHOUSE',
            ]
        );

        $glassPkgHemat = ServicePackage::updateOrCreate(
            ['vendor_id' => $glasshouse->id, 'name' => 'Paket Intimate Courtyard (350 Pax)'],
            [
                'category_id' => $catVenue->id,
                'tier' => 'bronze',
                'price' => 14000000,
                'pax' => 350,
                'unit' => 'paket',
                'city' => 'Bandung',
                'description' => 'Sewa taman outdoor courtyard 5 jam untuk akad dan resepsi intimate hemat anggaran.',
                'features' => ['Pemakaian Courtyard 5 Jam', 'Ruang Ganti Pengantin', 'Parkir & Keamanan 80 Mobil'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $glassPkgMid = ServicePackage::updateOrCreate(
            ['vendor_id' => $glasshouse->id, 'name' => 'Paket Garden Pavilion (500 Pax)'],
            [
                'category_id' => $catVenue->id,
                'tier' => 'silver',
                'price' => 26000000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Bandung',
                'description' => 'Akses semi-outdoor pavilion berdinding kaca setengah penuh dan teras taman 6 jam.',
                'features' => ['Pemakaian 6 Jam', 'Pavilion Kaca & Taman', 'Ruang Rias VIP', 'Genset 40 KVA'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $glassPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $glasshouse->id, 'name' => 'Paket Intimate Sunset (400 Pax)'],
            [
                'category_id' => $catVenue->id,
                'tier' => 'gold',
                'price' => 45000000,
                'pax' => 600,
                'unit' => 'paket',
                'city' => 'Bandung',
                'description' => 'Sewa ballroom kaca eksklusif dan taman outdoor untuk resepsi senja romantis hingga 600 tamu.',
                'features' => ['Pemakaian 8 Jam', 'Lawn & Ballroom', 'Ruang Rias VIP', 'Listrik 40 KVA', 'Free Valet Parking'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 3: Bloom & Birch Studio (Dekorasi - Free Plan)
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

        VendorSubscription::updateOrCreate(
            ['vendor_id' => $bloom->id, 'subscription_plan_id' => $planFree->id],
            ['billing_cycle' => 'monthly', 'start_date' => now()->subMonths(2)->toDateString(), 'end_date' => null, 'status' => 'active', 'price_paid' => 0]
        );

        $bloomPkgBronze = ServicePackage::updateOrCreate(
            ['vendor_id' => $bloom->id, 'name' => 'Paket Minimalist Floral'],
            [
                'category_id' => $catDekorasi->id,
                'tier' => 'bronze',
                'price' => 6500000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Jakarta Selatan',
                'description' => 'Dekorasi pelaminan minimalis 6 meter dengan bunga lokal segar dan dry botanical accents.',
                'features' => ['Pelaminan 6 Meter', 'Welcome Sign & Kotak Angpau', 'Lighting Warm Ambient'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $bloomPkgSilver = ServicePackage::updateOrCreate(
            ['vendor_id' => $bloom->id, 'name' => 'Paket Rustic Garden Canopy'],
            [
                'category_id' => $catDekorasi->id,
                'tier' => 'silver',
                'price' => 12500000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Jakarta Selatan',
                'description' => 'Kanopi fairy lights romantis, lorong bunga segar, dan backdrop foto rustic elegan.',
                'features' => ['Pelaminan 8 Meter', 'Fairy Lights Canopy', 'Lorong Jalan Pengantin', 'Backdrop Foto'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $bloomPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $bloom->id, 'name' => 'Paket Botanical Romance'],
            [
                'category_id' => $catDekorasi->id,
                'tier' => 'gold',
                'price' => 22000000,
                'pax' => 600,
                'unit' => 'paket',
                'city' => 'Jakarta Selatan',
                'description' => 'Instalasi floral segar dominasi mawar putih, delphinium, dan dedaunan eucalyptus.',
                'features' => ['Pelaminan 12 Meter', 'Photobooth 3D', 'Lorong Bunga', 'Lighting Spotlight'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 4: Kencana Cinematography (Fotografi - Free Plan)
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

        VendorSubscription::updateOrCreate(
            ['vendor_id' => $kencana->id, 'subscription_plan_id' => $planFree->id],
            ['billing_cycle' => 'monthly', 'start_date' => now()->subMonths(2)->toDateString(), 'end_date' => null, 'status' => 'active', 'price_paid' => 0]
        );

        $kencanaPkgBronze = ServicePackage::updateOrCreate(
            ['vendor_id' => $kencana->id, 'name' => 'Paket Essential Story'],
            [
                'category_id' => $catFoto->id,
                'tier' => 'bronze',
                'price' => 5500000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Bali',
                'description' => 'Liputan akad dan resepsi 6 jam oleh 1 fotografer & 1 videografer dengan highlight 3 menit.',
                'features' => ['1 Fotografer + 1 Videografer', '100 Foto Edit Editorial', 'Highlight Video 3 Menit'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $kencanaPkgSilver = ServicePackage::updateOrCreate(
            ['vendor_id' => $kencana->id, 'name' => 'Paket Signature Film & Photo'],
            [
                'category_id' => $catFoto->id,
                'tier' => 'silver',
                'price' => 10500000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Bali',
                'description' => 'Dokumentasi lengkap 10 jam dengan 2 fotografer, sinematografer, dan album cetak linen.',
                'features' => ['2 Fotografer + 1 Sinematografer', '1 Album Linen Eksklusif', 'Teaser Reels 60 Detik'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $kencanaPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $kencana->id, 'name' => 'Paket Masterpiece Cinematic (Full Day)'],
            [
                'category_id' => $catFoto->id,
                'tier' => 'gold',
                'price' => 16500000,
                'pax' => 600,
                'unit' => 'paket',
                'city' => 'Bali',
                'description' => 'Dokumentasi lengkap dari persiapan pagi, upacara, hingga after-party malam.',
                'features' => ['4 Crew Fotografer & Sinematografer', 'Same Day Edit Video Teaser', 'Liputan Drone 4K', '1 Album Leather Box'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 5: Griya MUA & Bridal Atelier (Gaun & Rias - Free Plan)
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

        VendorSubscription::updateOrCreate(
            ['vendor_id' => $griya->id, 'subscription_plan_id' => $planFree->id],
            ['billing_cycle' => 'monthly', 'start_date' => now()->subMonths(2)->toDateString(), 'end_date' => null, 'status' => 'active', 'price_paid' => 0]
        );

        $griyaPkgBronze = ServicePackage::updateOrCreate(
            ['vendor_id' => $griya->id, 'name' => 'Paket Akad & Resepsi Intimate'],
            [
                'category_id' => $catRias->id,
                'tier' => 'bronze',
                'price' => 4500000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Yogyakarta',
                'description' => 'Rias wajah pengantin flawless + sewa kebaya akad dan beskap pengantin siap pakai.',
                'features' => ['Rias Pengantin Flawless', '1 Pasang Busana Akad Ready-to-Wear', 'Free Hijab Do / Sanggul Modern'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $griyaPkgSilver = ServicePackage::updateOrCreate(
            ['vendor_id' => $griya->id, 'name' => 'Paket Bridal Couture'],
            [
                'category_id' => $catRias->id,
                'tier' => 'silver',
                'price' => 8000000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Yogyakarta',
                'description' => 'Rias pengantin + ganti busana akad ke resepsi beserta rias untuk 2 ibu pengantin.',
                'features' => ['Rias Akad & Retouch Resepsi', '2 Pasang Busana Pengantin', 'Rias 2 Ibu Pengantin'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $griyaPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $griya->id, 'name' => 'Paket Royal Bride Flawless'],
            [
                'category_id' => $catRias->id,
                'tier' => 'gold',
                'price' => 12000000,
                'pax' => 600,
                'unit' => 'paket',
                'city' => 'Yogyakarta',
                'description' => 'Makeup pengantin wanita + busana akad & resepsi lengkap dengan rias orang tua.',
                'features' => ['Makeup Retouch Hari H', '1 Pasang Busana Pengantin', 'Rias 2 Ibu & Busana 2 Ayah'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 6: Melodi Cinta Quintet (Musik & MC - Free Plan)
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

        VendorSubscription::updateOrCreate(
            ['vendor_id' => $melodi->id, 'subscription_plan_id' => $planFree->id],
            ['billing_cycle' => 'monthly', 'start_date' => now()->subMonths(2)->toDateString(), 'end_date' => null, 'status' => 'active', 'price_paid' => 0]
        );

        $melodiPkgBronze = ServicePackage::updateOrCreate(
            ['vendor_id' => $melodi->id, 'name' => 'Paket Acoustic Duo & MC'],
            [
                'category_id' => $catMusik->id,
                'tier' => 'bronze',
                'price' => 3500000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Jakarta',
                'description' => 'Vokalis + gitar/piano akustik serta MC berpengalaman dengan sound system portable 2000W.',
                'features' => ['1 Vokalis + 1 Gitar/Keyboard', 'MC Formal & Semi-Formal', 'Sound System 2000W'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $melodiPkgSilver = ServicePackage::updateOrCreate(
            ['vendor_id' => $melodi->id, 'name' => 'Paket Romantic Quartet & Sound'],
            [
                'category_id' => $catMusik->id,
                'tier' => 'silver',
                'price' => 6000000,
                'pax' => 500,
                'unit' => 'paket',
                'city' => 'Jakarta',
                'description' => 'Kuartet akustik vokal, piano, biola, dan perkusi lembut + MC untuk resepsi hangat.',
                'features' => ['4 Personel Band Akustik', 'MC Berpengalaman', 'Sound System 3000W'],
                'is_popular' => false,
                'status' => 'active',
            ]
        );

        $melodiPkg = ServicePackage::updateOrCreate(
            ['vendor_id' => $melodi->id, 'name' => 'Paket Acoustic Chamber Ensemble'],
            [
                'category_id' => $catMusik->id,
                'tier' => 'gold',
                'price' => 9500000,
                'pax' => 600,
                'unit' => 'paket',
                'city' => 'Jakarta',
                'description' => 'Penampilan akustik intim dengan alunan biola manis dan piano klasik.',
                'features' => ['2 Vokalis Duet', 'Pianis & Pemain Biola', 'MC Dwibahasa', 'Sound System 3000W'],
                'is_popular' => true,
                'status' => 'active',
            ]
        );

        // Vendor 7: Pending Vendor Verification Queue (FR-05, FR-06)
        $pendingVendor = Vendor::updateOrCreate(
            ['slug' => 'svarna-heritage-decor'],
            [
                'user_id' => $vendorUserPending->id,
                'category_id' => $catDekorasi->id,
                'name' => 'Svarna Heritage Decor',
                'category' => 'Dekorasi',
                'city' => 'Bandung',
                'rating' => 5.0,
                'reviews_count' => 0,
                'starting_price' => 19500000,
                'price_range' => 'Rp 19.500.000 - Rp 38.000.000',
                'capacity' => '200 - 600 Tamu',
                'description' => 'Spesialis dekorasi pelaminan etnik kontemporer Sunda-Jawa dengan sentuhan arsitektur modern dan rangkaian bunga segar lokal.',
                'address' => 'Jl. Setiabudi No. 78, Bandung',
                'document_notes' => 'NIB 2026009912 • Portofolio 35 Acara Pernikahan Jakarta & Bandung',
                'image_url' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => false,
                'status' => 'pending', // Waiting Admin verification
                'commission_rate' => 10.00,
            ]
        );

        VendorSubscription::updateOrCreate(
            ['vendor_id' => $pendingVendor->id, 'subscription_plan_id' => $planFree->id],
            ['billing_cycle' => 'monthly', 'start_date' => now()->toDateString(), 'end_date' => null, 'status' => 'active', 'price_paid' => 0]
        );

        // 5. Seed Vendor Availability Slots
        $eventDate = now()->addMonths(3)->format('Y-m-d');
        foreach ([$harmoni, $glasshouse, $bloom, $kencana, $griya, $melodi] as $v) {
            VendorAvailability::updateOrCreate(
                ['vendor_id' => $v->id, 'date' => $eventDate],
                ['status' => 'booked', 'notes' => 'Pesanan TJ-' . date('Ymd') . '-001']
            );
        }

        // 6. Seed Order 1: DP Paid (Active Upcoming Multi-Vendor Order, No Payouts Until Lunas per FR-34)
        $orderNumber1 = 'TJ-' . date('Ymd') . '-001';
        $order1 = Order::updateOrCreate(
            ['order_number' => $orderNumber1],
            [
                'user_id' => $customer->id,
                'groom_name' => 'Dimas Raditya',
                'bride_name' => 'Anindya Larasati',
                'email' => 'customer@temujanji.com',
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
                'service_fee' => 0, // Customer pays 0 platform fee (BM Sec 2)
                'total_amount' => 131500000,
                'dp_amount' => 39450000, // 30% DP
                'remaining_amount' => 92050000, // 70% Pelunasan
                'payment_method' => 'midtrans',
                'status' => 'dp_paid',
                'expires_at' => now()->addHours(24),
                'final_payment_due_at' => now()->addMonths(3)->subDays(7)->toDateString(), // H-7
                'notes' => 'Food tasting dijadwalkan pada hari Sabtu 2 minggu sebelum acara.',
            ]
        );

        $itemsData1 = [
            ['vendor' => $glasshouse, 'pkg' => $glassPkg, 'cat' => $catVenue, 'price' => 45000000],
            ['vendor' => $harmoni, 'pkg' => $harmoniPkg2, 'cat' => $catKatering, 'price' => 29000000],
            ['vendor' => $bloom, 'pkg' => $bloomPkg, 'cat' => $catDekorasi, 'price' => 22000000],
            ['vendor' => $kencana, 'pkg' => $kencanaPkg, 'cat' => $catFoto, 'price' => 16500000],
            ['vendor' => $griya, 'pkg' => $griyaPkg, 'cat' => $catRias, 'price' => 12000000],
            ['vendor' => $melodi, 'pkg' => $melodiPkg, 'cat' => $catMusik, 'price' => 9500000],
        ];

        foreach ($itemsData1 as $item) {
            OrderItem::updateOrCreate(
                [
                    'order_id' => $order1->id,
                    'vendor_id' => $item['vendor']->id,
                    'service_package_id' => $item['pkg']->id,
                ],
                [
                    'category_id' => $item['cat']->id,
                    'price' => $item['price'],
                    'commission_rate' => $item['vendor']->effectiveCommissionRate(), // Locked snapshot
                    'status' => $item['vendor']->id === $harmoni->id ? 'pending' : 'confirmed',
                ]
            );
        }

        Payment::updateOrCreate(
            ['order_id' => $order1->id, 'type' => 'dp'],
            [
                'amount' => 39450000,
                'payment_type' => 'bank_transfer',
                'gateway_status' => 'settlement',
                'status' => 'success',
                'transaction_id' => 'MIDTRANS-DP-' . $orderNumber1,
                'paid_at' => now()->subDay(),
            ]
        );

        // 7. Seed Order 2: Past Completed Order for Verified Review (FR-36) & Payout Record (FR-34, FR-35)
        $orderNumber2 = 'TJ-' . date('Ymd') . '-002';
        $pastDate = now()->subWeeks(2)->toDateString();
        $order2 = Order::updateOrCreate(
            ['order_number' => $orderNumber2],
            [
                'user_id' => $customer->id,
                'groom_name' => 'Raditya',
                'bride_name' => 'Anindya',
                'email' => 'customer@temujanji.com',
                'phone' => '081234567890',
                'event_date' => $pastDate,
                'event_location' => 'Pavilion Utama, Bandung',
                'guest_count' => 300,
                'vendor_id' => $harmoni->id,
                'service_package_id' => $harmoniPkg1->id,
                'package_price' => 63000000,
                'discount' => 0,
                'service_fee' => 0,
                'total_amount' => 63000000,
                'dp_amount' => 18900000,
                'remaining_amount' => 44100000,
                'payment_method' => 'midtrans',
                'status' => 'completed',
                'expires_at' => now()->subWeeks(3),
                'final_payment_due_at' => now()->subWeeks(3)->toDateString(),
                'notes' => 'Pesanan acara pertunangan & akad intimate selesai terlaksana.',
            ]
        );

        $item2Harmoni = OrderItem::updateOrCreate(
            ['order_id' => $order2->id, 'vendor_id' => $harmoni->id, 'service_package_id' => $harmoniPkg1->id],
            [
                'category_id' => $catKatering->id,
                'price' => 18000000,
                'commission_rate' => 7.00,
                'status' => 'completed',
                'completed_at' => now()->subDays(5),
            ]
        );

        $item2Glass = OrderItem::updateOrCreate(
            ['order_id' => $order2->id, 'vendor_id' => $glasshouse->id, 'service_package_id' => $glassPkg->id],
            [
                'category_id' => $catVenue->id,
                'price' => 45000000,
                'commission_rate' => 5.00,
                'status' => 'completed',
                'completed_at' => now()->subDays(5),
            ]
        );

        Payment::updateOrCreate(
            ['order_id' => $order2->id, 'type' => 'dp'],
            [
                'amount' => 18900000,
                'payment_type' => 'bank_transfer',
                'gateway_status' => 'settlement',
                'status' => 'success',
                'transaction_id' => 'MIDTRANS-DP-' . $orderNumber2,
                'paid_at' => now()->subWeeks(3),
            ]
        );

        Payment::updateOrCreate(
            ['order_id' => $order2->id, 'type' => 'final'],
            [
                'amount' => 44100000,
                'payment_type' => 'qris',
                'gateway_status' => 'settlement',
                'status' => 'success',
                'transaction_id' => 'MIDTRANS-FINAL-' . $orderNumber2,
                'paid_at' => now()->subWeeks(2)->subDays(7),
            ]
        );

        // Payout 1: Already paid by Admin
        Payout::updateOrCreate(
            ['order_item_id' => $item2Harmoni->id],
            [
                'vendor_id' => $harmoni->id,
                'gross_amount' => 18000000,
                'commission_rate' => 7.00,
                'commission_amount' => 1260000,
                'net_amount' => 16740000,
                'status' => 'paid',
                'paid_at' => now()->subDays(3),
                'transfer_reference' => 'TRF-BCA-20261119-01',
                'paid_by' => $admin->id,
                'notes' => 'Pencairan lunas via BCA Giro',
            ]
        );

        // Payout 2: Pending Admin manual disbursement (FR-35 demo)
        Payout::updateOrCreate(
            ['order_item_id' => $item2Glass->id],
            [
                'vendor_id' => $glasshouse->id,
                'gross_amount' => 45000000,
                'commission_rate' => 5.00,
                'commission_amount' => 2250000,
                'net_amount' => 42750000,
                'status' => 'pending',
                'notes' => 'Menunggu pencatatan transfer Admin',
            ]
        );

        // 8. Seed Verified Reviews (Only Harmoni reviewed on Order 2; Glass House left open for FR-36 UI demo)
        Review::updateOrCreate(
            ['vendor_id' => $harmoni->id, 'author_name' => 'Anindya Larasati'],
            [
                'user_id' => $customer->id,
                'order_item_id' => $item2Harmoni->id,
                'couple_names' => 'Raditya & Anindya',
                'role_label' => 'Acara: ' . now()->subWeeks(2)->format('F Y') . ' • Bandung',
                'rating' => 5.0,
                'content' => 'Rasa makanannya luar biasa dipuji semua tamu, terutama Roast Beef dan Zuppa Soup-nya! Pelayanan tim di hari H sangat sigap, ramah, dan meja prasmanan selalu rapi terjaga.',
                'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80',
                'date_formatted' => now()->subWeeks(2)->format('F Y'),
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

        // 9. Seed Initial AppNotifications (FR-37)
        AppNotification::firstOrCreate(
            ['user_id' => $admin->id, 'type' => 'vendor_pending', 'title' => '1 Vendor Menunggu Verifikasi'],
            [
                'message' => 'Svarna Heritage Decor telah mendaftar dengan dokumen pendukung. Tinjau untuk persetujuan katalog.',
                'action_url' => '/admin/vendor',
            ]
        );

        AppNotification::firstOrCreate(
            ['user_id' => $vendorUserHarmoni->id, 'type' => 'order_new', 'title' => "Pesanan Baru #{$orderNumber1}"],
            [
                'message' => 'Dimas Raditya & Anindya Larasati telah membayar DP. Konfirmasi ketersediaan item Anda di Pesanan Masuk.',
                'action_url' => '/mitra/pesanan',
            ]
        );

        AppNotification::firstOrCreate(
            ['user_id' => $customer->id, 'type' => 'dp_paid', 'title' => "DP #{$orderNumber1} Terverifikasi"],
            [
                'message' => 'Pembayaran DP diterima. Tanggal acara resmi terkunci! Pelunasan dijadwalkan paling lambat H-7 acara.',
                'action_url' => '/pesanan-saya',
            ]
        );
    }
}
