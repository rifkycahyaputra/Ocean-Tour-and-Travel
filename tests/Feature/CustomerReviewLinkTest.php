<?php

use App\Contracts\CustomerReviewMediaProcessor;
use App\Exceptions\ReviewMediaProcessingException;
use App\Models\Customer;
use App\Models\CustomerReviewLink;
use App\Models\Review;
use App\Models\ReviewMedia;
use App\Models\Tour;
use App\Models\User;
use App\Services\ReviewMediaProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FakeCustomerReviewMediaProcessor;

uses(RefreshDatabase::class);

function createCustomerReviewTour(array $attributes = []): Tour
{
    static $counter = 0;
    $counter++;

    return Tour::query()->create(array_merge([
        'name' => 'Review Tour '.$counter, 'name_en' => 'Review Escape '.$counter, 'slug' => 'review-tour-'.$counter,
        'destination' => 'bali', 'short_description' => 'Review link tour.', 'description' => 'Tour description.',
        'image_url' => 'https://example.test/tour.jpg', 'duration' => '1 Day', 'price' => 0,
        'max_pax' => 8, 'includes' => 'Guide', 'rating' => 4.5, 'is_active' => true,
    ], $attributes));
}

function createCustomerReviewLink(Tour $tour): array
{
    $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
    $link = CustomerReviewLink::query()->create(['tour_id' => $tour->id, 'token_hash' => hash('sha256', $token)]);

    return [$link, $token];
}

function validCustomerReviewPayload(array $overrides = []): array
{
    return array_merge([
        'full_name' => 'Alex Morgan', 'country' => 'Australia', 'rating' => 5,
        'description' => 'Our guide made this trip memorable and easy to enjoy.', 'publication_consent' => '1',
    ], $overrides);
}

function mp4FileSignature(): string
{
    return pack('N', 24).'ftyp'.'isom'.pack('N', 0).'isommp42';
}

it('lets admins generate unique review links multiple times for the same tour', function (): void {
    $tour = createCustomerReviewTour();
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $this->actingAs($admin)->get(route('admin.tours.index'))->assertOk()->assertSee('Link Testimoni');
    $this->actingAs($admin)->post(route('admin.tours.review-links.store', $tour))->assertRedirect(route('admin.tours.index'));
    $firstUrl = session('reviewLinkUrl');
    $this->actingAs($admin)->post(route('admin.tours.review-links.store', $tour))->assertRedirect(route('admin.tours.index'));
    $secondUrl = session('reviewLinkUrl');

    expect($firstUrl)->not->toBe($secondUrl);
    $token = basename(parse_url($firstUrl, PHP_URL_PATH));
    expect($token)->toHaveLength(43);
    $this->assertDatabaseHas('customer_review_links', ['tour_id' => $tour->id, 'token_hash' => hash('sha256', $token)]);
    $this->assertDatabaseCount('customer_review_links', 2);
});

it('accepts a public review without login, publishes it and consumes the link once', function (): void {
    $tour = createCustomerReviewTour();
    [$link, $token] = createCustomerReviewLink($tour);
    $this->get(route('customer-reviews.create', $token))
        ->assertOk()
        ->assertSee('Review Escape')
        ->assertSee('Full Name')
        ->assertHeader('Referrer-Policy', 'no-referrer')
        ->assertHeader('Cache-Control', 'no-store, private');
    $this->post(route('customer-reviews.store', $token), validCustomerReviewPayload())->assertRedirect(route('customer-reviews.success'));

    $review = Review::query()->with('customer')->sole();
    expect($review->is_approved)->toBeTrue()
        ->and($review->customer->email)->toBeNull()
        ->and($review->customer->country)->toBe('Australia')
        ->and($review->publication_consent_at)->not->toBeNull()
        ->and($link->fresh()->used_at)->not->toBeNull();

    $this->get(route('tours.reviews', ['locale' => 'en', 'slug' => $tour->slug]))
        ->assertOk()->assertSee('Alex Morgan')->assertSee('Australia')->assertSee('memorable and easy to enjoy');
    $this->get(route('home', ['locale' => 'en']))
        ->assertOk()->assertSee('Alex Morgan')->assertSee('Review Escape')->assertSee('memorable and easy to enjoy');
    $this->assertDatabaseCount('review_media', 0);
    $this->post(route('customer-reviews.store', $token), validCustomerReviewPayload())->assertGone();
    $this->assertDatabaseCount('reviews', 1);
});

