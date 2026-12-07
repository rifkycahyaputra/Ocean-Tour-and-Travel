<?php

use App\Models\Tour;
use App\Models\TourPrice;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createTourForPricingTest(string $slug, string $price, ?string $originalPrice = null): Tour
{
    return Tour::create([
        'name' => 'Pricing test tour',
        'slug' => $slug,
        'destination' => 'bali',
        'short_description' => 'Tour used by pricing foundation tests.',
        'image_url' => 'https://example.test/tour.jpg',
        'duration' => '1 Day',
        'price' => $price,
        'original_price' => $originalPrice,
        'includes' => 'Guide',
    ]);
}

function decimalAmountInCents(string|int|float $amount): int
{
    return (int) round((float) $amount * 100, 0, PHP_ROUND_HALF_UP);
}

it('backfills legacy prices once without overwriting category prices', function (): void {
    $legacyTour = createTourForPricingTest('legacy-price-tour', '850000.00', '1000000.00');
    $existingPriceTour = createTourForPricingTest('existing-price-tour', '650000.00');

    TourPrice::create([
        'tour_id' => $existingPriceTour->id,
        'category' => TourPrice::CATEGORY_WNI,
        'amount' => '600000.00',
        'original_amount' => null,
    ]);

    $migration = require base_path('database/migrations/2026_11_17_000001_backfill_wni_tour_prices.php');
    $migration->up();
    $migration->up();

    expect(decimalAmountInCents(DB::table('tour_prices')->where('tour_id', $legacyTour->id)->where('category', 'wni')->value('amount')))
        ->toBe(85_000_000)
        ->and(decimalAmountInCents(DB::table('tour_prices')->where('tour_id', $legacyTour->id)->where('category', 'wni')->value('original_amount')))
        ->toBe(100_000_000)
        ->and(decimalAmountInCents(DB::table('tour_prices')->where('tour_id', $existingPriceTour->id)->where('category', 'wni')->value('amount')))
        ->toBe(60_000_000)
        ->and(DB::table('tour_prices')->where('tour_id', $legacyTour->id)->count())
        ->toBe(1);

    $legacyTour->prices()->create([
        'category' => TourPrice::CATEGORY_WNA,
        'amount' => '1200000.00',
    ]);

    $tourWithPrices = Tour::with(['wniPrice', 'wnaPrice'])->findOrFail($legacyTour->id);

    expect(decimalAmountInCents($tourWithPrices->wniPrice->amount))->toBe(85_000_000)
        ->and(decimalAmountInCents($tourWithPrices->wnaPrice->amount))->toBe(120_000_000)
        ->and($tourWithPrices->wnaPrice->tour->is($legacyTour))->toBeTrue();
});

it('enforces one price per tour and category', function (): void {
    $tour = createTourForPricingTest('unique-price-tour', '850000.00');

    $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNI,
        'amount' => '850000.00',
    ]);

    expect(fn () => $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNI,
        'amount' => '900000.00',
    ]))->toThrow(QueryException::class);

    $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNA,
        'amount' => '1200000.00',
    ]);

    expect($tour->prices()->count())->toBe(2);
});

it('refuses to roll back the price table while it contains data', function (): void {
    $tour = createTourForPricingTest('rollback-guard-tour', '850000.00');
    $tour->prices()->create([
        'category' => TourPrice::CATEGORY_WNI,
        'amount' => '850000.00',
    ]);

    $migration = require base_path('database/migrations/2026_11_17_000000_create_tour_prices_table.php');

    expect(fn () => $migration->down())->toThrow(RuntimeException::class);
    expect(DB::table('tour_prices')->where('tour_id', $tour->id)->exists())->toBeTrue();
});
