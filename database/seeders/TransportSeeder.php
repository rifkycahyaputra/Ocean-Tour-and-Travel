<?php

namespace Database\Seeders;

use App\Models\Transport;
use Illuminate\Database\Seeder;

class TransportSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            ['name' => 'Toyota Avanza', 'slug' => 'toyota-avanza', 'category' => 'mpv', 'price_per_day' => 700000, 'sort_order' => 10],
            ['name' => 'Innova Reborn', 'slug' => 'innova-reborn', 'category' => 'mpv', 'price_per_day' => 900000, 'sort_order' => 20],
            ['name' => 'Hiace Commuter', 'slug' => 'hiace-commuter', 'category' => 'minibus', 'price_per_day' => 1200000, 'sort_order' => 30],
            ['name' => 'Toyota Fortuner', 'slug' => 'toyota-fortuner', 'category' => 'suv', 'price_per_day' => 1400000, 'sort_order' => 40],
            ['name' => 'Innova Zenix Type Q', 'slug' => 'toyota-innova-zenix', 'category' => 'mpv', 'price_per_day' => 1400000, 'sort_order' => 50],
            ['name' => 'Toyota Hiace Premio', 'slug' => 'toyota-hiace-premio', 'category' => 'minibus', 'price_per_day' => 1400000, 'sort_order' => 60],
            ['name' => 'Hiace Luxury Premio', 'slug' => 'hiace-luxury-premio', 'category' => 'luxury_van', 'price_per_day' => 2500000, 'sort_order' => 70],
        ];

        foreach ($vehicles as $vehicle) {
            $transport = Transport::query()->firstOrNew(['slug' => $vehicle['slug']]);
            $existingImage = $transport->image;

            $transport->fill([
                ...$vehicle,
                'seat_capacity' => null,
                'image' => $existingImage ?: 'img/transport-placeholder.svg',
                'description' => [
                    'id' => 'Sewa kendaraan termasuk mobil, BBM, dan driver untuk perjalanan Full Day.',
                    'en' => 'Full-day vehicle rental including vehicle, fuel, and driver.',
                ],
                'features' => [
                    'id' => ['Mobil', 'BBM', 'Driver'],
                    'en' => ['Vehicle rental', 'Fuel included', 'Driver included'],
                ],
                'badge' => null,
                'is_active' => true,
            ]);

            $transport->save();
        }
    }
}