it('shows the three newest approved reviews on the homepage and older public reviews on the list', function (): void {
    config(['reviews.media_disk' => 'public']);
    $tour = createCustomerReviewTour(['name' => 'Paket Pesisir', 'name_en' => 'Coastal Escape']);
    $customer = Customer::query()->create(['name' => 'Ayu Lestari', 'country' => 'Indonesia']);
    $older = $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => 5, 'comment' => 'Older public review.', 'is_approved' => true]);
    $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => 3, 'comment' => 'Third newest review.', 'is_approved' => true]);
    $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => 4, 'comment' => 'Second newest review.', 'is_approved' => true]);
    $newest = $tour->reviews()->create([
        'customer_id' => $customer->id,
        'rating' => 2,
        'comment' => 'Newest public review. '.str_repeat('A long description. ', 15).'End of the full comment.',
        'is_approved' => true,
    ]);
    $newest->media()->create(['type' => 'image', 'path' => 'reviews/full.webp', 'thumbnail_path' => 'reviews/thumb.webp', 'mime_type' => 'image/webp', 'file_size_bytes' => 100]);
    $newest->media()->create(['type' => 'video', 'path' => 'reviews/trip.mp4', 'thumbnail_path' => 'reviews/poster.jpg', 'mime_type' => 'video/mp4', 'file_size_bytes' => 200]);
    $hidden = $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => 5, 'comment' => 'Hidden by admin.', 'is_approved' => true]);
    $hidden->update(['is_approved' => false]);
    $deleted = $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => 5, 'comment' => 'Deleted by admin.', 'is_approved' => true]);
    $deleted->delete();

    $this->get('/id')->assertOk()
        ->assertViewHas('reviews', fn ($reviews) => $reviews->count() === 3 && $reviews->first()->is($newest)
            && $reviews->every(fn (Review $review) => $review->relationLoaded('customer') && $review->relationLoaded('tour') && $review->relationLoaded('media')))
        ->assertSeeInOrder(['Newest public review.', 'Second newest review.', 'Third newest review.'])
        ->assertSee('2 dari 5 bintang')
        ->assertSee('Ayu Lestari')
        ->assertSee('>AL</span>', false)
        ->assertSee('Paket Pesisir')
        ->assertSee('datetime="'.$newest->fresh()->created_at->toDateString().'"', false)
        ->assertSee('Baca Selengkapnya')
        ->assertSee('End of the full comment.')
        ->assertSee('reviews/full.webp')
        ->assertSee('reviews/thumb.webp')
        ->assertSee('reviews/poster.jpg')
        ->assertSee('controls preload="none"', false)
        ->assertSee('Lihat Semua Testimoni')
        ->assertSee('/id/testimonials')
        ->assertDontSee($older->comment)
        ->assertDontSee($hidden->comment)
        ->assertDontSee($deleted->comment);

    $this->get('/en/testimonials')->assertOk()
        ->assertViewHas('reviews', fn ($reviews) => $reviews->total() === 4)
        ->assertSee('Coastal Escape')
        ->assertSee('Read More')
        ->assertSee($older->comment)
        ->assertDontSee($hidden->comment)
        ->assertDontSee($deleted->comment);
});

it('shows a localized empty state when there are no public reviews', function (): void {
    $this->get('/id')->assertOk()->assertSee('Belum ada testimoni yang dipublikasikan.')->assertDontSee('Sarah Johnson');
    $this->get('/en/testimonials')->assertOk()->assertSee('No testimonials have been published yet.');
});

it('validates consent and rating without consuming the link', function (): void {
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());
    $this->from(route('customer-reviews.create', $token))
        ->post(route('customer-reviews.store', $token), validCustomerReviewPayload(['rating' => 6, 'publication_consent' => null]))
        ->assertRedirect(route('customer-reviews.create', $token))
        ->assertSessionHasErrors(['rating', 'publication_consent']);
    $this->assertDatabaseHas('customer_review_links', ['id' => $link->id, 'used_at' => null]);
});

