<?php

use App\Models\Tour;
use App\Models\TourPrice;
use App\Models\Transport;
use App\Models\User;
use Database\Seeders\TransportSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function transportAdmin(): User
{
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    test()->actingAs($admin);

    return $admin;
}

function transportPayload(array $overrides = []): array
{
    return array_replace([
        'name' => 'Toyota Test',
        'slug' => 'toyota-test',
        'category' => 'mpv',
        'seat_capacity' => 7,
        'price_per_day' => '350000.00',
        'price_usd' => null,
        'image' => UploadedFile::fake()->image('vehicle.jpg'),
        'description' => ['id' => 'Deskripsi ID', 'en' => 'Description EN'],
        'features' => ['id' => "AC\nDriver", 'en' => "Air conditioning\nDriver"],
        'badge' => 'vip',
        'is_active' => '1',
        'sort_order' => 10,
    ], $overrides);
}

it('protects transport management with admin middleware', function (): void {
    $transport = Transport::factory()->create();

    $this->get(route('admin.transports.index'))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create(['role' => User::ROLE_USER]))
        ->get(route('admin.transports.index'))->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => User::ROLE_IT]))
        ->get(route('admin.transports.index'))->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))
        ->get(route('admin.transports.index'))->assertOk()->assertSee($transport->name);
});

it('shows transport thumbnails, independent currency values, USD status, order, and publication state to admins', function (): void {
    transportAdmin();
    $transport = Transport::factory()->create([
        'price_per_day' => '700000.00', 'price_usd' => null, 'sort_order' => 42,
        'is_active' => true, 'seat_capacity' => null,
    ]);
    $priced = Transport::factory()->create([
        'name' => 'USD Available Vehicle', 'price_per_day' => '900000.00', 'price_usd' => '125.50', 'is_active' => false,
    ]);

    $this->get(route('admin.transports.index'))
        ->assertOk()
        ->assertSee($transport->image_url, false)
        ->assertSee('Rp 700.000')
        ->assertSee('Not Set')
        ->assertSee('42')
        ->assertSee('Active')
        ->assertSee('$125.50')
        ->assertSee('Available')
        ->assertSee('Inactive');
});

it('shows an empty state when admins have no transport records', function (): void {
    transportAdmin();

    $this->get(route('admin.transports.index'))
        ->assertOk()
        ->assertSee('Belum ada kendaraan')
        ->assertSee(route('admin.transports.create'), false);
});

it('creates edits filters and deletes a transport with managed photo cleanup', function (): void {
    Storage::fake('public');
    transportAdmin();
    $payload = transportPayload();

    $this->post(route('admin.transports.store'), $payload)->assertRedirect();
    $transport = Transport::query()->where('slug', 'toyota-test')->firstOrFail();
    expect((float) $transport->price_per_day)->toBe(350000.0)
        ->and($transport->features['en'])->toBe(['Air conditioning', 'Driver']);
    Storage::disk('public')->assertExists($transport->image);

    $this->get(route('admin.transports.index', ['q' => 'Toyota', 'category' => 'mpv', 'status' => 'active']))
        ->assertOk()->assertSee('Toyota Test');

    $this->put(route('admin.transports.update', $transport), transportPayload([
        'name' => 'Toyota Updated', 'slug' => 'toyota-updated', 'price_per_day' => '400000',
        'image' => UploadedFile::fake()->image('updated.png'),
    ]))->assertRedirect();
    $transport->refresh();
    expect($transport->name)->toBe('Toyota Updated')
        ->and((float) $transport->price_per_day)->toBe(400000.0);

    $newImage = $transport->image;
    $this->patch(route('admin.transports.status', $transport))->assertRedirect();
    expect($transport->fresh()->is_active)->toBeFalse();

    $this->delete(route('admin.transports.destroy', $transport))->assertRedirect();
    expect(Transport::query()->whereKey($transport->id)->exists())->toBeFalse();
    Storage::disk('public')->assertMissing($newImage);
});

it('validates transport fields and rejects unsafe image types', function (): void {
    Storage::fake('public');
    transportAdmin();

    $this->post(route('admin.transports.store'), transportPayload([
        'price_per_day' => '-1', 'seat_capacity' => '0', 'image' => UploadedFile::fake()->create('bad.svg', 50, 'image/svg+xml'),
    ]))->assertSessionHasErrors(['price_per_day', 'seat_capacity', 'image']);
});

