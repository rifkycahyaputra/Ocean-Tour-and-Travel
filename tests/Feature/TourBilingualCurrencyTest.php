<?php

use App\Models\Tour;
use App\Models\TourPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

function createBilingualTourFixture(array $overrides = []): Tour
{
    return Tour::query()->create(array_replace([
        'name' => 'Paket Wisata Bali',
        'slug' => 'bilingual-bali-tour',
        'destination' => 'bali',
        'short_description' => 'Deskripsi singkat Indonesia.',
        'description' => 'Deskripsi lengkap Indonesia.',
        'image_url' => 'https://example.test/bali.jpg',
        'duration' => '3 Hari',
        'price' => 900000,
        'original_price' => 1000000,
        'max_pax' => 8,
        'badge' => 'Pilihan Populer',
        'includes' => 'Pemandu, Hotel',
        'excludes' => 'Tiket pesawat',
        'rating' => 4.8,
        'is_active' => true,
    ], $overrides));
}

function addBilingualTourPrices(Tour $tour, string $wni = '1500000.00', ?string $usd = '125.50'): void
{
    $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNI,
        'amount' => $wni,
        'original_amount' => '1800000.00',
    ]);

    $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNA,
        'amount' => '9999999.00',
        'original_amount' => '10999999.00',
        'amount_usd' => $usd,
        'original_amount_usd' => $usd === null ? null : '150.00',
    ]);
}

it('adds nullable USD and bilingual fields without changing existing IDR or data', function (): void {
    $tour = createBilingualTourFixture();
    $price = $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNI,
        'amount' => '1350000.00',
        'original_amount' => '1500000.00',
    ]);
    $itinerary = $tour->itineraries()->create(['day_number' => 1, 'title' => 'Hari pertama']);

    expect(Schema::hasColumns('tour_prices', ['amount_usd', 'original_amount_usd']))->toBeTrue()
        ->and(Schema::hasColumns('tours', ['name_en', 'short_description_en', 'description_en', 'includes_en', 'excludes', 'excludes_en']))->toBeTrue()
        ->and(Schema::hasColumns('tour_itineraries', ['title_en', 'description_en']))->toBeTrue()
        ->and(Schema::hasColumn('tour_galleries', 'caption_en'))->toBeTrue()
        ->and($price->fresh()->amount)->toBe('1350000.00')
        ->and($price->fresh()->amount_usd)->toBeNull()
        ->and($itinerary->fresh()->title)->toBe('Hari pertama');
});

it('shows Indonesian content and WNI IDR on the id listing and detail', function (): void {
    $tour = createBilingualTourFixture([
        'name_en' => 'Bali Cultural Escape',
        'short_description_en' => 'An English short description.',
        'description_en' => 'An English description.',
        'includes_en' => 'Guide, Hotel',
        'excludes_en' => 'Flights',
    ]);
    addBilingualTourPrices($tour);

    $this->get(route('tours.index', ['locale' => 'id']))
        ->assertOk()
        ->assertSee('Paket Wisata Bali')
        ->assertSee('Deskripsi singkat Indonesia.')
        ->assertSee('Rp1.500.000')
        ->assertDontSee('$125.50');

    $this->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Paket Wisata Bali')
        ->assertSee('Deskripsi lengkap Indonesia.')
        ->assertSee('Pemandu')
        ->assertSee('Rp1.500.000')
        ->assertSee('Rp3.000.000')
        ->assertDontSee('$125.50')
        ->assertDontSee('Bali Cultural Escape');
});