it('redisplays a short description and all text form inputs on a native validation failure', function (): void {
    $tour = createCustomerReviewTour();
    [$link, $token] = createCustomerReviewLink($tour);
    $url = route('customer-reviews.store', $token);
    $payload = validCustomerReviewPayload(['description' => 'NineChars']);
    $processor = new FakeCustomerReviewMediaProcessor;
    $processor->videoCompressionEnabled = false;
    $this->app->instance(CustomerReviewMediaProcessor::class, $processor);

    $this->post($url, $payload)
        ->assertRedirect($url)
        ->assertSessionHasErrors('description')
        ->assertSessionHasInput('full_name', $payload['full_name'])
        ->assertSessionHasInput('country', $payload['country'])
        ->assertSessionHasInput('rating', $payload['rating'])
        ->assertSessionHasInput('description', $payload['description'])
        ->assertSessionHasInput('publication_consent', $payload['publication_consent']);

    $this->withCookie(config('session.cookie'), session()->getId())->get($url)->assertOk()
        ->assertSee('minlength="10"', false)
        ->assertSee('9 / 5,000 characters')
        ->assertSee('The description field must be at least 10 characters.')
        ->assertSee('>NineChars</textarea>', false)
        ->assertSee('Optional · 1 MP4 video ·')
        ->assertDontSee('Â·');

    expect($link->fresh()->used_at)->toBeNull();
    $this->assertDatabaseCount('reviews', 0);

    $this->post($url, array_replace($payload, ['description' => 'TenChars!!']))
        ->assertRedirect(route('customer-reviews.success'));
    $this->assertDatabaseHas('reviews', ['customer_review_link_id' => $link->id, 'is_approved' => true]);
});

it('keeps page views separate from the review submission rate limit', function (): void {
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());
    $url = route('customer-reviews.create', $token);

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->get($url)->assertOk();
    }

    $this->post($url, validCustomerReviewPayload())->assertRedirect(route('customer-reviews.success'));
    expect($link->fresh()->used_at)->not->toBeNull();
});

it('still limits repeated submission attempts', function (): void {
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());
    $url = route('customer-reviews.store', $token);

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->postJson($url, [])->assertUnprocessable();
    }

    $this->postJson($url, validCustomerReviewPayload())->assertTooManyRequests();
    expect($link->fresh()->used_at)->toBeNull();
});

it('returns JSON validation errors and an explicit success destination for async submissions', function (): void {
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());
    $url = route('customer-reviews.store', $token);

    $this->postJson($url, validCustomerReviewPayload(['description' => 'short']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('description')
        ->assertHeader('X-Review-Submission-Id');
    expect($link->fresh()->used_at)->toBeNull();

    $this->postJson($url, validCustomerReviewPayload())
        ->assertCreated()
        ->assertExactJson(['redirect' => '/review/success']);
    expect($link->fresh()->used_at)->not->toBeNull();
});

it('rejects a review that becomes empty after HTML sanitization without consuming its token', function (): void {
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());

    $this->from(route('customer-reviews.create', $token))
        ->post(route('customer-reviews.store', $token), validCustomerReviewPayload([
            'description' => '<script>bad</script>',
        ]))
        ->assertSessionHasErrors('description');

    $this->assertDatabaseHas('customer_review_links', ['id' => $link->id, 'used_at' => null]);
});

it('optimizes photos to WebP at no more than 1200 pixels', function (): void {
    $processor = new ReviewMediaProcessor;
    $media = $processor->processImage(UploadedFile::fake()->image('large.jpg', 1800, 1200));
    expect($media['mime_type'])->toBe('image/webp')
        ->and(getimagesize($media['path'])[0])->toBe(1200)
        ->and($media['file_size_bytes'])->toBeLessThanOrEqual(300 * 1024);
    $processor->cleanup($media);
});

