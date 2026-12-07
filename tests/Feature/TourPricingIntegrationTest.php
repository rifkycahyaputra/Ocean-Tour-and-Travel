<?php

use App\Models\Tour;
use App\Models\TourPrice;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createPricedTour(string $slug, ?string $wni, ?string $wna = null, string $destination = 'bali'): Tour
{
    $tour = Tour::create([
        'name' => $slug,
        'slug' => $slug,
        'destination' => $destination,
        'short_description' => 'Pricing integration test tour',
        'image_url' => 'https://example.test/tour.jpg',
        'duration' => '1 Day',
        'price' => 999999,
        'includes' => 'Guide',
    ]);

    foreach ([TourPrice::CATEGORY_WNI => $wni, TourPrice::CATEGORY_WNA => $wna] as $category => $amount) {
        if ($amount !== null) {
            $tour->prices()->create($category === TourPrice::CATEGORY_WNI
                ? ['category' => $category, 'amount' => $amount]
                : ['category' => $category, 'amount_usd' => $amount]);
        }
    }

    return $tour;
}

it('uses only WNI prices on the Indonesian URL regardless of legacy session state', function (): void {
    createPricedTour('dual-price-tour', '1500000', '2500000');

    $this->withSession([
        'detected_country' => 'SG',
        'locale' => 'en',
        'customer_category' => 'wna',
    ])->get('/id/tours')
        ->assertOk()
        ->assertSee('Rp1.500.000')
        ->assertDontSee('Rp2.500.000');

    $this->get('/id/tours/dual-price-tour')
        ->assertOk()
        ->assertSee('Rp1.500.000')
        ->assertDontSee('Rp2.500.000');
});

it('uses only WNA prices on the English URL regardless of legacy session state', function (): void {
    createPricedTour('dual-price-tour', '1500000', '2500000');

    $this->withSession([
        'detected_country' => 'ID',
        'locale' => 'id',
        'customer_category' => 'wni',
    ])->get('/en/tours')
        ->assertOk()
        ->assertSee('$2,500,000.00')
        ->assertDontSee('Rp1.500.000');

    $this->get('/en/tours/dual-price-tour')
        ->assertOk()
        ->assertSee('$2,500,000.00')
        ->assertDontSee('$1,500,000.00');
});

it('shows unavailable price without falling back to another category or legacy columns', function (): void {
    createPricedTour('wni-only-tour', '1750000');

    $this->withSession(['customer_category' => 'wni'])
        ->get('/en/tours/wni-only-tour')
        ->assertOk()
        ->assertSee('Price on Request')
        ->assertDontSee('Rp1.750.000')
        ->assertDontSee('Rp999.999')
        ->assertDontSee('Rp0');
});

it('uses the Indonesian original price and participant preview price', function (): void {
    $tour = createPricedTour('discounted-tour', '1500000', '2500000');
    $tour->prices()->where('category', TourPrice::CATEGORY_WNI)->update(['original_amount' => '1800000']);
    $tour->prices()->where('category', TourPrice::CATEGORY_WNA)->update(['original_amount_usd' => '3100000']);

    $this->get('/id/tours/discounted-tour')
        ->assertOk()
        ->assertSee('Rp1.800.000')
        ->assertSee('const basePrice = 1500000')
        ->assertDontSee('Rp3.100.000');
});

it('uses the English original price and participant preview price', function (): void {
    $tour = createPricedTour('discounted-tour', '1500000', '2500000');
    $tour->prices()->where('category', TourPrice::CATEGORY_WNI)->update(['original_amount' => '1800000']);
    $tour->prices()->where('category', TourPrice::CATEGORY_WNA)->update(['original_amount_usd' => '3100000']);

    $this->get('/en/tours/discounted-tour')
        ->assertOk()
        ->assertSee('$3,100,000.00')
        ->assertSee('const basePrice = 2500000')
        ->assertDontSee('$1,800,000.00');
});

it('sorts by the locale price and puts tours without that price last', function (): void {
    createPricedTour('active-expensive', '2000000', '3000000');
    createPricedTour('active-cheap', '1000000', '1000000');
    createPricedTour('no-wna-price', '500000');

    $this->withSession(['customer_category' => 'wni'])
        ->get('/en/tours?sort=price_asc')
        ->assertOk()
        ->assertSeeInOrder([
            'href="'.route('tours.show', ['locale' => 'en', 'slug' => 'active-cheap']).'"',
            'href="'.route('tours.show', ['locale' => 'en', 'slug' => 'active-expensive']).'"',
            'href="'.route('tours.show', ['locale' => 'en', 'slug' => 'no-wna-price']).'"',
        ]);

    $this->get('/en/tours?sort=price_desc')
        ->assertOk()
        ->assertSeeInOrder([
            'href="'.route('tours.show', ['locale' => 'en', 'slug' => 'active-expensive']).'"',
            'href="'.route('tours.show', ['locale' => 'en', 'slug' => 'active-cheap']).'"',
            'href="'.route('tours.show', ['locale' => 'en', 'slug' => 'no-wna-price']).'"',
        ]);
});

it('retains localized filters and pagination parameters', function (): void {
    for ($index = 1; $index <= 10; $index++) {
        $tour = createPricedTour('page-tour-'.$index, (string) (1000000 + $index), null, $index === 10 ? 'lombok' : 'bali');
    }

    $this->get('/id/tours?filter=bali&page=2&sort=price_asc')
        ->assertOk()
        ->assertSee('tour-card')
        ->assertDontSee('page-tour-10');

    $this->get('/id/tours?filter=lombok')
        ->assertOk()
        ->assertSee('page-tour-10')
        ->assertDontSee('page-tour-2');
});

it('uses the active category price in the featured listing section', function (): void {
    createPricedTour('bali-signature-temple-culture', '1200000', '2700000');

    $this->get('/id/tours')->assertOk()->assertSee('Rp1.200.000')->assertDontSee('Rp850.000');
    $this->get('/en/tours')->assertOk()->assertSee('$2,700,000.00')->assertDontSee('Rp850.000');
});