it('shows only active vehicles publicly and sends database price to WhatsApp', function (): void {
    $active = Transport::factory()->create(['name' => 'Public Van', 'price_per_day' => '450000.00', 'is_active' => true]);
    Transport::factory()->create(['name' => 'Hidden Van', 'is_active' => false]);

    $this->get(route('transportation', ['locale' => 'en']))
        ->assertOk()->assertSee('Public Van')->assertDontSee('Hidden Van');
    $this->get('/en/Transportation')->assertOk()->assertSee('Public Van');

    $response = $this->post(route('transportation.booking.whatsapp', ['locale' => 'en']), [
        'customer_name' => 'Alex', 'customer_phone' => '+1 555 1234', 'transport_id' => $active->id,
        'start_date' => now()->addDay()->toDateString(), 'duration_days' => 2,
        'pickup_location' => 'Airport', 'notes' => 'Window seat', 'price_per_day' => '1', 'price_usd' => '0.01',
    ])->assertRedirect();
    $whatsAppUrl = $response->headers->get('Location');
    parse_str((string) parse_url((string) $whatsAppUrl, PHP_URL_QUERY), $query);
    expect($whatsAppUrl)->toStartWith('https://wa.me/')
        ->and(rawurldecode($query['text'] ?? ''))->toContain('Price/day: USD price on request; this is not a final booking price.')
        ->and(rawurldecode($query['text'] ?? ''))->toContain('Vehicle: Public Van')
        ->and(rawurldecode($query['text'] ?? ''))->not->toContain('IDR')
        ->and(rawurldecode($query['text'] ?? ''))->not->toContain('Rp 450.000');

    $this->post(route('transportation.booking.whatsapp', ['locale' => 'id']), [
        'customer_name' => 'Alex', 'customer_phone' => '08123456789', 'transport_id' => Transport::query()->where('name', 'Hidden Van')->value('id'),
        'start_date' => now()->addDay()->toDateString(), 'duration_days' => 1, 'pickup_location' => 'Hotel',
    ])->assertSessionHasErrors('transport_id');
});

