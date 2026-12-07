<?php

namespace Database\Factories;

use App\Models\Transport;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Transport> */
class TransportFactory extends Factory
{
    protected $model = Transport::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999999),
            'category' => fake()->randomElement(Transport::CATEGORIES),
            'seat_capacity' => fake()->numberBetween(2, 50),
            'price_per_day' => fake()->numberBetween(350000, 2500000),
            'image' => 'https://example.test/transport.jpg',
            'description' => ['id' => fake()->sentence(), 'en' => fake()->sentence()],
            'features' => ['id' => [], 'en' => []],
            'badge' => null,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
