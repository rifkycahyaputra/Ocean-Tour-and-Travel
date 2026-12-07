<?php

use App\Models\Tour;
use App\Models\TourPrice;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeWhatsAppBookingTour(bool $withWni = true, bool $withWna = true): Tour
{
    $tour = Tour::create([
        'name' => 'Bali Volcano Tour',
        'name_en' => 'Bali Volcano Tour',
        'slug' => 'bali-volcano-tour',
        'destination' => 'bali',
        'short_description' => 'A tour booking test package.',
        'image_url' => 'https://example.test/bali.jpg',
        'duration' => '1 Day',
        'price' => 777777,
        'max_pax' => 10,
        'includes' => 'Guide',
    ]);

    if ($withWni) {
        $tour->prices()->create([
            'category' => TourPrice::CATEGORY_WNI,
            'amount' => '1250000.00',
        ]);
    }

    if ($withWna) {
        $tour->prices()->create([
            'category' => TourPrice::CATEGORY_WNA,
            'amount_usd' => '225.00',
        ]);
    }

    return $tour;
}

function whatsappBookingMessage(string $location): string
{
    parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

    return $query['text'] ?? '';
}

function localizedTourRoute(string $routeName, string $locale, Tour $tour): string
{
    $parameters = ['locale' => $locale];
    if ($routeName === 'tours.show') {
        $parameters['slug'] = $tour->slug;
    } else {
        $parameters['tourId'] = $tour->id;
    }

    return route($routeName, $parameters);
}

it('renders the booking form with a CSRF token and localized booking route', function (): void {
    $tour = makeWhatsAppBookingTour();

    $this->withSession(['customer_category' => 'wni'])
        ->get(localizedTourRoute('tours.show', 'en', $tour))
        ->assertOk()
        ->assertSee('method="POST"', false)
        ->assertSee(localizedTourRoute('tours.booking.whatsapp', 'en', $tour), false)
        ->assertSee('name="_token"', false)
        ->assertSee('name="participants"', false)
        ->assertSee('$225.00')
        ->assertDontSee('Rp1.250.000');
});

it('builds an English WNA booking from the URL and ignores browser category and price', function (): void {
    $tour = makeWhatsAppBookingTour();
    $tour->prices()->where('category', TourPrice::CATEGORY_WNA)->update(['original_amount_usd' => '250.00']);
    config()->set('services.whatsapp.phone', '6285111031831');

    $response = $this->withSession(['locale' => 'id', 'customer_category' => 'wni'])
        ->post(localizedTourRoute('tours.booking.whatsapp', 'en', $tour), [
            'participants' => 2,
            'locale' => 'id',
            'category' => 'wni',
            'amount' => 1,
            'total' => 2,
        ]);

    $response->assertRedirectContains('https://wa.me/6285111031831?text=');
    $message = whatsappBookingMessage($response->headers->get('Location'));
    expect($message)
        ->toContain('Hello Ocean Tour')
        ->toContain('Tour package: Bali Volcano Tour')
        ->toContain('Customer category: Foreign visitor (WNA)')
        ->toContain('Participants: 2')
        ->toContain('Price per person: $225.00')
        ->toContain('Total price: $450.00')
        ->toContain('/en/tours/bali-volcano-tour')
        ->not->toContain('Rp777.777')
        ->not->toContain('Rp2.500.000');

    $this->assertDatabaseCount('tours', 1);
    $this->assertDatabaseCount('tour_prices', 2);
});

it('builds an Indonesian WNI booking independently of legacy session category', function (): void {
    $tour = makeWhatsAppBookingTour();

    $response = $this->withSession(['locale' => 'en', 'customer_category' => 'wna'])
        ->post(localizedTourRoute('tours.booking.whatsapp', 'id', $tour), [
            'participants' => 3,
            'locale' => 'en',
            'category' => 'wna',
        ]);

    $response->assertRedirectContains('https://wa.me/6281234567890?text=');
    $message = whatsappBookingMessage($response->headers->get('Location'));
    expect($message)
        ->toContain('Halo Ocean Tour')
        ->toContain('Kategori pelanggan: WNI (Warga Negara Indonesia)')
        ->toContain('Jumlah peserta: 3')
        ->toContain('Harga per peserta: Rp1.250.000')
        ->toContain('Total harga: Rp3.750.000')
        ->not->toContain('Rp6.750.000');
});

it('rejects booking when the locale category has no price and disables the preview', function (): void {
    $tour = makeWhatsAppBookingTour(withWna: false);
    $showUrl = localizedTourRoute('tours.show', 'en', $tour);

    $this->withSession(['customer_category' => 'wni'])
        ->get($showUrl)
        ->assertOk()
        ->assertSee('Price on Request')
        ->assertSee('id="whatsapp-booking-submit" disabled', false)
        ->assertSee('id="pax-input" name="participants" value="2" min="1" max="10" disabled', false);

    $this->from($showUrl)
        ->withSession(['customer_category' => 'wni'])
        ->post(localizedTourRoute('tours.booking.whatsapp', 'en', $tour), ['participants' => 2])
        ->assertRedirect($showUrl)
        ->assertSessionHasErrors('booking');
});

it('validates participant count within one and the tour maximum', function (): void {
    $tour = makeWhatsAppBookingTour();
    $bookingUrl = localizedTourRoute('tours.booking.whatsapp', 'id', $tour);
    $showUrl = localizedTourRoute('tours.show', 'id', $tour);

    foreach ([0, -1, 'not-a-number', 11] as $participants) {
        $this->from($showUrl)
            ->post($bookingUrl, ['participants' => $participants])
            ->assertRedirect($showUrl)
            ->assertSessionHasErrors('participants');
    }
});

it('rejects inactive tours and invalid configured WhatsApp numbers', function (): void {
    $tour = makeWhatsAppBookingTour();
    $bookingUrl = localizedTourRoute('tours.booking.whatsapp', 'id', $tour);

    $tour->update(['is_active' => false]);
    $this->post($bookingUrl, ['participants' => 1])->assertNotFound();

    $tour->update(['is_active' => true]);
    config()->set('services.whatsapp.phone', 'https://example.test');
    $this->post($bookingUrl, ['participants' => 1])->assertStatus(503);
});
