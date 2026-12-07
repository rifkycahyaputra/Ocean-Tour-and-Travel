<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TourGallery;
use App\Models\TourItinerary;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // Tours - 12 Paket Tour Lengkap
        // ============================================================
        $tours = [
            [
                'name' => 'Bali Signature Temple & Culture Tour',
                'slug' => 'bali-signature-temple-culture',
                'destination' => 'bali',
                'short_description' => 'Jelajahi kuil-kuil ikonik Bali dengan pemandu profesional multibahasa dalam satu hari penuh.',
                'image_url' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 850000,
                'original_price' => 1000000,
                'max_pax' => 12,
                'badge' => 'Most Popular',
                'includes' => 'Transport,Guide,Makan Siang,Tiket Masuk',
                'rating' => 4.9,
            ],
            [
                'name' => 'Lombok Trekking & Waterfall Adventure',
                'slug' => 'lombok-trekking-waterfall',
                'destination' => 'lombok',
                'short_description' => 'Nikmati keindahan air terjun tersembunyi Lombok dengan trekking yang menantang dan pemandangan memukau.',
                'image_url' => 'https://images.unsplash.com/photo-1588883652390-45b5f693eda2?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 650000,
                'original_price' => null,
                'max_pax' => 10,
                'badge' => 'New',
                'includes' => 'Transport,Guide,Makan Siang,Perlengkapan Trekking',
                'rating' => 4.8,
            ],
            [
                'name' => 'Gili Islands Snorkeling & Hopping',
                'slug' => 'gili-snorkeling-island-hopping',
                'destination' => 'gili',
                'short_description' => 'Eksplorasi tiga pulau Gili dengan snorkeling di spot terbaik, bertemu penyu, dan menikmati sunset.',
                'image_url' => 'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 750000,
                'original_price' => null,
                'max_pax' => 15,
                'badge' => 'Best Deal',
                'includes' => 'Transport,Speedboat,Snorkeling Gear,Makan Siang',
                'rating' => 4.9,
            ],
            [
                'name' => 'Bali Instagrammable Spots Tour',
                'slug' => 'bali-instagrammable-spots',
                'destination' => 'bali',
                'short_description' => 'Abadikan momen terbaik di spot-spot instagramable Bali: Lempuyang, Tegalalang, dan Tirta Gangga.',
                'image_url' => 'https://images.unsplash.com/photo-1577717903310-2d0a5a6c4a9a?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 750000,
                'original_price' => 900000,
                'max_pax' => 8,
                'badge' => 'Trending',
                'includes' => 'Transport,Guide,Makan Siang,Foto Dokumentasi',
                'rating' => 4.7,
            ],
            [
                'name' => 'Lombok 3 Islands Hopping',
                'slug' => 'lombok-3-islands-hopping',
                'destination' => 'lombok',
                'short_description' => 'Kunjungi tiga pulau eksotis: Gili Nanggu, Gili Kedis, dan Gili Sudak dengan snorkeling dan BBQ seafood.',
                'image_url' => 'https://images.unsplash.com/photo-1619308637268-7fc72a1cf493?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 550000,
                'original_price' => 700000,
                'max_pax' => 20,
                'badge' => 'Best Value',
                'includes' => 'Kapal,Snorkeling Gear,Makan Siang BBQ,Mineral Water',
                'rating' => 4.8,
            ],
            [
                'name' => 'Gili Trawangan Party & Sunset Tour',
                'slug' => 'gili-trawangan-party-sunset',
                'destination' => 'gili',
                'short_description' => 'Rasakan kehidupan malam Gili T dengan sunset cruise dan party di beach club terkenal.',
                'image_url' => 'https://images.unsplash.com/photo-1534190239940-9ba8944ea261?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 850000,
                'original_price' => null,
                'max_pax' => 10,
                'badge' => 'Premium',
                'includes' => 'Private Boat,Welcome Drink,Snorkeling,Party Entry',
                'rating' => 4.6,
            ],
            [
                'name' => 'Bali Nusa Penida West & East Tour',
                'slug' => 'bali-nusa-penida-west-east',
                'destination' => 'bali',
                'short_description' => 'Jelajahi keindahan Nusa Penida dalam 2 hari: Kelingking, Angel Billabong, Broken Beach, dan Diamond Beach.',
                'image_url' => 'https://images.unsplash.com/photo-1606234378527-eb5b2bd32c32?w=800&h=600&fit=crop',
                'duration' => '2 Days',
                'price' => 1500000,
                'original_price' => 1850000,
                'max_pax' => 6,
                'badge' => 'Recommended',
                'includes' => 'Fast Boat,Hotel,Makan 2x,Transport,Guide',
                'rating' => 4.9,
            ],
            [
                'name' => 'Lombok Mount Rinjani Trekking 2D1N',
                'slug' => 'lombok-rinjani-trekking-2d1n',
                'destination' => 'lombok',
                'short_description' => 'Tantang diri Anda mendaki Gunung Rinjani dengan pemandangan danau kawah yang spektakuler.',
                'image_url' => 'https://images.unsplash.com/photo-1566396481056-32c0c2b3e8c2?w=800&h=600&fit=crop',
                'duration' => '2 Days',
                'price' => 1850000,
                'original_price' => null,
                'max_pax' => 8,
                'badge' => 'Challenging',
                'includes' => 'Guide,Porters,Tenda,Makan,Perlengkapan Camping',
                'rating' => 4.9,
            ],
            [
                'name' => 'Gili Meno Turtle Paradise Tour',
                'slug' => 'gili-meno-turtle-paradise',
                'destination' => 'gili',
                'short_description' => 'Bertemu langsung dengan penyu di habitat aslinya dan menikmati keindahan bawah laut Gili Meno.',
                'image_url' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 680000,
                'original_price' => 800000,
                'max_pax' => 12,
                'badge' => 'Family Friendly',
                'includes' => 'Speedboat,Snorkeling Guide,Underwater Camera,Makan Siang',
                'rating' => 4.8,
            ],
            [
                'name' => 'Bali Ubud Spiritual & Yoga Retreat',
                'slug' => 'bali-ubud-spiritual-yoga',
                'destination' => 'bali',
                'short_description' => 'Temukan ketenangan dengan yoga pagi, meditasi, dan kunjungan ke pura-pura suci di Ubud.',
                'image_url' => 'https://images.unsplash.com/photo-1545389336-cf090694435e?w=800&h=600&fit=crop',
                'duration' => '3 Days',
                'price' => 2500000,
                'original_price' => 3200000,
                'max_pax' => 15,
                'badge' => 'Wellness',
                'includes' => 'Akomodasi,Vegetarian Meal,Yoga Class,Meditation Guide',
                'rating' => 4.9,
            ],
            [
                'name' => 'Lombok Pink Beach & Savana Tour',
                'slug' => 'lombok-pink-beach-savana',
                'destination' => 'lombok',
                'short_description' => 'Nikmati keunikan pantai berpasir pink dan savana hijau di ujung timur Lombok.',
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&h=600&fit=crop',
                'duration' => '1 Day',
                'price' => 580000,
                'original_price' => null,
                'max_pax' => 12,
                'badge' => 'Hidden Gem',
                'includes' => 'Transport,Guide,Makan Siang,Mineral Water',
                'rating' => 4.7,
            ],
            [
                'name' => 'Bali & Lombok Discovery 6 Days',
                'slug' => 'bali-lombok-discovery-6days',
                'destination' => 'bali',
                'short_description' => 'Paket kombinasi eksplorasi Bali dan Lombok lengkap dengan transportasi dan akomodasi.',
                'image_url' => 'https://images.unsplash.com/photo-1573790387430-6e2b4a9b0152?w=800&h=600&fit=crop',
                'duration' => '6 Days',
                'price' => 5500000,
                'original_price' => 7200000,
                'max_pax' => 8,
                'badge' => 'Luxury',
                'includes' => 'Hotel 5 Hari,Transport antar pulau,Makan 5x,Guide',
                'rating' => 5.0,
            ],
        ];

        foreach ($tours as $tourData) {
            $tour = Tour::create($tourData);

            // Custom itinerary berdasarkan durasi
            $duration = $tourData['duration'];
            $days = (int) filter_var($duration, FILTER_SANITIZE_NUMBER_INT);

            if ($days == 1) {
                $this->createOneDayItinerary($tour);
            } elseif ($days == 2) {
                $this->createTwoDayItinerary($tour);
            } elseif ($days >= 3) {
                $this->createMultiDayItinerary($tour, $days);
            }

            // Gallery dengan 3-4 foto
            $this->createGallery($tour, $tourData);
        }

        // ============================================================
        // Customers & Reviews (lebih realistis)
        // ============================================================
        $customers = [
            ['name' => 'Andi Pratama',      'email' => 'andi@example.com',     'country' => 'Indonesia'],
            ['name' => 'Sarah Johnson',     'email' => 'sarah@example.com',    'country' => 'Australia'],
            ['name' => 'Kenji Tanaka',      'email' => 'kenji@example.com',    'country' => 'Japan'],
            ['name' => 'Maria Garcia',      'email' => 'maria@example.com',    'country' => 'Spain'],
            ['name' => 'John Smith',        'email' => 'john@example.com',     'country' => 'UK'],
            ['name' => 'Liu Wei',           'email' => 'liu@example.com',      'country' => 'China'],
            ['name' => 'Emma Watson',       'email' => 'emma@example.com',     'country' => 'France'],
            ['name' => 'Michael Brown',     'email' => 'michael@example.com',  'country' => 'USA'],
            ['name' => 'Siti Nurhaliza',    'email' => 'siti@example.com',     'country' => 'Malaysia'],
            ['name' => 'David Lee',         'email' => 'david@example.com',    'country' => 'Singapore'],
        ];

        foreach ($customers as $c) {
            Customer::create($c);
        }

        $tourIds = Tour::pluck('id')->toArray();
        $customerIds = Customer::pluck('id')->toArray();

        $reviewComments = [
            'Amazing experience! The guide was very knowledgeable and friendly.',
            'Totally worth it! Will recommend to my friends and family.',
            'The scenery was breathtaking, and everything was well organized.',
            'Good value for money. The transportation was comfortable.',
            'Exceeded my expectations! The itinerary was perfect.',
            'The tour was great, but the lunch could be better.',
            'Best tour ever! The guide went above and beyond.',
            'Beautiful places and professional service. Thank you!',
            'Sangat memuaskan! Pemandu ramah dan profesional.',
            'Luar biasa! Pengalaman yang tidak akan terlupakan.',
        ];

        foreach ($tourIds as $tourId) {
            // Setiap tour punya 3-7 review
            $numReviews = rand(3, 7);
            $usedCustomers = [];

            for ($i = 0; $i < $numReviews; $i++) {
                // Hindari customer yang sama dalam satu tour
                $availableCustomers = array_diff($customerIds, $usedCustomers);
                if (empty($availableCustomers)) {
                    break;
                }

                $customerId = $availableCustomers[array_rand($availableCustomers)];
                $usedCustomers[] = $customerId;

                Review::create([
                    'tour_id' => $tourId,
                    'customer_id' => $customerId,
                    'rating' => rand(4, 5),
                    'comment' => $reviewComments[array_rand($reviewComments)],
                    'is_approved' => true,
                    'created_at' => now()->subDays(rand(1, 60)),
                ]);
            }
        }
    }

    private function createOneDayItinerary($tour)
    {
        $itineraries = [
            [
                'day_number' => 1,
                'title' => 'Penjemputan & Perjalanan',
                'description' => 'Dijemput dari hotel pukul 08.00 WITA oleh guide profesional. Perjalanan menuju destinasi pertama dengan kendaraan ber-AC yang nyaman.',
            ],
            [
                'day_number' => 1,
                'title' => 'Eksplorasi Destinasi Utama',
                'description' => 'Menikmati keindahan destinasi utama dengan waktu yang cukup untuk berfoto dan mengeksplorasi area sekitar.',
            ],
            [
                'day_number' => 1,
                'title' => 'Makan Siang di Restoran Lokal',
                'description' => 'Menyantap hidangan lezat khas daerah di restoran terpilih dengan pemandangan yang indah.',
            ],
            [
                'day_number' => 1,
                'title' => 'Kunjungan Spot Tambahan & Kembali',
                'description' => 'Mengunjungi spot menarik lainnya sebelum kembali ke hotel. Estimasi tiba di hotel sekitar pukul 17.00 WITA.',
            ],
        ];

        foreach ($itineraries as $itin) {
            TourItinerary::create(array_merge(['tour_id' => $tour->id], $itin));
        }
    }

    private function createTwoDayItinerary($tour)
    {
        $itineraries = [
            // Day 1
            [
                'day_number' => 1,
                'title' => 'Hari 1: Penjemputan & Aktivitas',
                'description' => 'Pukul 07.00 dijemput dari hotel. Perjalanan menuju lokasi pertama. Check-in hotel/akomodasi. Aktivitas utama hari pertama.',
            ],
            [
                'day_number' => 1,
                'title' => 'Makan Malam & Istirahat',
                'description' => 'Makan malam di restoran lokal. Free time dan istirahat di hotel.',
            ],
            // Day 2
            [
                'day_number' => 2,
                'title' => 'Hari 2: Sunrise & Aktivitas Pagi',
                'description' => 'Pukul 05.00 persiapan untuk melihat sunrise (jika tersedia). Sarapan pagi dan lanjut aktivitas.',
            ],
            [
                'day_number' => 2,
                'title' => 'Kembali ke Hotel Asal',
                'description' => 'Makan siang, packing, dan perjalanan kembali ke hotel awal. Estimasi tiba sore hari.',
            ],
        ];

        foreach ($itineraries as $itin) {
            TourItinerary::create(array_merge(['tour_id' => $tour->id], $itin));
        }
    }

    private function createMultiDayItinerary($tour, $days)
    {
        for ($i = 1; $i <= $days; $i++) {
            if ($i == 1) {
                $title = "Hari {$i}: Kedatangan & Pembukaan";
                $description = 'Penjemputan di bandara/hotel. Welcome dinner dan perkenalan dengan guide. Check-in akomodasi.';
            } elseif ($i == $days) {
                $title = "Hari {$i}: Aktivitas Terakhir & Kepulangan";
                $description = 'Aktivitas pagi terakhir, check-out hotel, dan transfer ke bandara/hotel awal.';
            } else {
                $title = "Hari {$i}: Eksplorasi & Petualangan";
                $description = 'Menikmati destinasi pilihan hari ini dengan aktivitas seru dan pemandangan menakjubkan. Makan siang disediakan di restoran lokal terbaik.';
            }

            TourItinerary::create([
                'tour_id' => $tour->id,
                'day_number' => $i,
                'title' => $title,
                'description' => $description,
            ]);
        }
    }

    private function createGallery($tour, $tourData)
    {
        // Generate 3-4 foto gallery untuk setiap tour
        $baseImage = $tourData['image_url'];
        $galleryImages = [
            $baseImage,
            str_replace('w=800&h=600', 'w=800&h=600&sig=1', $baseImage),
            str_replace('w=800&h=600', 'w=800&h=600&sig=2', $baseImage),
        ];

        if ($tourData['destination'] == 'bali') {
            $galleryImages[] = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&h=600&fit=crop&sig=3';
        } elseif ($tourData['destination'] == 'lombok') {
            $galleryImages[] = 'https://images.unsplash.com/photo-1588883652390-45b5f693eda2?w=800&h=600&fit=crop&sig=3';
        } else {
            $galleryImages[] = 'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?w=800&h=600&fit=crop&sig=3';
        }

        foreach ($galleryImages as $index => $imageUrl) {
            TourGallery::create([
                'tour_id' => $tour->id,
                'image_url' => $imageUrl,
                'caption' => $tourData['name'].' - Photo '.($index + 1),
                'sort_order' => $index,
            ]);
        }
    }
}
