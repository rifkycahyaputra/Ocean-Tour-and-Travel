<?php

use App\Services\GeoIpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase as LaravelTestCase;

uses(RefreshDatabase::class);

function seedLocalizedSession(LaravelTestCase $testCase, array $session = []): void
{
    $testCase->withSession(array_merge([
        'detected_country' => 'ID',
        'locale' => 'id',
        'customer_category' => 'wni',
    ], $session));
}

it('switches language and price category together while preserving the current page', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');
    seedLocalizedSession($this);
    $indonesianAboutUrl = route('about', ['locale' => 'id']);

    $this->withHeader('referer', $indonesianAboutUrl)
        ->get(route('lang.switch', 'en'))
        ->assertRedirect('/en/about')
        ->assertSessionHas('locale_preference', 'en')
        ->assertSessionHas('locale', 'en')
        ->assertSessionHas('customer_category', 'wna');

    $this->get('/en/about')->assertOk();
    expect(app()->getLocale())->toBe('en');
});

it('switches back to Indonesian and derives WNI pricing from the target URL', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');
    seedLocalizedSession($this, [
        'locale_preference' => 'en',
        'locale' => 'en',
        'customer_category' => 'wna',
    ]);

    $this->withHeader('referer', route('about', ['locale' => 'en']))
        ->get(route('lang.switch', 'id'))
        ->assertRedirect('/id/about')
        ->assertSessionHas('locale_preference', 'id')
        ->assertSessionHas('locale', 'id')
        ->assertSessionHas('customer_category', 'wni');
});

it('preserves filters and sorting when switching the tour listing locale', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');
    seedLocalizedSession($this);
    $listing = route('tours.index', ['locale' => 'id', 'filter' => 'bali', 'sort' => 'price_asc']);

    $this->withHeader('referer', $listing)
        ->get(route('lang.switch', 'en'))
        ->assertRedirect('/en/tours?filter=bali&sort=price_asc');
});

it('falls back to the target locale homepage when the referer is external or unlocalized', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');
    seedLocalizedSession($this);

    $this->withHeader('referer', 'https://evil.example/redirect')
        ->get(route('lang.switch', 'en'))
        ->assertRedirect('/en');

    $this->withHeader('referer', 'http://localhost/login')
        ->get(route('lang.switch', 'id'))
        ->assertRedirect('/id');
});

it('rejects unsupported locale values and has no category switch endpoint', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');
    seedLocalizedSession($this);

    $this->get(route('lang.switch', 'fr'))->assertNotFound();
    $this->post('/preferences/category', ['customer_category' => 'wna'])->assertNotFound();
    expect(Route::has('preferences.category'))->toBeFalse();
});

it('keeps every public content route inside an explicit locale prefix', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');
    seedLocalizedSession($this);

    foreach (['/id', '/en', '/id/about', '/en/transportation', '/id/testimonials', '/en/tours'] as $path) {
        $this->get($path)->assertOk();
    }

    expect(route('home', ['locale' => 'id'], absolute: false))->toBe('/id')
        ->and(route('home', ['locale' => 'en'], absolute: false))->toBe('/en');
});

it('keeps the language switcher but removes all category controls on desktop and mobile', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');
    seedLocalizedSession($this, ['locale' => 'en', 'customer_category' => 'wna']);

    $response = $this->get('/en')->assertOk();
    $response->assertSee(route('lang.switch', 'id'), false)
        ->assertSee(route('lang.switch', 'en'), false)
        ->assertSee('EN', false)
        ->assertDontSee('Price category')
        ->assertDontSee('Kategori harga')
        ->assertDontSee('name="customer_category"', false)
        ->assertDontSee('value="wni"', false)
        ->assertDontSee('value="wna"', false);
});

it('keeps the language switch route on the web middleware group', function (): void {
    $localeRoute = Route::getRoutes()->getByName('lang.switch');

    expect($localeRoute->methods())->toContain('GET')
        ->and($localeRoute->gatherMiddleware())->toContain('web');
});
