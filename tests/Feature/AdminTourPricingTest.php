<?php

use App\Models\Tour;
use App\Models\TourPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makePricingManagedTour(array $overrides = []): Tour
{
    return Tour::create(array_merge([
        'name' => 'Pricing Test Tour',
        'slug' => 'pricing-test-tour',
        'destination' => 'bali',
        'short_description' => 'A tour used to test price management.',
        'description' => 'Pricing test details.',
        'image_url' => 'https://example.test/tour.jpg',
        'duration' => '1 Day',
        'price' => 765432,
        'original_price' => 876543,
        'max_pax' => 8,
        'includes' => 'Guide',
        'rating' => 4.8,
        'is_active' => true,
    ], $overrides));
}

function pricingAdminData(array $overrides = []): array
{
    return array_replace_recursive([
        'prices' => [
            'wni' => ['amount' => '1350000.00', 'original_amount' => '1500000.00'],
            'wna' => ['amount_usd' => '125.50', 'original_amount_usd' => '150.00'],
        ],
    ], $overrides);
}

function signInForTourPricing(): User
{
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    test()->actingAs($admin);

    return $admin;
}

it('allows admins to see the WNI and WNA price form and their availability status', function (): void {
    $tour = makePricingManagedTour();
    $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1350000.00']);
    signInForTourPricing();

    $this->get(route('admin.tours.pricing.edit', $tour))
        ->assertOk()
        ->assertSee('WNI — Warga Negara Indonesia')
        ->assertSee('Harga tersedia')
        ->assertSee('Price on Request')
        ->assertSee('value="1350000.00"', false);
});

it('redirects guests to login and denies ordinary users from pricing management', function (): void {
    $tour = makePricingManagedTour();

    $this->get(route('admin.tours.pricing.edit', $tour))->assertRedirect(route('login'));

    $user = User::factory()->create(['role' => User::ROLE_USER]);
    $this->actingAs($user)->get(route('admin.tours.pricing.edit', $tour))->assertForbidden();
});

it('stores WNI and WNA prices independently without changing legacy tour columns', function (): void {
    $tour = makePricingManagedTour();
    signInForTourPricing();

    $this->put(route('admin.tours.pricing.update', $tour), pricingAdminData())
        ->assertRedirect(route('admin.tours.pricing.edit', $tour))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('tour_prices', ['tour_id' => $tour->id, 'category' => 'wni', 'amount' => '1350000.00', 'original_amount' => '1500000.00']);
    $this->assertDatabaseHas('tour_prices', ['tour_id' => $tour->id, 'category' => 'wna', 'amount_usd' => '125.50', 'original_amount_usd' => '150.00']);
    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'price' => '765432.00', 'original_price' => '876543.00']);
});

it('updates an existing category record without creating duplicates', function (): void {
    $tour = makePricingManagedTour();
    $price = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1000000.00']);
    signInForTourPricing();

    $this->put(route('admin.tours.pricing.update', $tour), pricingAdminData([
        'prices' => ['wni' => ['amount' => '1450000.50', 'original_amount' => '1600000.00']],
    ]))->assertRedirect(route('admin.tours.pricing.edit', $tour));

    $this->assertDatabaseCount('tour_prices', 2);
    $this->assertDatabaseHas('tour_prices', ['id' => $price->id, 'amount' => '1450000.50', 'original_amount' => '1600000.00']);
});

it('does not overwrite one category when the other category is changed', function (): void {
    $tour = makePricingManagedTour();
    $wni = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1000000.00']);
    $wna = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNA, 'amount' => '2000000.00']);
    signInForTourPricing();

    $this->put(route('admin.tours.pricing.update', $tour), [
        'prices' => [
            'wni' => ['amount' => '1000000.00', 'original_amount' => ''],
            'wna' => ['amount_usd' => '145.00', 'original_amount_usd' => ''],
        ],
    ])->assertRedirect(route('admin.tours.pricing.edit', $tour));

    $this->assertDatabaseHas('tour_prices', ['id' => $wni->id, 'amount' => '1000000.00']);
    $this->assertDatabaseHas('tour_prices', ['id' => $wna->id, 'amount_usd' => '145.00', 'original_amount_usd' => null]);
});