it('escapes localized descriptions and features in the public fleet', function (): void {
    Transport::factory()->create([
        'description' => ['id' => '<script>alert(1)</script>', 'en' => '<b>safe text</b>'],
        'features' => ['id' => ['<img src=x onerror=alert(1)>'], 'en' => ['Comfort']],
        'is_active' => true,
    ]);

    $this->get(route('transportation', ['locale' => 'id']))
        ->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('seeds the brochure fleet idempotently while preserving unrelated vehicles and photos', function (): void {
    Storage::fake('public');
    $existingPhoto = 'https://example.test/valid-avanza-photo.jpg';
    Transport::factory()->create([
        'name' => 'Old Avanza label', 'slug' => 'toyota-avanza', 'image' => $existingPhoto,
        'seat_capacity' => 7, 'price_per_day' => 350000, 'price_usd' => '55.25', 'badge' => 'vip',
    ]);
    $unlistedVehicle = Transport::factory()->create(['name' => 'Keep this vehicle', 'slug' => 'keep-this-vehicle', 'is_active' => false]);

    $this->seed(TransportSeeder::class);
    $this->seed(TransportSeeder::class);

    expect(Transport::query()->count())->toBe(8)
        ->and(Transport::query()->where('slug', 'toyota-avanza')->count())->toBe(1)
        ->and(Transport::query()->where('slug', 'toyota-avanza')->value('name'))->toBe('Toyota Avanza')
        ->and((float) Transport::query()->where('slug', 'toyota-avanza')->value('price_per_day'))->toBe(700000.0)
        ->and((float) Transport::query()->where('slug', 'toyota-avanza')->value('price_usd'))->toBe(55.25)
        ->and(Transport::query()->where('slug', 'toyota-avanza')->value('image'))->toBe($existingPhoto)
        ->and(Transport::query()->where('slug', 'toyota-avanza')->value('seat_capacity'))->toBeNull()
        ->and(Transport::query()->whereKey($unlistedVehicle->id)->exists())->toBeTrue();

    $brochureVehicles = Transport::query()->whereIn('slug', [
        'toyota-avanza', 'innova-reborn', 'hiace-commuter', 'toyota-fortuner',
        'toyota-innova-zenix', 'toyota-hiace-premio', 'hiace-luxury-premio',
    ])->orderBy('sort_order')->get();

    expect($brochureVehicles->pluck('name')->all())->toBe([
        'Toyota Avanza', 'Innova Reborn', 'Hiace Commuter', 'Toyota Fortuner',
        'Innova Zenix Type Q', 'Toyota Hiace Premio', 'Hiace Luxury Premio',
    ])
        ->and($brochureVehicles->pluck('price_per_day')->map(fn ($price): float => (float) $price)->all())
        ->toBe([700000.0, 900000.0, 1200000.0, 1400000.0, 1400000.0, 1400000.0, 2500000.0])
        ->and($brochureVehicles->every(fn (Transport $vehicle): bool => $vehicle->seat_capacity === null && $vehicle->badge === null))->toBeTrue()
        ->and($brochureVehicles->first()->features)->toBe([
            'id' => ['Mobil', 'BBM', 'Driver'],
            'en' => ['Vehicle rental', 'Fuel included', 'Driver included'],
        ]);

    $this->get(route('transportation', ['locale' => 'id']))
        ->assertOk()
        ->assertSee('Toyota Avanza')->assertSee('Rp 700.000')
        ->assertSee('img/transport-placeholder.svg')
        ->assertSee('Innova Reborn')->assertSee('Rp 900.000')
        ->assertSee('Mobil')->assertSee('BBM')->assertSee('Driver')
        ->assertDontSee('kursi', false);
    $this->get('/id/Transportation')->assertOk()->assertSee('Toyota Avanza')->assertSee('Rp 700.000');
    $this->get(route('transportation', ['locale' => 'en']))
        ->assertOk()
        ->assertSee('Toyota Hiace Premio')->assertSee('Price on Request')
        ->assertDontSee('Rp 1.400.000')
        ->assertSee('Vehicle rental')->assertSee('Fuel included')->assertSee('Driver included')
        ->assertDontSee('seats', false);
    $this->get('/en/Transportation')->assertOk()->assertSee('Toyota Hiace Premio')->assertSee('Price on Request');
});

it('uses IDR in Indonesian public pages and USD in English pages without currency fallback', function (): void {
    Transport::factory()->create([
        'name' => 'Manual USD Vehicle', 'price_per_day' => '700000.00', 'price_usd' => '129.95', 'is_active' => true,
    ]);
    Transport::factory()->create([
        'name' => 'USD Quote Vehicle', 'price_per_day' => '900000.00', 'price_usd' => null, 'is_active' => true,
    ]);

    $this->get('/id/transportation')
        ->assertOk()->assertSee('Rp 700.000')->assertSee('Rp 900.000')
        ->assertDontSee('$129.95')->assertDontSee('Price on Request');
    $this->get('/en/transportation')
        ->assertOk()->assertSee('$129.95')->assertSee('Price on Request')
        ->assertDontSee('Rp 700.000')->assertDontSee('Rp 900.000');
});

it('lets admins set and clear USD without changing IDR or transport status', function (): void {
    Storage::fake('public');
    transportAdmin();
    $transport = Transport::factory()->create([
        'price_per_day' => '700000.00', 'price_usd' => null, 'is_active' => false,
    ]);
    $payload = transportPayload([
        'name' => $transport->name, 'slug' => $transport->slug, 'category' => $transport->category,
        'seat_capacity' => null, 'price_per_day' => '700000.00', 'price_usd' => '123.45',
        'image' => null, 'is_active' => '0',
    ]);

    $this->put(route('admin.transports.update', $transport), $payload)->assertRedirect();
    expect((float) $transport->fresh()->price_usd)->toBe(123.45)
        ->and((float) $transport->fresh()->price_per_day)->toBe(700000.0)
        ->and($transport->fresh()->is_active)->toBeFalse();

    $payload['price_usd'] = '';
    $this->put(route('admin.transports.update', $transport), $payload)->assertRedirect();
    expect($transport->fresh()->price_usd)->toBeNull()
        ->and((float) $transport->fresh()->price_per_day)->toBe(700000.0)
        ->and($transport->fresh()->is_active)->toBeFalse();
});

it('keeps the existing image when an admin edits without choosing a replacement and previews new uploads', function (): void {
    Storage::fake('public');
    transportAdmin();
    $imagePath = 'transports/existing.jpg';
    Storage::disk('public')->put($imagePath, 'existing image bytes');
    $transport = Transport::factory()->create(['image' => $imagePath]);

    $this->get(route('admin.transports.edit', $transport))
        ->assertOk()
        ->assertSee(Storage::disk('public')->url($imagePath), false)
        ->assertSee('id="image-preview"', false)
        ->assertSee('URL.createObjectURL', false)
        ->assertSee('One feature per line', false);

    $this->put(route('admin.transports.update', $transport), transportPayload([
        'name' => $transport->name,
        'slug' => $transport->slug,
        'category' => $transport->category,
        'seat_capacity' => null,
        'price_per_day' => (string) $transport->price_per_day,
        'price_usd' => null,
        'image' => null,
    ]))->assertRedirect();

    expect($transport->fresh()->image)->toBe($imagePath);
    Storage::disk('public')->assertExists($imagePath);
});

it('validates USD pricing as optional nonnegative decimal values with at most two digits', function (): void {
    transportAdmin();
    $transport = Transport::factory()->create(['price_usd' => null]);

    foreach (['-1.00', '12.345', 'not-a-price'] as $invalidPrice) {
        $this->put(route('admin.transports.update', $transport), transportPayload([
            'name' => $transport->name, 'slug' => $transport->slug,
            'price_per_day' => (string) $transport->price_per_day,
            'price_usd' => $invalidPrice, 'image' => null,
        ]))->assertSessionHasErrors('price_usd');
    }
});

it('uses manual USD for English WhatsApp bookings and requests a quote without an IDR fallback', function (): void {
    $pricedTransport = Transport::factory()->create([
        'name' => 'USD Priced Van', 'price_per_day' => '1400000.00', 'price_usd' => '89.50',
    ]);
    $quoteTransport = Transport::factory()->create([
        'name' => 'USD Quote Van', 'price_per_day' => '2500000.00', 'price_usd' => null,
    ]);
    $payload = [
        'customer_name' => 'Jordan', 'customer_phone' => '+1 555 1234',
        'start_date' => now()->addDay()->toDateString(), 'duration_days' => 1,
        'pickup_location' => 'Airport', 'price_per_day' => '1', 'price_usd' => '0.01',
    ];

    $response = $this->post(route('transportation.booking.whatsapp', ['locale' => 'en']), $payload + ['transport_id' => $pricedTransport->id]);
    parse_str((string) parse_url((string) $response->headers->get('Location'), PHP_URL_QUERY), $pricedQuery);
    $pricedMessage = rawurldecode($pricedQuery['text'] ?? '');
    expect($pricedMessage)->toContain('Price/day: USD 89.50')
        ->and($pricedMessage)->not->toContain('IDR')
        ->and($pricedMessage)->not->toContain('Rp 1');

    $response = $this->post(route('transportation.booking.whatsapp', ['locale' => 'en']), $payload + ['transport_id' => $quoteTransport->id]);
    parse_str((string) parse_url((string) $response->headers->get('Location'), PHP_URL_QUERY), $quoteQuery);
    $quoteMessage = rawurldecode($quoteQuery['text'] ?? '');
    expect($quoteMessage)->toContain('USD price on request')
        ->and($quoteMessage)->toContain('not a final booking price')
        ->and($quoteMessage)->not->toContain('IDR')
        ->and($quoteMessage)->not->toContain('Rp 2.500.000');
});

it('does not modify tour prices when transport pricing is updated or seeded', function (): void {
    $tour = Tour::create([
        'name' => 'Tour Pricing Regression', 'slug' => 'tour-pricing-regression',
        'destination' => 'bali', 'short_description' => 'Test tour.',
        'image_url' => 'https://example.test/tour.jpg', 'duration' => '1 Day',
        'price' => 765432, 'original_price' => 876543, 'includes' => 'Guide',
    ]);
    $tourPrice = TourPrice::create(['tour_id' => $tour->id, 'category' => 'wni', 'amount' => '765432.00']);
    $transport = Transport::factory()->create(['price_usd' => null]);

    transportAdmin();
    $this->put(route('admin.transports.update', $transport), transportPayload([
        'name' => $transport->name, 'slug' => $transport->slug,
        'price_per_day' => (string) $transport->price_per_day, 'price_usd' => '99.00', 'image' => null,
    ]))->assertRedirect();
    $this->seed(TransportSeeder::class);

    expect(TourPrice::query()->count())->toBe(1)
        ->and((float) $tourPrice->fresh()->amount)->toBe(765432.0);
});