it('removes failed video transcoding temporary outputs', function (): void {
    $processor = new ReviewMediaProcessor;
    $temporaryDirectory = storage_path('app/review-tmp');
    $before = is_dir($temporaryDirectory) ? glob($temporaryDirectory.'/*') : [];
    $processed = null;

    try {
        $processed = $processor->processVideo(UploadedFile::fake()->create('invalid-video.mp4', 10)->mimeType('video/mp4'));
    } catch (ReviewMediaProcessingException) {
        // Invalid or unsupported video inputs must leave no processed temporary files behind.
    } finally {
        if ($processed !== null) {
            $processor->cleanup($processed);
        }
    }

    expect(is_dir($temporaryDirectory) ? glob($temporaryDirectory.'/*') : [])->toBe($before);
});

it('stores a valid MP4 directly when compression tools are unavailable', function (): void {
    $processor = new ReviewMediaProcessor;
    if ($processor->supportsVideoCompression()) {
        $this->markTestSkipped('Direct-upload fallback is only active when video compression tools are unavailable.');
    }

    $upload = UploadedFile::fake()->createWithContent('trip.mp4', mp4FileSignature())->mimeType('video/mp4');
    $processed = $processor->processVideo($upload);

    expect($processed['mime_type'])->toBe('video/mp4')
        ->and($processed['duration_seconds'])->toBeNull()
        ->and($processed['thumbnail_path'])->toBeNull()
        ->and(file_get_contents($processed['path']))->toBe(mp4FileSignature());

    $processor->cleanup($processed);
});

it('rejects an invalid MP4 signature and direct uploads over 10 MB', function (): void {
    $processor = new ReviewMediaProcessor;
    $invalidSignature = UploadedFile::fake()->createWithContent('trip.mp4', 'not an MP4 file')->mimeType('video/mp4');
    $oversized = UploadedFile::fake()->create('large.mp4', 10241)->mimeType('video/mp4');

    expect($processor->isValidDirectMp4($invalidSignature))->toBeFalse()
        ->and($processor->isValidDirectMp4($oversized))->toBeFalse();
});

it('stores photo media on the selected storage disk and filters reviews by media', function (): void {
    Storage::fake('public');
    config()->set('reviews.media_disk', 'public');
    app()->instance(CustomerReviewMediaProcessor::class, new FakeCustomerReviewMediaProcessor);
    $tour = createCustomerReviewTour();
    [, $token] = createCustomerReviewLink($tour);
    $this->post(route('customer-reviews.store', $token), validCustomerReviewPayload([
        'images' => [UploadedFile::fake()->image('trip.jpg', 80, 80)],
    ]))->assertRedirect(route('customer-reviews.success'));

    $media = ReviewMedia::query()->sole();
    Storage::disk('public')->assertExists($media->path);
    $this->get(route('tours.reviews', ['locale' => 'en', 'slug' => $tour->slug, 'filter' => 'with_photos']))
        ->assertOk()->assertSee($media->url, false);
});

it('preserves an unused token and removes partial files when video processing fails', function (): void {
    Storage::fake('public');
    config()->set('reviews.media_disk', 'public');
    $processor = new FakeCustomerReviewMediaProcessor;
    $processor->failVideo = true;
    app()->instance(CustomerReviewMediaProcessor::class, $processor);
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());
    $this->from(route('customer-reviews.create', $token))
        ->post(route('customer-reviews.store', $token), validCustomerReviewPayload([
            'images' => [UploadedFile::fake()->image('trip.jpg', 80, 80)],
            'video' => UploadedFile::fake()->create('trip.mp4', 100)->mimeType('video/mp4'),
        ]))->assertSessionHasErrors('review');
    $this->assertDatabaseHas('customer_review_links', ['id' => $link->id, 'used_at' => null]);
    $this->assertDatabaseCount('reviews', 0);
    expect(Storage::disk('public')->allFiles('customer-reviews'))->toBeEmpty();
});

