<?php

use App\Models\Customer;
use App\Models\Review;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createReviewManagementTour(array $attributes = []): Tour
{
    static $nextId = 1;
    $slug = 'review-tour-'.($nextId++);

    return Tour::create(array_merge([
        'name' => 'Review Tour '.$slug,
        'slug' => $slug,
        'destination' => 'bali',
        'short_description' => 'Review management test tour.',
        'image_url' => 'https://example.test/review-tour.jpg',
        'duration' => '1 Day',
        'price' => 100000,
        'includes' => 'Guide',
        'rating' => 4.5,
        'is_active' => true,
    ], $attributes));
}

function createManagedReview(Tour $tour, array $attributes = []): Review
{
    static $nextId = 1;
    $customer = Customer::create([
        'name' => $attributes['customer_name'] ?? 'Reviewer '.($nextId++),
        'email' => 'reviewer-'.uniqid('', true).'@example.test',
        'country' => 'Indonesia',
    ]);

    return $tour->reviews()->create([
        'customer_id' => $customer->id,
        'rating' => $attributes['rating'] ?? 5,
        'comment' => $attributes['comment'] ?? 'A useful review comment.',
        'is_approved' => $attributes['is_approved'] ?? false,
        'created_at' => $attributes['created_at'] ?? now(),
    ]);
}

function createReviewAdmin(): User
{
    return User::factory()->create(['role' => User::ROLE_ADMIN]);
}

it('restricts review routes to admins and redirects guests to login', function (): void {
    $this->get(route('admin.reviews.index'))->assertRedirect(route('login'));

    $review = createManagedReview(createReviewManagementTour());
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($user)
        ->get(route('admin.reviews.index'))
        ->assertForbidden();
    $this->delete(route('admin.reviews.destroy', $review))->assertForbidden();
});

it('shows paginated review listing with eager loaded safe reviewer and tour data', function (): void {
    $admin = createReviewAdmin();
    $tour = createReviewManagementTour(['name' => 'Lagoon Weekend Tour']);
    $review = createManagedReview($tour, [
        'customer_name' => 'Public Reviewer Name',
        'comment' => 'A unique review comment for management listing.',
        'rating' => 4,
        'is_approved' => true,
    ]);

    DB::enableQueryLog();
    $response = $this->actingAs($admin)->get(route('admin.reviews.index'));
    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    $response->assertOk()
        ->assertViewIs('admin.reviews.index')
        ->assertSee('Public Reviewer Name')
        ->assertSee('Lagoon Weekend Tour')
        ->assertSee('A unique review comment for management listing.')
        ->assertSee('Dipublikasikan')
        ->assertDontSee('reviewer-');

    $response->assertViewHas('reviews', function ($reviews) use ($review): bool {
        $listedReview = $reviews->first();

        return $listedReview?->is($review)
            && $listedReview->relationLoaded('tour')
            && $listedReview->relationLoaded('customer');
    });

    expect(count(array_filter($queries, fn (array $query): bool => str_contains(strtolower($query['query']), 'select'))))->toBeLessThanOrEqual(6);
});

