<?php

use App\Services\GeoIpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;

uses(RefreshDatabase::class);

it('redirects the root to the Indonesian storefront for visitors detected in Indonesia', function (): void {
    $this->mock(GeoIpService::class)
        ->shouldReceive('countryCode')
        ->once()
        ->andReturn('ID');

    $this->get('/')
        ->assertRedirect('/id');

    $this->get('/id')
        ->assertOk()
        ->assertSessionHas('detected_country', 'ID')
        ->assertSessionHas('locale', 'id')
        ->assertSessionHas('customer_category', 'wni');
});

it('redirects the root to the English storefront for visitors outside Indonesia', function (): void {
    $this->mock(GeoIpService::class)
        ->shouldReceive('countryCode')
        ->once()
        ->andReturn('SG');

    $this->get('/')
        ->assertRedirect('/en');

    $this->get('/en')
        ->assertOk()
        ->assertSessionHas('detected_country', 'SG')
        ->assertSessionHas('locale', 'en')
        ->assertSessionHas('customer_category', 'wna');
});

it('uses the Indonesian storefront when GeoIP is unavailable', function (): void {
    $this->mock(GeoIpService::class)
        ->shouldReceive('countryCode')
        ->once()
        ->andReturnNull();

    $this->get('/')->assertRedirect('/id');
    $this->get('/id')
        ->assertOk()
        ->assertSessionHas('detected_country', fn ($value) => $value === null)
        ->assertSessionHas('locale', 'id')
        ->assertSessionHas('customer_category', 'wni');

    expect(app('session.store')->exists('detected_country'))->toBeTrue();
});

it('uses an explicit English URL over legacy locale and category session values', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');

    $this->withSession([
        'detected_country' => 'ID',
        'locale' => 'id',
        'customer_category' => 'wni',
    ])->get('/en')
        ->assertOk()
        ->assertSessionHas('locale', 'en')
        ->assertSessionHas('customer_category', 'wna');

    expect(app()->getLocale())->toBe('en');
});

it('uses an explicit Indonesian URL over legacy locale and category session values', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');

    $this->withSession([
        'detected_country' => 'SG',
        'locale' => 'en',
        'customer_category' => 'wna',
    ])->get('/id')
        ->assertOk()
        ->assertSessionHas('locale', 'id')
        ->assertSessionHas('customer_category', 'wni');

    expect(app()->getLocale())->toBe('id');
});

it('honors a saved manual locale preference when the root is requested', function (): void {
    $this->mock(GeoIpService::class)->shouldNotReceive('countryCode');

    $this->withSession([
        'locale_preference' => 'en',
        'detected_country' => 'ID',
        'locale' => 'id',
        'customer_category' => 'wni',
    ])->get('/')->assertRedirect('/en');
});

it('does not repeat GeoIP detection after a country result has been cached', function (): void {
    $this->mock(GeoIpService::class)
        ->shouldReceive('countryCode')
        ->once()
        ->andReturn('SG');

    $this->get('/en')->assertOk();
    $this->get('/id')
        ->assertOk()
        ->assertSessionHas('detected_country', 'SG')
        ->assertSessionHas('locale', 'id')
        ->assertSessionHas('customer_category', 'wni');
});

it('does not repeat GeoIP detection when the cached country is null', function (): void {
    $this->mock(GeoIpService::class)
        ->shouldReceive('countryCode')
        ->once()
        ->andReturnNull();

    $this->get('/id')->assertOk();
    $this->get('/en')->assertOk()->assertSessionHas('customer_category', 'wna');
    $this->get('/id')
        ->assertOk()
        ->assertSessionHas('detected_country', fn ($value) => $value === null)
        ->assertSessionHas('customer_category', 'wni');

    expect(app('session.store')->exists('detected_country'))->toBeTrue();
});

it('does not define a public route for manually changing price category', function (): void {
    $this->post('/preferences/category', ['customer_category' => 'wna'])->assertNotFound();
});

it('rejects unsupported locale prefixes', function (): void {
    $this->get('/fr')->assertNotFound();
    $this->get('/fr/tours')->assertNotFound();
});

it('returns no country for localhost and private IP addresses', function (): void {
    $service = app(GeoIpService::class);

    foreach (['127.0.0.1', '192.168.1.20'] as $ipAddress) {
        $request = Request::create('/', 'GET', [], [], [], [
            'REMOTE_ADDR' => $ipAddress,
            'GEOIP_COUNTRY_CODE' => 'SG',
        ]);

        expect($service->countryCode($request))->toBeNull();
    }
});

it('reads and normalizes only the GeoIP server variable', function (): void {
    $service = app(GeoIpService::class);
    $request = Request::create('/', 'GET', [], [], [], [
        'REMOTE_ADDR' => '8.8.8.8',
        'GEOIP_COUNTRY_CODE' => 'sg',
    ]);

    expect($service->countryCode($request))->toBe('SG');

    $spoofedHeaderRequest = Request::create('/', 'GET', [], [], [], [
        'REMOTE_ADDR' => '8.8.8.8',
        'HTTP_GEOIP_COUNTRY_CODE' => 'SG',
    ]);

    expect($service->countryCode($spoofedHeaderRequest))->toBeNull();
});