it('allows optional direct MP4 uploads when video encoders are unavailable', function (): void {
    $processor = new FakeCustomerReviewMediaProcessor;
    $processor->videoCompressionEnabled = false;
    app()->instance(CustomerReviewMediaProcessor::class, $processor);
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());

    $this->get(route('customer-reviews.create', $token))
        ->assertOk()
        ->assertSee('Up to 10 MB')
        ->assertSee('codec and duration cannot be verified')
        ->assertDontSee('FFmpeg');

    Storage::fake('public');
    config()->set('reviews.media_disk', 'public');
    $video = UploadedFile::fake()->createWithContent('trip.mp4', mp4FileSignature())->mimeType('video/mp4');
    $this->post(route('customer-reviews.store', $token), validCustomerReviewPayload(['video' => $video]))
        ->assertRedirect(route('customer-reviews.success'));

    $media = ReviewMedia::query()->sole();
    expect($media->duration_seconds)->toBeNull()
        ->and($media->thumbnail_path)->toBeNull()
        ->and($media->thumbnail_url)->toContain('customer-review-video-placeholder.svg');
    $this->assertDatabaseMissing('customer_review_links', ['id' => $link->id, 'used_at' => null]);
});

it('rejects more than five photos and videos longer than 30 seconds without using the link', function (): void {
    Storage::fake('public');
    config()->set('reviews.media_disk', 'public');
    $processor = new FakeCustomerReviewMediaProcessor;
    $processor->videoDuration = 31;
    app()->instance(CustomerReviewMediaProcessor::class, $processor);
    [$link, $token] = createCustomerReviewLink(createCustomerReviewTour());
    $photos = array_map(fn (int $number) => UploadedFile::fake()->image("trip-{$number}.jpg", 20, 20), range(1, 6));
    $this->from(route('customer-reviews.create', $token))
        ->post(route('customer-reviews.store', $token), validCustomerReviewPayload(['images' => $photos]))
        ->assertSessionHasErrors('images');
    $this->from(route('customer-reviews.create', $token))
        ->post(route('customer-reviews.store', $token), validCustomerReviewPayload([
            'video' => UploadedFile::fake()->create('trip.mp4', 100)->mimeType('video/mp4'),
        ]))->assertSessionHasErrors('review');
    $this->assertDatabaseHas('customer_review_links', ['id' => $link->id, 'used_at' => null]);
});

it('shows review averages and rating distribution and accepts only one helpful vote per browser key', function (): void {
    $tour = createCustomerReviewTour();
    $review = null;
    foreach ([5, 4, 4, 2] as $rating) {
        $customer = Customer::query()->create(['name' => 'Review guest', 'email' => null, 'country' => 'Canada']);
        $review = $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => $rating, 'comment' => 'A helpful review detail.', 'is_approved' => true]);
    }

    $this->get(route('tours.reviews', ['locale' => 'en', 'slug' => $tour->slug, 'filter' => '4']))
        ->assertOk()->assertViewHas('totalReviews', 4)->assertViewHas('averageRating', 3.75)
        ->assertViewHas('ratingDistribution', fn ($distribution): bool => $distribution[4] === 2);
    foreach (range(1, 2) as $attempt) {
        $this->from(route('tours.reviews', ['locale' => 'en', 'slug' => $tour->slug]))
            ->withUnencryptedCookie('customer_review_voter', str_repeat('v', 43))
            ->post(route('customer-reviews.helpful', $review))->assertRedirect();
    }
    $this->assertDatabaseCount('review_helpful_votes', 1);
});

it('lets admins remove media and hide a review', function (): void {
    Storage::fake('public');
    config()->set('reviews.media_disk', 'public');
    $tour = createCustomerReviewTour();
    $customer = Customer::query()->create(['name' => 'Media guest', 'email' => null, 'country' => 'Canada']);
    $review = $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => 5, 'comment' => 'Review with media.', 'is_approved' => true]);
    $media = $review->media()->create(['type' => 'image', 'path' => 'customer-reviews/photo.webp', 'mime_type' => 'image/webp', 'file_size_bytes' => 128]);
    Storage::disk('public')->put($media->path, 'photo');
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)->get(route('admin.reviews.show', $review))->assertOk()->assertSee('Media (1)');
    $this->actingAs($admin)->delete(route('admin.reviews.media.destroy', [$review, $media]))->assertRedirect(route('admin.reviews.show', $review));
    Storage::disk('public')->assertMissing('customer-reviews/photo.webp');
    $this->actingAs($admin)->patch(route('admin.reviews.approval', $review), ['is_approved' => 0])->assertRedirect(route('admin.reviews.show', $review));
    $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => 0]);
});
