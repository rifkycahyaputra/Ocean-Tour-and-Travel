<?php

use App\Models\Tour;
use App\Models\TourPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createAdminItineraryTour(array $overrides = []): Tour
{
    return Tour::create(array_merge([
        'name' => 'Itinerary Test Tour',
        'slug' => 'itinerary-test-tour',
        'destination' => 'bali',
        'short_description' => 'A tour for itinerary management tests.',
        'description' => 'Public tour description.',
        'image_url' => 'https://example.test/itinerary-tour.jpg',
        'duration' => '2 Days',
        'price' => 765432,
        'original_price' => 876543,
        'max_pax' => 8,
        'includes' => 'Guide',
        'rating' => 4.8,
        'is_active' => true,
    ], $overrides));
}

function signInAsItineraryAdmin(): User
{
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    test()->actingAs($admin);

    return $admin;
}

function adminItineraryUrl(Tour $tour, string $action, mixed $itinerary = null): string
{
    return match ($action) {
        'index' => route('admin.tours.itinerary.index', $tour),
        'create' => route('admin.tours.itinerary.create', $tour),
        'store' => route('admin.tours.itinerary.store', $tour),
        'edit' => route('admin.tours.itinerary.edit', [$tour, $itinerary]),
        'update' => route('admin.tours.itinerary.update', [$tour, $itinerary]),
        'destroy' => route('admin.tours.itinerary.destroy', [$tour, $itinerary]),
    };
}

function validAdminItineraryData(array $overrides = []): array
{
    return array_merge([
        'day_number' => 1,
        'title' => 'Sunrise at the coast',
        'description' => 'Meet the guide before sunrise.',
    ], $overrides);
}

it('lets admins view itineraries grouped by day and shows an empty state', function (): void {
    $tour = createAdminItineraryTour();
    $firstDay = $tour->itineraries()->create(['day_number' => 1, 'title' => 'Arrival', 'description' => 'Meet the guide.']);
    $tour->itineraries()->create(['day_number' => 2, 'title' => 'Coast walk', 'description' => 'Visit the coast.']);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->get(adminItineraryUrl($tour, 'index'))
        ->assertOk()
        ->assertSee('Hari 1')
        ->assertSee('Hari 2')
        ->assertSee('Arrival')
        ->assertSee('Coast walk')
        ->assertSee(route('admin.tours.itinerary.create', $tour), false);

    $emptyTour = createAdminItineraryTour(['name' => 'Empty Itinerary Tour', 'slug' => 'empty-itinerary-tour']);
    $this->get(adminItineraryUrl($emptyTour, 'index'))
        ->assertOk()
        ->assertSee('Belum ada itinerary');

    expect($firstDay->day_number)->toBe(1);
});

it('redirects guests to login and denies ordinary users from itinerary management', function (): void {
    $tour = createAdminItineraryTour();

    $this->get(adminItineraryUrl($tour, 'index'))->assertRedirect(route('login'));

    $user = User::factory()->create(['role' => User::ROLE_USER]);
    $this->actingAs($user)
        ->get(adminItineraryUrl($tour, 'index'))
        ->assertForbidden();
});

it('allows admins to add itinerary without changing tour status or prices', function (): void {
    $tour = createAdminItineraryTour(['is_active' => false]);
    $wni = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1350000.00']);
    $wna = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNA, 'amount' => '2350000.00']);
    signInAsItineraryAdmin();

    $this->post(adminItineraryUrl($tour, 'store'), validAdminItineraryData())
        ->assertRedirect(adminItineraryUrl($tour, 'index'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('tour_itineraries', [
        'tour_id' => $tour->id,
        'day_number' => 1,
        'title' => 'Sunrise at the coast',
        'description' => 'Meet the guide before sunrise.',
    ]);
    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'is_active' => 0, 'price' => '765432.00']);
    $this->assertDatabaseHas('tour_prices', ['id' => $wni->id, 'amount' => '1350000.00']);
    $this->assertDatabaseHas('tour_prices', ['id' => $wna->id, 'amount' => '2350000.00']);
});

it('validates itinerary day number and required activity title', function (): void {
    $tour = createAdminItineraryTour();
    signInAsItineraryAdmin();

    foreach ([
        ['day_number' => 0, 'title' => 'Invalid day'],
        ['day_number' => 128, 'title' => 'Beyond tiny integer range'],
        ['day_number' => 'not-a-day', 'title' => 'Invalid type'],
        ['day_number' => 1, 'title' => ''],
        ['day_number' => 1, 'title' => str_repeat('a', 201)],
    ] as $data) {
        $this->from(adminItineraryUrl($tour, 'create'))
            ->post(adminItineraryUrl($tour, 'store'), $data)
            ->assertRedirect(adminItineraryUrl($tour, 'create'))
            ->assertSessionHasErrors(array_keys(array_filter([
                'day_number' => ! is_int($data['day_number']) || $data['day_number'] < 1 || $data['day_number'] > 127,
                'title' => $data['title'] === '' || strlen($data['title']) > 200,
            ])));
    }

    $this->assertDatabaseCount('tour_itineraries', 0);
});