it('rejects original prices that are not greater than their sale price', function (): void {
    $tour = makePricingManagedTour();
    signInForTourPricing();

    foreach (['1350000.00', '1200000.00'] as $original) {
        $this->from(route('admin.tours.pricing.edit', $tour))
            ->put(route('admin.tours.pricing.update', $tour), pricingAdminData([
                'prices' => ['wni' => ['amount' => '1350000.00', 'original_amount' => $original]],
            ]))
            ->assertRedirect(route('admin.tours.pricing.edit', $tour))
            ->assertSessionHasErrors('prices.wni.original_amount');
    }

    $this->assertDatabaseCount('tour_prices', 0);
});

it('rejects negative zero and malformed price amounts', function (): void {
    $tour = makePricingManagedTour();
    signInForTourPricing();

    foreach (['-1.00', '0', 'not-a-price', '1.234'] as $amount) {
        $this->from(route('admin.tours.pricing.edit', $tour))
            ->put(route('admin.tours.pricing.update', $tour), pricingAdminData([
                'prices' => ['wni' => ['amount' => $amount, 'original_amount' => '']],
            ]))
            ->assertRedirect(route('admin.tours.pricing.edit', $tour))
            ->assertSessionHasErrors('prices.wni.amount');
    }

    $this->assertDatabaseCount('tour_prices', 0);
});

it('rejects unsupported price categories and extra price fields', function (): void {
    $tour = makePricingManagedTour();
    signInForTourPricing();

    $data = pricingAdminData();
    $data['prices']['usd'] = ['amount' => '12.00'];
    $data['prices']['wni']['category'] = 'wna';

    $this->from(route('admin.tours.pricing.edit', $tour))
        ->put(route('admin.tours.pricing.update', $tour), $data)
        ->assertRedirect(route('admin.tours.pricing.edit', $tour))
        ->assertSessionHasErrors(['prices', 'prices.wni']);

    $this->assertDatabaseCount('tour_prices', 0);
});

it('requires both fields when a pricing category is submitted and preserves omitted categories', function (): void {
    $tour = makePricingManagedTour();
    $price = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1000000.00']);
    signInForTourPricing();

    $this->from(route('admin.tours.pricing.edit', $tour))
        ->put(route('admin.tours.pricing.update', $tour), [
            'prices' => ['wni' => ['amount' => '1200000.00']],
        ])
        ->assertRedirect(route('admin.tours.pricing.edit', $tour))
        ->assertSessionHasErrors('prices.wni.original_amount');

    $this->assertDatabaseHas('tour_prices', ['id' => $price->id, 'amount' => '1000000.00']);
});

it('treats empty amounts as unavailable and removes only the matching category price', function (): void {
    $tour = makePricingManagedTour();
    $wni = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1000000.00']);
    $wna = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNA, 'amount' => '2000000.00']);
    signInForTourPricing();

    $this->put(route('admin.tours.pricing.update', $tour), [
        'prices' => [
            'wni' => ['amount' => '', 'original_amount' => ''],
            'wna' => ['amount_usd' => '100.00', 'original_amount_usd' => ''],
        ],
    ])->assertRedirect(route('admin.tours.pricing.edit', $tour));

    $this->assertDatabaseMissing('tour_prices', ['id' => $wni->id]);
    $this->assertDatabaseHas('tour_prices', ['id' => $wna->id, 'amount_usd' => '100.00']);
    $this->get(route('admin.tours.pricing.edit', $tour))->assertSee('Harga belum tersedia');
});

it('requires a sale amount when an original price is submitted', function (): void {
    $tour = makePricingManagedTour();
    signInForTourPricing();

    $this->from(route('admin.tours.pricing.edit', $tour))
        ->put(route('admin.tours.pricing.update', $tour), pricingAdminData([
            'prices' => ['wni' => ['amount' => '', 'original_amount' => '1500000.00']],
        ]))
        ->assertRedirect(route('admin.tours.pricing.edit', $tour))
        ->assertSessionHasErrors('prices.wni.original_amount');

    $this->assertDatabaseCount('tour_prices', 0);
});

