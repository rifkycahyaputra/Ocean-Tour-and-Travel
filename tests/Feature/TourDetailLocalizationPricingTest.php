<?php

use App\Models\Tour;
use App\Models\TourPrice;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeLocalizedDetailTour(bool $withWni = true, bool $withWna = true): Tour
{
    $tour = Tour::query()->create([
        'name' => 'Bali Ubud Spiritual Yoga',
        'slug' => 'bali-ubud-spiritual-yoga',
        'destination' => 'bali',
        'short_description' => 'A test tour package.',
        'description' => 'A test tour description.',
        'image_url' => 'https://example.test/bali.jpg',
        'duration' => '3 Days',
        'price' => 777777,
        'original_price' => 888888,
        'max_pax' => 10,
        'includes' => 'Yoga session, temple visit',
        'excludes' => 'Flights',
        'language' => 'English',
    ]);

    if ($withWni) {
        $tour->prices()->create([
            'category' => TourPrice::CATEGORY_WNI,
            'amount' => '1250000.00',
            'original_amount' => '1500000.00',
        ]);
    }

    if ($withWna) {
        $tour->prices()->create([
            'category' => TourPrice::CATEGORY_WNA,
            'amount_usd' => '225.00',
            'original_amount_usd' => '250.00',
        ]);
    }

    return $tour;
}

it('renders Indonesian detail labels and WNI price on the id route', function (): void {
    $tour = makeLocalizedDetailTour();

    $this->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Tentang Paket Wisata Ini')
        ->assertSee('Sudah Termasuk')
        ->assertSee('Reservasi Sekarang')
        ->assertSee('Nama Lengkap')
        ->assertSee('Nomor WhatsApp')
        ->assertSee('Tanggal Tour')
        ->assertSee('Jumlah Peserta')
        ->assertSee('Rp1.250.000')
        ->assertSee('Rp2.500.000')
        ->assertDontSee('IDR 2,250,000')
        ->assertDontSee('Rp777.777');
});

it('renders English detail labels and WNA price on the en route independent of session locale', function (): void {
    $tour = makeLocalizedDetailTour();

    $this->withSession(['locale' => 'id', 'customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'en', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('About This Tour')
        ->assertSee("What's Included")
        ->assertSee('Book Now')
        ->assertSee('Full Name')
        ->assertSee('WhatsApp Number')
        ->assertSee('Tour Date')
        ->assertSee('Number of Participants')
        ->assertSee('$225.00')
        ->assertSee('$450.00')
        ->assertDontSee('Rp2.250.000')
        ->assertDontSee('Tentang Paket Wisata Ini')
        ->assertDontSee('Sudah Termasuk')
        ->assertDontSee('Reservasi Sekarang')
        ->assertDontSee('Rp777.777');
});

it('does not fall back to WNI or legacy prices when WNA price is unavailable', function (): void {
    $tour = makeLocalizedDetailTour(withWna: false);

    $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'en', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Price on Request')
        ->assertSee('id="pax-input" name="participants" value="2" min="1" max="10" disabled', false)
        ->assertDontSee('IDR 1,250,000')
        ->assertDontSee('Rp1.250.000')
        ->assertDontSee('Rp777.777');
});

it('builds the English WhatsApp quote from the backend WNA price and participant count', function (): void {
    $tour = makeLocalizedDetailTour();

    config()->set('services.whatsapp.phone', '6285111031831');

    $response = $this->withSession(['locale' => 'id', 'customer_category' => 'wni'])
        ->post(route('tours.booking.whatsapp', ['locale' => 'en', 'tourId' => $tour->id]), [
            'participants' => 2,
            'amount' => 1,
            'total' => 2,
        ]);

    $response->assertRedirectContains('https://wa.me/6285111031831?text=');
    parse_str((string) parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);
    $message = rawurldecode($query['text'] ?? '');

    expect($message)
        ->toContain('Price per person: $225.00')
        ->toContain('Total price: $450.00')
        ->not->toContain('Rp')
        ->not->toContain('IDR 1,250,000')
        ->not->toContain('Rp777.777');
});