it('allows an empty optional itinerary description', function (): void {
    $tour = createAdminItineraryTour();
    signInAsItineraryAdmin();

    $this->post(adminItineraryUrl($tour, 'store'), validAdminItineraryData(['description' => '']))
        ->assertRedirect(adminItineraryUrl($tour, 'index'));

    $this->assertDatabaseHas('tour_itineraries', [
        'tour_id' => $tour->id,
        'title' => 'Sunrise at the coast',
        'description' => null,
    ]);
});

it('shows existing itinerary values and updates only the selected activity', function (): void {
    $tour = createAdminItineraryTour();
    $itinerary = $tour->itineraries()->create(['day_number' => 1, 'title' => 'Old title', 'description' => 'Old details.']);
    $price = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNA, 'amount' => '2350000.00']);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->get(adminItineraryUrl($tour, 'edit', $itinerary))
        ->assertOk()
        ->assertSee('value="1"', false)
        ->assertSee('value="Old title"', false)
        ->assertSee('Old details.');

    $this->put(adminItineraryUrl($tour, 'update', $itinerary), validAdminItineraryData(['day_number' => 2, 'title' => 'Updated title']))
        ->assertRedirect(adminItineraryUrl($tour, 'index'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('tour_itineraries', [
        'id' => $itinerary->id,
        'tour_id' => $tour->id,
        'day_number' => 2,
        'title' => 'Updated title',
    ]);
    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'price' => '765432.00', 'is_active' => 1]);
    $this->assertDatabaseHas('tour_prices', ['id' => $price->id, 'amount' => '2350000.00']);
});

it('returns not found when an admin tries to access or mutate another tour itinerary', function (): void {
    $firstTour = createAdminItineraryTour();
    $secondTour = createAdminItineraryTour(['name' => 'Other Tour', 'slug' => 'other-tour']);
    $foreignItinerary = $secondTour->itineraries()->create(['day_number' => 1, 'title' => 'Private itinerary']);
    signInAsItineraryAdmin();

    $this->get(adminItineraryUrl($firstTour, 'edit', $foreignItinerary))->assertNotFound();
    $this->put(adminItineraryUrl($firstTour, 'update', $foreignItinerary), validAdminItineraryData())->assertNotFound();
    $this->delete(adminItineraryUrl($firstTour, 'destroy', $foreignItinerary))->assertNotFound();

    $this->assertDatabaseHas('tour_itineraries', ['id' => $foreignItinerary->id, 'tour_id' => $secondTour->id, 'title' => 'Private itinerary']);
});

it('deletes only the selected itinerary while preserving its tour and related data', function (): void {
    $tour = createAdminItineraryTour();
    $itinerary = $tour->itineraries()->create(['day_number' => 1, 'title' => 'Remove this activity']);
    $remaining = $tour->itineraries()->create(['day_number' => 2, 'title' => 'Keep this activity']);
    $price = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1350000.00']);
    signInAsItineraryAdmin();

    $this->delete(adminItineraryUrl($tour, 'destroy', $itinerary))
        ->assertRedirect(adminItineraryUrl($tour, 'index'))
        ->assertSessionHas('status');

    $this->assertDatabaseMissing('tour_itineraries', ['id' => $itinerary->id]);
    $this->assertDatabaseHas('tour_itineraries', ['id' => $remaining->id, 'tour_id' => $tour->id]);
    $this->assertDatabaseHas('tours', ['id' => $tour->id]);
    $this->assertDatabaseHas('tour_prices', ['id' => $price->id, 'amount' => '1350000.00']);
});

it('orders public itinerary by day and keeps same-day activities in insertion order', function (): void {
    $tour = createAdminItineraryTour();
    $dayTwo = $tour->itineraries()->create(['day_number' => 2, 'title' => 'Day two activity', 'description' => 'Second day.']);
    $firstDay = $tour->itineraries()->create(['day_number' => 1, 'title' => 'First day activity', 'description' => 'First activity.']);
    $secondDayOne = $tour->itineraries()->create(['day_number' => 1, 'title' => 'Second day one activity', 'description' => 'Next activity.']);
    $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1350000.00']);

    $response = $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('First day activity')
        ->assertSee('Second day one activity')
        ->assertSee('Day two activity')
        ->assertSee('Rp1.350.000');

    $response->assertSeeInOrder([
        'First day activity',
        'Second day one activity',
        'Day two activity',
    ]);

    expect($firstDay->id)->toBeLessThan($secondDayOne->id)
        ->and($dayTwo->day_number)->toBeGreaterThan($firstDay->day_number);
});

it('makes newly created itinerary visible on the public detail page without changing prices', function (): void {
    $tour = createAdminItineraryTour();
    $wni = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1350000.00']);
    $wna = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNA, 'amount' => '2350000.00']);
    signInAsItineraryAdmin();

    $this->post(adminItineraryUrl($tour, 'store'), validAdminItineraryData());

    $this->withSession(['locale' => 'en', 'customer_category' => 'wna'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('Sunrise at the coast')
        ->assertSee('Meet the guide before sunrise.')
        ->assertSee('Rp1.350.000')
        ->assertDontSee('Rp2.350.000');

    $this->assertDatabaseHas('tour_prices', ['id' => $wni->id, 'amount' => '1350000.00']);
    $this->assertDatabaseHas('tour_prices', ['id' => $wna->id, 'amount' => '2350000.00']);
});