it('does not activate an inactive tour when prices are saved', function (): void {
    $tour = makePricingManagedTour(['is_active' => false]);
    signInForTourPricing();

    $this->put(route('admin.tours.pricing.update', $tour), pricingAdminData())
        ->assertRedirect(route('admin.tours.pricing.edit', $tour));

    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'is_active' => 0]);
    $this->withSession(['customer_category' => 'wni'])
        ->post(route('tours.booking.whatsapp', ['locale' => 'id', 'tourId' => $tour->id]), ['participants' => 1])
        ->assertNotFound();
});

it('uses newly saved prices on the public listing and detail for the active category only', function (): void {
    $tour = makePricingManagedTour();
    signInForTourPricing();
    $this->put(route('admin.tours.pricing.update', $tour), pricingAdminData());

    $this->withSession(['locale' => 'en', 'customer_category' => 'wni'])
        ->get(route('tours.index', ['locale' => 'id']))
        ->assertOk()
        ->assertSee('Rp1.350.000')
        ->assertDontSee('Rp2.350.000');

    $this->withSession(['locale' => 'id', 'customer_category' => 'wna'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Rp1.350.000')
        ->assertDontSee('Rp2.350.000');
});

it('uses new prices in WhatsApp booking according to the localized URL', function (): void {
    $tour = makePricingManagedTour();
    signInForTourPricing();
    $this->put(route('admin.tours.pricing.update', $tour), pricingAdminData());
    config()->set('services.whatsapp.phone', '6285111031831');

    $response = $this->withSession(['locale' => 'en', 'customer_category' => 'wna'])
        ->post(route('tours.booking.whatsapp', ['locale' => 'id', 'tourId' => $tour->id]), ['participants' => 2]);

    $response->assertRedirectContains('https://wa.me/6285111031831?text=');
    $query = [];
    parse_str((string) parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);
    expect($query['text'] ?? '')
        ->toContain('Kategori pelanggan: WNI (Warga Negara Indonesia)')
        ->toContain('Harga per peserta: Rp1.350.000')
        ->toContain('Total harga: Rp2.700.000')
        ->not->toContain('Rp2.350.000')
        ->not->toContain('Rp765.432');
});

it('rejects booking when the active price was cleared and does not fall back to legacy amounts', function (): void {
    $tour = makePricingManagedTour();
    $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1000000.00']);
    $tour->prices()->create(['category' => TourPrice::CATEGORY_WNA, 'amount' => '2000000.00']);
    signInForTourPricing();

    $this->put(route('admin.tours.pricing.update', $tour), [
        'prices' => [
            'wni' => ['amount' => '', 'original_amount' => ''],
            'wna' => ['amount_usd' => '100.00', 'original_amount_usd' => ''],
        ],
    ]);

    $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Harga belum tersedia untuk kategori ini.')
        ->assertDontSee('Rp765.432')
        ->assertDontSee('Rp876.543');

    $this->from(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->withSession(['customer_category' => 'wni'])
        ->post(route('tours.booking.whatsapp', ['locale' => 'id', 'tourId' => $tour->id]), ['participants' => 1])
        ->assertSessionHasErrors('booking');
});

it('leaves tour relations and active state intact when pricing is saved', function (): void {
    $tour = makePricingManagedTour(['is_active' => false]);
    $itinerary = $tour->itineraries()->create(['day_number' => 1, 'title' => 'Arrival', 'description' => 'Meet the guide.']);
    $gallery = $tour->galleries()->create(['image_url' => 'https://example.test/gallery.jpg', 'caption' => 'View', 'sort_order' => 1]);
    signInForTourPricing();

    $this->put(route('admin.tours.pricing.update', $tour), pricingAdminData());

    $this->assertDatabaseHas('tour_itineraries', ['id' => $itinerary->id, 'title' => 'Arrival']);
    $this->assertDatabaseHas('tour_galleries', ['id' => $gallery->id, 'caption' => 'View']);
    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'price' => '765432.00', 'original_price' => '876543.00', 'is_active' => 0]);
});
