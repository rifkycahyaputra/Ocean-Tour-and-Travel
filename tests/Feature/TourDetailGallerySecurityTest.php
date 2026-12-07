<?php

use App\Models\Tour;
use App\Models\TourGallery;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeTourDetailGallerySecurityTour(array $overrides = []): Tour
{
    return Tour::create(array_merge([
        'name' => 'Gallery Security Tour',
        'slug' => 'gallery-security-tour',
        'destination' => 'bali',
        'short_description' => 'A tour for gallery security tests.',
        'description' => 'Gallery security detail.',
        'image_url' => 'https://main.example.test/tour.jpg',
        'duration' => '1 Day',
        'price' => 1000000,
        'original_price' => null,
        'max_pax' => 8,
        'includes' => 'Guide',
        'rating' => 4.8,
        'is_active' => true,
    ], $overrides));
}

function renderedGalleryGridItemCount(string $html): int
{
    $document = new DOMDocument;
    $previousErrorMode = libxml_use_internal_errors(true);
    $document->loadHTML($html);
    libxml_clear_errors();
    libxml_use_internal_errors($previousErrorMode);

    $xpath = new DOMXPath($document);

    return $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " gallery-grid-item ")]')->length;
}

it('renders valid HTTP HTTPS and local storage gallery URLs with the main tour image', function (): void {
    $tour = makeTourDetailGallerySecurityTour();
    $urls = [
        'http://images.example.test/http.jpg',
        'https://images.example.test/https.jpg',
        '/storage/tour-gallery/local.jpg',
    ];

    foreach ($urls as $index => $url) {
        $tour->galleries()->create([
            'image_url' => $url,
            'caption' => 'Valid photo '.($index + 1),
            'sort_order' => $index,
        ]);
    }

    $response = $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('src="'.$tour->image_url.'"', false)
        ->assertSee('data-gallery-previous', false)
        ->assertSee('data-gallery-next', false)
        ->assertSee('data-gallery-open', false);

    foreach ($urls as $url) {
        $response->assertSee('data-src="'.$url.'"', false);
        $response->assertSee('src="'.$url.'"', false);
    }
});

it('escapes gallery captions and renders them through a text-only lightbox sink', function (): void {
    $tour = makeTourDetailGallerySecurityTour();
    $caption = '<img src=x onerror=alert(1)>';
    $tour->galleries()->create([
        'image_url' => 'https://images.example.test/caption.jpg',
        'caption' => $caption,
        'sort_order' => 0,
    ]);

    $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('data-caption="&lt;img src=x onerror=alert(1)&gt;"', false)
        ->assertDontSee($caption, false)
        ->assertSee('lightboxCaption.textContent = item.dataset.caption ?? \'\';', false);
});

it('rejects disallowed image schemes and keeps a JavaScript-shaped HTTP URL in an inert data attribute', function (): void {
    $tour = makeTourDetailGallerySecurityTour();
    $disallowedUrls = [
        'javascript:alert(1)',
        'data:text/html,<script>alert(1)</script>',
    ];

    foreach ($disallowedUrls as $index => $url) {
        TourGallery::query()->create([
            'tour_id' => $tour->id,
            'image_url' => $url,
            'caption' => 'Unsafe photo '.($index + 1),
            'sort_order' => $index,
        ]);
    }

    $payloadUrl = "https://images.example.test/photo.jpg');alert(1);//";
    $tour->galleries()->create([
        'image_url' => $payloadUrl,
        'caption' => 'Context test',
        'sort_order' => 3,
    ]);

    $response = $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertDontSee('javascript:alert(1)', false)
        ->assertDontSee('data:text/html', false)
        ->assertDontSee('onclick="openLightbox', false);

    $document = new DOMDocument;
    $previousErrorMode = libxml_use_internal_errors(true);
    $document->loadHTML($response->getContent());
    libxml_clear_errors();
    libxml_use_internal_errors($previousErrorMode);

    $galleryItems = (new DOMXPath($document))->query('//*[contains(concat(" ", normalize-space(@class), " "), " gallery-grid-item ")]');

    expect($galleryItems->length)->toBe(1)
        ->and($galleryItems->item(0)->getAttribute('data-src'))->toBe($payloadUrl)
        ->and($galleryItems->item(0)->hasAttribute('onclick'))->toBeFalse();
});

it('renders an empty gallery without breaking the detail page', function (): void {
    $tour = makeTourDetailGallerySecurityTour();

    $response = $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('src="'.$tour->image_url.'"', false)
        ->assertSee('const galleryItems = Array.from(document.querySelectorAll', false);

    expect(renderedGalleryGridItemCount($response->getContent()))->toBe(0);
});