it('shows English tour, itinerary and gallery content with WNA USD on the en route', function (): void {
    $tour = createBilingualTourFixture([
        'name_en' => 'Bali Cultural Escape',
        'short_description_en' => 'A guided cultural escape in Bali.',
        'description_en' => 'Explore temples and local culture with a guide.',
        'duration_en' => '3 Days',
        'badge_en' => 'Popular Choice',
        'includes_en' => 'Guide, Hotel',
        'excludes_en' => 'Flights',
    ]);
    addBilingualTourPrices($tour);
    $tour->itineraries()->create([
        'day_number' => 1,
        'title' => 'Kunjungan pura',
        'description' => 'Mengunjungi pura setempat.',
        'title_en' => 'Temple visit',
        'description_en' => 'Visit a local temple with your guide.',
    ]);
    $tour->galleries()->create([
        'image_url' => 'https://example.test/gallery.jpg',
        'caption' => 'Pemandangan pura',
        'caption_en' => 'Temple view',
    ]);

    $this->get(route('tours.index', ['locale' => 'en']))
        ->assertOk()
        ->assertSee('Bali Cultural Escape')
        ->assertSee('A guided cultural escape in Bali.')
        ->assertSee('$125.50');

    $this->withSession(['locale' => 'id', 'customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'en', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Bali Cultural Escape')
        ->assertSee('Explore temples and local culture with a guide.')
        ->assertSee('Popular Choice')
        ->assertSee('Guide')
        ->assertSee('Temple visit')
        ->assertSee('Visit a local temple with your guide.')
        ->assertSee('Temple view')
        ->assertSee('$125.50')
        ->assertSee('$150.00')
        ->assertSee('$251.00')
        ->assertDontSee('Rp')
        ->assertDontSee('Paket Wisata Bali')
        ->assertDontSee('Kunjungan pura')
        ->assertDontSee('Pemandangan pura');
});

it('uses English placeholders and Price on Request without IDR fallback when English content and USD are missing', function (): void {
    $tour = createBilingualTourFixture();
    addBilingualTourPrices($tour, usd: null);

    $this->get(route('tours.show', ['locale' => 'en', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('English content coming soon')
        ->assertSee('Price on Request')
        ->assertSee('id="pax-input" name="participants" value="2" min="1" max="8" disabled', false)
        ->assertDontSee('$0.00')
        ->assertDontSee('$125.50')
        ->assertDontSee('Rp9.999.999')
        ->assertDontSee('Paket Wisata Bali');
});

it('sorts English listings by WNA USD and leaves tours without USD at the end', function (): void {
    $expensive = createBilingualTourFixture(['slug' => 'expensive-usd', 'name_en' => 'Expensive USD Tour']);
    addBilingualTourPrices($expensive, usd: '200.00');
    $cheap = createBilingualTourFixture(['slug' => 'cheap-usd', 'name_en' => 'Cheap USD Tour']);
    addBilingualTourPrices($cheap, usd: '50.00');
    $noUsd = createBilingualTourFixture(['slug' => 'no-usd', 'name_en' => 'No USD Tour']);
    addBilingualTourPrices($noUsd, usd: null);

    $this->get(route('tours.index', ['locale' => 'en', 'sort' => 'price_asc']))
        ->assertOk()
        ->assertSeeInOrder(['Cheap USD Tour', 'Expensive USD Tour', 'No USD Tour'])
        ->assertSee('$50.00')
        ->assertDontSee('$0.00');
});

it('lets admins update USD without changing IDR or removing the other category', function (): void {
    $tour = createBilingualTourFixture();
    $wni = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1450000.00']);
    $wna = $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNA,
        'amount' => '2300000.00',
        'amount_usd' => '100.00',
    ]);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->put(route('admin.tours.pricing.update', $tour), [
            'prices' => ['wna' => ['amount_usd' => '135.75', 'original_amount_usd' => '150.00']],
        ])
        ->assertRedirect(route('admin.tours.pricing.edit', $tour));

    $this->assertDatabaseHas('tour_prices', ['id' => $wni->id, 'amount' => '1450000.00']);
    $this->assertDatabaseHas('tour_prices', ['id' => $wna->id, 'amount' => '2300000.00', 'amount_usd' => '135.75', 'original_amount_usd' => '150.00']);

    $this->actingAs($admin)
        ->put(route('admin.tours.pricing.update', $tour), [
            'prices' => ['wna' => ['amount_usd' => '', 'original_amount_usd' => '']],
        ])
        ->assertRedirect(route('admin.tours.pricing.edit', $tour));

    $this->assertDatabaseHas('tour_prices', ['id' => $wna->id, 'amount' => '2300000.00', 'amount_usd' => null, 'original_amount_usd' => null]);
});

it('allows bilingual tour and itinerary editing without changing the other language', function (): void {
    $tour = createBilingualTourFixture([
        'name_en' => 'Existing English name',
        'description_en' => 'Existing English description',
    ]);
    $itinerary = $tour->itineraries()->create([
        'day_number' => 1,
        'title' => 'Judul lama',
        'title_en' => 'Existing English title',
    ]);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)->put(route('admin.tours.update', $tour), [
        'name' => 'Nama diperbarui',
        'slug' => $tour->slug,
        'destination' => 'bali',
        'short_description' => 'Deskripsi singkat baru.',
        'description' => 'Deskripsi Indonesia baru.',
        'image_url' => $tour->image_url,
        'duration' => '4 Hari',
        'max_pax' => 8,
        'includes' => 'Pemandu, Hotel',
        'rating' => '4.8',
        'is_active' => '1',
    ])->assertRedirect(route('admin.tours.index'));

    $this->actingAs($admin)->put(route('admin.tours.itinerary.update', [$tour, $itinerary]), [
        'day_number' => 1,
        'title' => 'Judul Indonesia baru',
        'description' => 'Deskripsi Indonesia.',
    ])->assertRedirect(route('admin.tours.itinerary.index', $tour));

    expect($tour->fresh()->name)->toBe('Nama diperbarui')
        ->and($tour->fresh()->name_en)->toBe('Existing English name')
        ->and($tour->fresh()->description_en)->toBe('Existing English description')
        ->and($itinerary->fresh()->title_en)->toBe('Existing English title');
});

it('protects stored USD and English fields from destructive migration rollback', function (): void {
    $tour = createBilingualTourFixture(['name_en' => 'English title']);
    addBilingualTourPrices($tour, usd: '125.00');
    $migration = require database_path('migrations/2026_11_22_000000_add_usd_and_bilingual_fields_to_tours_and_prices.php');

    expect(fn () => $migration->down())->toThrow(RuntimeException::class, 'USD tour prices exist');
    $this->assertDatabaseHas('tour_prices', ['tour_id' => $tour->id, 'category' => 'wna', 'amount_usd' => '125.00']);
    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'name_en' => 'English title']);
});

it('keeps tour transportation and booking configuration outside this module', function (): void {
    expect(Schema::hasTable('transports'))->toBeTrue()
        ->and(config('services.whatsapp.phone'))->toBeString();
});
