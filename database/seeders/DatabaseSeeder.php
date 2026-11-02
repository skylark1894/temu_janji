<?php

namespace Database\Seeders;

use App\Models\Vendor;
use App\Models\ServicePackage;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Harmoni Gourmet Banquet (Featured Vendor)
        $harmoni = Vendor::create([
            'name' => 'Harmoni Gourmet Banquet',
            'slug' => 'harmoni-gourmet-banquet',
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
                'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80',
            ],
            'themes' => [
                ['name' => 'Artisanal Appetizer Display', 'desc' => 'Canapé display dengan aksen dedaunan segar & wood platters'],
                ['name' => 'Live Carving Station', 'desc' => 'Daging panggang wagyu/australian beef dengan chef langsung'],
                ['name' => 'Dessert & Pastry Corner', 'desc' => 'Tatanan kue mini Prancis, macarons, dan cokelat praline'],
                ['name' => 'Food Tasting Eksklusif 6 Pax', 'desc' => 'Sesi icip menu lengkap sebelum penetapan final hidangan'],
            ],
            'features' => [
                'Menu Buffet 8 Pilihan Utama (Appetizer, Soup, Main Course, Dessert)',
                '3 Food Stall Spesial @ 200 Porsi (misal: Roast Beef, Zuppa Soup, Dimsum)',
                'Free Flow Infused Water, Es Teh Manis & Soft Drink Premium',
                'Dekorasi Meja Buffet & VIP Table Styling bertema Botanical/Rustic',
                'Peralatan Fine China, Glassware Berkualitas Tinggi & Linen Mewah',
                'Waiters & Food Runner berseragam rapi dan tersertifikasi hospitality bintang 5',
                'Gratis Sesi Food Tasting untuk 6 Orang Keluarga Inti',
            ],
            'is_featured' => true,
        ]);

        ServicePackage::create([
            'vendor_id' => $harmoni->id,
            'name' => 'Paket Silver Elegance (300 Pax)',
            'tier' => 'silver',
            'price' => 18000000,
            'pax' => 300,
            'description' => 'Ideal untuk resepsi intimate dengan menu buffet lengkap dan 2 stall pilihan.',
            'features' => [
                'Prasmanan Utama 300 Porsi (6 Menu)',
                '2 Food Stalls @ 150 Porsi',
                'Dessert Corner 3 Varian',
                'Food Tasting 4 Pax',
                'Peralatan Makan Lengkap & 8 Crew Hospitality',
            ],
            'is_popular' => false,
        ]);

        ServicePackage::create([
            'vendor_id' => $harmoni->id,
            'name' => 'Paket Signature Gourmet (500 Pax)',
            'tier' => 'gold',
            'price' => 29000000,
            'pax' => 500,
            'description' => 'Paket terfavorit dengan kurasi live carving station dan dekorasi VIP meja keluarga.',
            'features' => [
                'Prasmanan Utama 500 Porsi (8 Menu Lengkap)',
                '4 Food Stalls Pilihan @ 200 Porsi (Roast Beef, Salmon En Croute, Zuppa, Dimsum)',
                'Artisan Pastry & Macaron Tower',
                'Free Flow Softdrink, Mocktail & Infused Water',
                'Styling Meja VIP Pengantin & Keluarga',
                'Food Tasting Eksklusif 6 Pax',
                '14 Crew Hospitality Berseragam Khusus',
            ],
            'is_popular' => true,
        ]);

        ServicePackage::create([
            'vendor_id' => $harmoni->id,
            'name' => 'Paket Royal Grandeur (800 Pax)',
            'tier' => 'platinum',
            'price' => 45000000,
            'pax' => 800,
            'description' => 'Pengalaman kuliner mewah skala akbar dengan personal head chef di lokasi acara.',
            'features' => [
                'Prasmanan Mewah 800 Porsi (10 Menu Signature)',
                '6 Food Stalls @ 250 Porsi (Kambing Guling, Wagyu Beef, Sushi Corner, Peking Duck)',
                'Gelato Bar & Dessert Table Display Spektakuler',
                'Personal Head Chef & Sommelier Standby',
                'Food Tasting Eksklusif 8 Pax dengan Wine Pairing',
                '22 Crew Hospitality Profesional',
            ],
            'is_popular' => false,
        ]);

        Review::create([
            'vendor_id' => $harmoni->id,
            'author_name' => 'Anindya Larasati',
            'couple_names' => 'Anindya L. & Dimas',
            'role_label' => 'Acara: September 2024 • Jakarta',
            'rating' => 5.0,
            'content' => 'Rasa makanannya luar biasa dipuji semua tamu, terutama Roast Beef dan Zuppa Soup-nya! Pelayanan tim di hari H sangat sigap, ramah, dan meja prasmanan selalu rapi terjaga.',
            'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80',
            'date_formatted' => 'September 2024',
        ]);

        Review::create([
            'vendor_id' => $harmoni->id,
            'author_name' => 'Jessica Tanuwijaya',
            'couple_names' => 'Jessica & Michael',
            'role_label' => 'Acara: Juli 2024 • Bogor',
            'rating' => 5.0,
            'content' => 'Food tasting sangat menyenangkan, koki mendengarkan preferensi bumbu kami dengan detail. Alur prasmanan saat hari H mengalir lancar tanpa antrean menumpuk sama sekali.',
            'avatar_url' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=150&q=80',
            'date_formatted' => 'Juli 2024',
        ]);

        Review::create([
            'vendor_id' => $harmoni->id,
            'author_name' => 'Sarah Amalia',
            'couple_names' => 'Sarah & Fadhil',
            'role_label' => 'Acara: Mei 2024 • Jakarta',
            'rating' => 5.0,
            'content' => 'Sangat profesional! Meja VIP ditata sangat cantik sesuai tema botanical kami. Koordinasi dengan wedding planner juga mulus. Terima kasih banyak Harmoni Gourmet Banquet!',
            'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&q=80',
            'date_formatted' => 'Mei 2024',
        ]);

        // 2. The Glass House Pavilion (Venue)
        $glasshouse = Vendor::create([
            'name' => 'The Glass House Pavilion',
            'slug' => 'the-glass-house-pavilion',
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
                'Penggunaan Venue 8 Jam (Termasuk loading dekorasi)',
                'Ruang Rias VIP Pengantin & 2 Ruang Ganti Keluarga',
                'Kapasitas Parkir 150 Mobil + Layanan Valet',
                'Daya Listrik Genset Silent 60 KVA Siaga',
                'Sistem Audio & Akustik Ruang Berkualitas Tinggi',
            ],
            'is_featured' => true,
        ]);

        ServicePackage::create([
            'vendor_id' => $glasshouse->id,
            'name' => 'Paket Intimate Sunset (400 Pax)',
            'tier' => 'gold',
            'price' => 45000000,
            'pax' => 400,
            'description' => 'Sewa ballroom kaca eksklusif dan taman outdoor untuk resepsi senja romantis.',
            'features' => ['Pemakaian 8 Jam', 'Lawn & Ballroom', 'Ruang Rias VIP', 'Listrik 40 KVA', 'Free Valet Parking'],
            'is_popular' => true,
        ]);

        // 3. Bloom & Birch Studio (Dekorasi)
        $bloom = Vendor::create([
            'name' => 'Bloom & Birch Studio',
            'slug' => 'bloom-birch-studio',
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
            'gallery' => [
                'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80',
            ],
            'features' => [
                'Pelaminan Panggung 10 - 14 Meter dengan Bunga Segar Pilihan',
                'Lorong Masuk (Entrance Gate) & Karpet Jalan Pengantin Estetik',
                'Backdrop Photobooth 3D Interaktif & Meja Resepsionis',
                'Pencahayaan Ambient Warm White & Spotlight Elegan',
            ],
            'is_featured' => true,
        ]);

        ServicePackage::create([
            'vendor_id' => $bloom->id,
            'name' => 'Paket Botanical Romance',
            'tier' => 'gold',
            'price' => 22000000,
            'pax' => 500,
            'description' => 'Instalasi floral segar dominasi mawar putih, delphinium, dan dedaunan eucalyptus.',
            'features' => ['Pelaminan 12 Meter', 'Photobooth 3D', 'Lorong Bunga', 'Lighting Spotlight', 'Meja Penerima Tamu'],
            'is_popular' => true,
        ]);

        // 4. Kencana Cinematography (Fotografi & Sinema)
        $kencana = Vendor::create([
            'name' => 'Kencana Cinematography',
            'slug' => 'kencana-cinematography',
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
            'gallery' => [
                'https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80',
            ],
            'features' => [
                '2 Fotografer Senior & 2 Sinematografer Profesional',
                'Same Day Edit (SDE) Video Teaser untuk Tayang di Resepsi',
                'Liputan Drone Aerial Cinematic 4K',
                'Album Eksklusif Kulit Premium 30x40 cm (100 Halaman)',
                'Flashdisk Kayu Grafir & Google Drive Master File Sepuasnya',
            ],
            'is_featured' => true,
        ]);

        ServicePackage::create([
            'vendor_id' => $kencana->id,
            'name' => 'Paket Masterpiece Cinematic (Full Day)',
            'tier' => 'gold',
            'price' => 16500000,
            'pax' => 500,
            'description' => 'Dokumentasi lengkap dari persiapan pagi, upacara, hingga after-party malam.',
            'features' => ['4 Crew Fotografer & Sinematografer', 'Same Day Edit Video Teaser', 'Liputan Drone 4K', '1 Album Leather Box', 'All Raw + Color Graded Files'],
            'is_popular' => true,
        ]);

        // 5. Griya MUA & Bridal Atelier (Gaun & Rias)
        $griya = Vendor::create([
            'name' => 'Griya MUA & Bridal Atelier',
            'slug' => 'griya-mua-bridal-atelier',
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
            'gallery' => [
                'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1200&q=80',
            ],
            'features' => [
                'Rias Pengantin Akad / Pemberkatan & Resepsi (Retouch Standby)',
                '1 Gaun Pengantin Perdana / Kebaya Exclusive + Beskap Pengantin Pria',
                'Rias & Busana untuk 2 Ibu Pengantin & 2 Ayah Pengantin',
                'Rias untuk 4 Pagar Ayu / Bridesmaids',
                'Aksesoris Pengantin Lengkap (Siger Sunda / Paes Jogja / Tiara)',
            ],
            'is_featured' => true,
        ]);

        ServicePackage::create([
            'vendor_id' => $griya->id,
            'name' => 'Paket Royal Bride Flawless',
            'tier' => 'gold',
            'price' => 12000000,
            'pax' => 500,
            'description' => 'Makeup pengantin wanita + busana akad & resepsi lengkap dengan rias orang tua.',
            'features' => ['Makeup Retouch Hari H', '1 Pasang Busana Pengantin', 'Rias 2 Ibu & Busana 2 Ayah', '4 Bridesmaids', 'Aksesoris Kepala / Siger / Mahkota'],
            'is_popular' => true,
        ]);

        // 6. Melodi Cinta Quintet (Musik & Hiburan)
        $melodi = Vendor::create([
            'name' => 'Melodi Cinta Quintet',
            'slug' => 'melodi-cinta-quintet',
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
            'gallery' => [
                'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1200&q=80',
            ],
            'features' => [
                'Vokalis Pria & Wanita (Duet Harmonik)',
                'Pemain Grand Piano/Keyboard, Biola, Cello, dan Bass Akustik',
                'MC Formal & Semi-Formal Dwibahasa (Indonesia - Inggris)',
                'Sound System Resepsi 5.000 Watt dengan Wireless Mics Berkualitas',
                'Kustomisasi Request Lagu Khusus untuk Grand Entrance & First Dance',
            ],
            'is_featured' => true,
        ]);

        ServicePackage::create([
            'vendor_id' => $melodi->id,
            'name' => 'Paket Acoustic Chamber Ensemble',
            'tier' => 'gold',
            'price' => 9500000,
            'pax' => 500,
            'description' => 'Penampilan akustik intim dengan alunan biola manis dan piano klasik.',
            'features' => ['2 Vokalis Duet', 'Pianis & Pemain Biola', 'MC Profesional Dwibahasa', 'Sound System 3000W', 'Lagu Permintaan Khusus'],
            'is_popular' => true,
        ]);

        // Initial Demo Order
        Order::create([
            'order_number' => 'TJ-' . date('Ymd') . '-001',
            'groom_name' => 'Dimas Raditya',
            'bride_name' => 'Anindya Larasati',
            'email' => 'dimas.anindya@gmail.com',
            'phone' => '081234567890',
            'event_date' => date('Y-m-d', strtotime('+3 months')),
            'event_location' => 'Grand Ballroom The Glass House, Bandung',
            'guest_count' => 500,
            'vendor_id' => $harmoni->id,
            'service_package_id' => $harmoni->packages()->where('tier', 'gold')->first()->id,
            'package_price' => 29000000,
            'discount' => 2500000,
            'service_fee' => 150000,
            'total_amount' => 26650000,
            'dp_amount' => 7995000,
            'payment_method' => 'bca_va',
            'status' => 'confirmed',
            'notes' => 'Food tasting dijadwalkan pada hari Sabtu 2 minggu sebelum acara.',
        ]);
    }
}