it('searches reviewer names and comments and filters by tour rating and moderation status', function (): void {
    $admin = createReviewAdmin();
    $firstTour = createReviewManagementTour(['name' => 'First Filter Tour']);
    $secondTour = createReviewManagementTour(['name' => 'Second Filter Tour']);
    createManagedReview($firstTour, [
        'customer_name' => 'Searchable Reviewer',
        'comment' => 'Comment searchable phrase',
        'rating' => 4,
        'is_approved' => true,
    ]);
    createManagedReview($secondTour, [
        'customer_name' => 'Another Reviewer',
        'comment' => 'Different note',
        'rating' => 2,
        'is_approved' => false,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.reviews.index', ['q' => 'Searchable Reviewer']))
        ->assertOk()
        ->assertSee('Searchable Reviewer')
        ->assertDontSee('Another Reviewer');

    $this->get(route('admin.reviews.index', ['q' => 'Comment searchable phrase']))
        ->assertOk()
        ->assertSee('Searchable Reviewer')
        ->assertDontSee('Another Reviewer');

    $this->get(route('admin.reviews.index', [
        'tour_id' => $firstTour->id,
        'rating' => 4,
        'status' => 'approved',
    ]))
        ->assertOk()
        ->assertSee('Searchable Reviewer')
        ->assertDontSee('Another Reviewer');
});

it('preserves filters in pagination links', function (): void {
    $admin = createReviewAdmin();
    $tour = createReviewManagementTour();
    for ($index = 1; $index <= 16; $index++) {
        createManagedReview($tour, [
            'customer_name' => 'Pagination Reviewer '.$index,
            'rating' => 5,
            'is_approved' => true,
        ]);
    }

    $this->actingAs($admin)
        ->get(route('admin.reviews.index', [
            'tour_id' => $tour->id,
            'rating' => 5,
            'status' => 'approved',
            'page' => 2,
        ]))
        ->assertOk()
        ->assertSee('Pagination Reviewer 1</td>', false)
        ->assertSee('tour_id='.$tour->id, false)
        ->assertSee('rating=5', false)
        ->assertSee('status=approved', false);
});

it('shows review detail without exposing customer email and returns 404 for unknown reviews', function (): void {
    $admin = createReviewAdmin();
    $review = createManagedReview(createReviewManagementTour(), [
        'customer_name' => 'Detail Reviewer',
        'comment' => 'Full review details for the administrator.',
        'rating' => 3,
    ]);
    $customerEmail = $review->customer->email;

    $this->actingAs($admin)
        ->get(route('admin.reviews.show', $review))
        ->assertOk()
        ->assertSee('Detail Reviewer')
        ->assertSee('Full review details for the administrator.')
        ->assertSee($review->tour->name)
        ->assertDontSee($customerEmail);

    $this->get(route('admin.reviews.show', ['review' => 999999]))->assertNotFound();
});

it('allows admins to publish and unpublish reviews with server validation', function (): void {
    $admin = createReviewAdmin();
    $review = createManagedReview(createReviewManagementTour(), ['is_approved' => false]);

    $this->actingAs($admin)
        ->patch(route('admin.reviews.approval', $review), ['is_approved' => '1'])
        ->assertRedirect(route('admin.reviews.show', $review))
        ->assertSessionHas('status', 'Review berhasil dipublikasikan.');
    $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => true]);

    $this->patch(route('admin.reviews.approval', $review), ['is_approved' => '0'])
        ->assertRedirect(route('admin.reviews.show', $review));
    $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => false]);

    $this->from(route('admin.reviews.show', $review))
        ->patch(route('admin.reviews.approval', $review), ['is_approved' => 'yes'])
        ->assertRedirect(route('admin.reviews.show', $review))
        ->assertSessionHasErrors('is_approved');
    $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => false]);
});

it('only displays approved reviews and uses approved reviews for public rating statistics', function (): void {
    $tour = createReviewManagementTour(['rating' => 4.2]);
    createManagedReview($tour, ['customer_name' => 'Visible Approved Review', 'rating' => 5, 'is_approved' => true]);
    createManagedReview($tour, ['customer_name' => 'Hidden Pending Review', 'rating' => 1, 'is_approved' => false]);

    $this->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Visible Approved Review')
        ->assertDontSee('Hidden Pending Review')
        ->assertViewHas('tour', fn (Tour $shownTour): bool => (int) $shownTour->reviews_count === 1
            && (float) $shownTour->reviews_avg_rating === 5.0);
});

it('deletes only the selected review and leaves its tour and other reviews intact', function (): void {
    $admin = createReviewAdmin();
    $tour = createReviewManagementTour();
    $toDelete = createManagedReview($tour, ['comment' => 'Review to delete']);
    $toKeep = createManagedReview($tour, ['comment' => 'Review to keep']);

    $this->actingAs($admin)
        ->delete(route('admin.reviews.destroy', $toDelete))
        ->assertRedirect(route('admin.reviews.index'))
        ->assertSessionHas('status');

    $this->assertDatabaseMissing('reviews', ['id' => $toDelete->id]);
    $this->assertDatabaseHas('reviews', ['id' => $toKeep->id, 'tour_id' => $tour->id]);
    $this->assertDatabaseHas('tours', ['id' => $tour->id]);
    $this->assertDatabaseHas('customers', ['id' => $toDelete->customer_id]);
});

it('returns 404 for unknown review deletion and rejects non-admin deletion', function (): void {
    $admin = createReviewAdmin();
    $review = createManagedReview(createReviewManagementTour());
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($user)->delete(route('admin.reviews.destroy', $review))->assertForbidden();
    $this->actingAs($admin)->delete(route('admin.reviews.destroy', ['review' => 999999]))->assertNotFound();
    $this->assertDatabaseHas('reviews', ['id' => $review->id]);
});

it('shows actual dashboard review metrics and handles an empty review table', function (): void {
    $admin = createReviewAdmin();
    $tour = createReviewManagementTour();
    createManagedReview($tour, ['rating' => 5, 'is_approved' => true]);
    createManagedReview($tour, ['rating' => 1, 'is_approved' => false]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('totalReviews', 2)
        ->assertViewHas('approvedReviews', 1)
        ->assertViewHas('pendingReviews', 1)
        ->assertViewHas('averageReviewRating', 5.0)
        ->assertSee('Menunggu moderasi');

    Review::query()->delete();

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('totalReviews', 0)
        ->assertViewHas('approvedReviews', 0)
        ->assertViewHas('pendingReviews', 0)
        ->assertViewHas('averageReviewRating', null)
        ->assertSee('Belum ada review.');
});
