<?php

use App\Models\Customer;
use App\Models\Tour;
use App\Models\TourPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeAdminManagedTour(array $overrides = []): Tour
{
    return Tour::create(array_merge([
        'name' => 'Bali Adventure Package',
        'slug' => 'bali-adventure-package',
        'destination' => 'bali',
        'short_description' => 'Explore Bali with a local guide.',
        'description' => 'Full tour description.',
        'image_url' => 'https://example.test/bali.jpg',
        'duration' => '2 Days',
        'price' => 999999,
        'original_price' => 1200000,
        'max_pax' => 8,
        'badge' => 'Popular',
        'includes' => 'Hotel, Guide',
        'rating' => 4.8,
        'is_active' => true,
    ], $overrides));
}

function adminManagedTourData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Lombok Coast Tour',
        'slug' => 'lombok-coast-tour',
        'destination' => 'lombok',
        'short_description' => 'A coastal package around Lombok.',
        'description' => 'Long-form package details.',
        'image_url' => 'https://example.test/lombok.jpg',
        'duration' => '3 Days 2 Nights',
        'max_pax' => 12,
        'badge' => 'New',
        'includes' => 'Hotel, Meals, Guide',
        'rating' => '4.7',
        'is_active' => '1',
    ], $overrides);
}

function signInAsTourAdmin(): User
{
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    test()->withSession(['detected_country' => 'ID'])->actingAs($admin);

    return $admin;
}

it('lets admins see tour records', function (): void {
    $tour = makeAdminManagedTour();
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->withSession(['detected_country' => 'ID'])
        ->actingAs($admin)
        ->get(route('admin.tours.index'))
        ->assertOk()
        ->assertSee($tour->name)
        ->assertSee('Aktif')
        ->assertSee(route('admin.tours.create'), false);

});

it('redirects guests to login for tour management', function (): void {
    $this->get(route('admin.tours.index'))->assertRedirect(route('login'));
});

it('denies ordinary users access to tour management', function (): void {
    $user = User::factory()->create(['role' => User::ROLE_USER]);
    $this->actingAs($user)
        ->get(route('admin.tours.index'))
        ->assertForbidden();
});

it('creates a tour with validated fields without exposing pricing or related data inputs', function (): void {
    signInAsTourAdmin();

    $this->post(route('admin.tours.store'), adminManagedTourData())
        ->assertRedirect(route('admin.tours.edit', ['tour' => 'lombok-coast-tour']))
        ->assertSessionHas('status');

    $tour = Tour::where('slug', 'lombok-coast-tour')->firstOrFail();
    expect($tour->is_active)->toBeTrue()
        ->and((float) $tour->price)->toBe(0.0)
        ->and($tour->original_price)->toBeNull();
    $this->assertDatabaseCount('tour_prices', 0);
    $this->assertDatabaseCount('tour_itineraries', 0);
    $this->assertDatabaseCount('tour_galleries', 0);
});

it('rejects invalid tour fields with validation feedback', function (): void {
    signInAsTourAdmin();

    $this->from(route('admin.tours.create'))
        ->post(route('admin.tours.store'), adminManagedTourData([
            'name' => '',
            'slug' => 'Bad Slug!',
            'destination' => 'java',
            'image_url' => 'javascript:alert(1)',
            'max_pax' => 0,
            'rating' => 8,
        ]))
        ->assertRedirect(route('admin.tours.create'))
        ->assertSessionHasErrors(['name', 'slug', 'destination', 'image_url', 'max_pax', 'rating']);

    $this->assertDatabaseCount('tours', 0);
});

it('shows existing values when editing a tour', function (): void {
    $tour = makeAdminManagedTour();
    signInAsTourAdmin();

    $this->get(route('admin.tours.edit', $tour))
        ->assertOk()
        ->assertSee('value="'.$tour->name.'"', false)
        ->assertSee('value="'.$tour->slug.'"', false)
        ->assertSee('value="'.$tour->duration.'"', false)
        ->assertSee('value="'.$tour->max_pax.'"', false);
});

it('updates tour fields while preserving WNI and WNA prices, itinerary, and gallery', function (): void {
    $tour = makeAdminManagedTour();
    $wni = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1500000.00']);
    $wna = $tour->prices()->create(['category' => TourPrice::CATEGORY_WNA, 'amount' => '2500000.00']);
    $itinerary = $tour->itineraries()->create(['day_number' => 1, 'title' => 'Morning', 'description' => 'Start early.']);
    $gallery = $tour->galleries()->create(['image_url' => 'https://example.test/gallery.jpg', 'caption' => 'Coast', 'sort_order' => 1]);
    signInAsTourAdmin();

    $this->put(route('admin.tours.update', $tour), adminManagedTourData([
        'slug' => $tour->slug,
        'name' => 'Updated Lombok Tour',
    ]))
        ->assertRedirect(route('admin.tours.index'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('tours', [
        'id' => $tour->id,
        'name' => 'Updated Lombok Tour',
        'price' => '999999.00',
        'original_price' => '1200000.00',
    ]);
    $this->assertDatabaseHas('tour_prices', ['id' => $wni->id, 'amount' => '1500000.00']);
    $this->assertDatabaseHas('tour_prices', ['id' => $wna->id, 'amount' => '2500000.00']);
    $this->assertDatabaseHas('tour_itineraries', ['id' => $itinerary->id, 'title' => 'Morning']);
    $this->assertDatabaseHas('tour_galleries', ['id' => $gallery->id, 'caption' => 'Coast']);
});

it('changes tour status and prevents inactive tours from being listed or booked', function (): void {
    $tour = makeAdminManagedTour();
    $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1500000.00']);
    signInAsTourAdmin();

    $this->patch(route('admin.tours.status', $tour), ['is_active' => '0'])
        ->assertRedirect(route('admin.tours.index'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'is_active' => 0]);

    $this->withSession(['detected_country' => 'ID', 'locale' => 'id', 'customer_category' => 'wni'])
        ->get(route('tours.index', ['locale' => 'id']))
        ->assertOk()
        ->assertDontSee($tour->name);

    $this->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertNotFound();

    $this->post(route('tours.booking.whatsapp', ['locale' => 'id', 'tourId' => $tour->id]), ['participants' => 1])
        ->assertNotFound();
});

it('deletes tours without related records and blocks deletion that would cascade related data', function (): void {
    $tourWithoutRelations = makeAdminManagedTour(['slug' => 'deletable-tour']);
    $tourWithRelations = makeAdminManagedTour(['slug' => 'protected-tour']);
    $price = $tourWithRelations->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1500000.00']);
    $itinerary = $tourWithRelations->itineraries()->create(['day_number' => 1, 'title' => 'Day One']);
    $gallery = $tourWithRelations->galleries()->create(['image_url' => 'https://example.test/gallery.jpg']);
    $customer = Customer::create(['name' => 'Review Customer', 'email' => 'review@example.test']);
    $review = $tourWithRelations->reviews()->create(['customer_id' => $customer->id, 'rating' => 5, 'comment' => 'Great']);
    signInAsTourAdmin();

    $this->delete(route('admin.tours.destroy', $tourWithoutRelations))
        ->assertRedirect(route('admin.tours.index'))
        ->assertSessionHas('status');
    $this->assertDatabaseMissing('tours', ['id' => $tourWithoutRelations->id]);

    $this->from(route('admin.tours.index'))
        ->delete(route('admin.tours.destroy', $tourWithRelations))
        ->assertRedirect(route('admin.tours.index'))
        ->assertSessionHasErrors('delete');

    $this->assertDatabaseHas('tours', ['id' => $tourWithRelations->id]);
    $this->assertDatabaseHas('tour_prices', ['id' => $price->id]);
    $this->assertDatabaseHas('tour_itineraries', ['id' => $itinerary->id]);
    $this->assertDatabaseHas('tour_galleries', ['id' => $gallery->id]);
    $this->assertDatabaseHas('reviews', ['id' => $review->id]);
});

it('blocks deletion independently for every cascading tour relation', function (): void {
    signInAsTourAdmin();
    $customer = Customer::create(['name' => 'Cascade Guard', 'email' => 'cascade@example.test']);
    $tourRelations = ['prices', 'itineraries', 'galleries', 'reviews'];

    foreach ($tourRelations as $relation) {
        $tour = makeAdminManagedTour(['slug' => 'protected-'.$relation]);

        match ($relation) {
            'prices' => $tour->prices()->create(['category' => TourPrice::CATEGORY_WNI, 'amount' => '1000000.00']),
            'itineraries' => $tour->itineraries()->create(['day_number' => 1, 'title' => 'Day One']),
            'galleries' => $tour->galleries()->create(['image_url' => 'https://example.test/gallery.jpg']),
            'reviews' => $tour->reviews()->create(['customer_id' => $customer->id, 'rating' => 5]),
        };

        $this->from(route('admin.tours.index'))
            ->delete(route('admin.tours.destroy', $tour))
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('tours', ['id' => $tour->id]);
    }
});

it('supports search and pagination while preserving the search query', function (): void {
    for ($number = 1; $number <= 12; $number++) {
        makeAdminManagedTour([
            'name' => 'Adventure Package '.$number,
            'slug' => 'adventure-package-'.$number,
        ]);
    }
    signInAsTourAdmin();

    $this->get(route('admin.tours.index', ['q' => 'Adventure', 'page' => 2]))
        ->assertOk()
        ->assertSee('Adventure Package 1</p>', false)
        ->assertSee('Adventure Package 2</p>', false)
        ->assertDontSee('Adventure Package 3</p>', false)
        ->assertSee('q=Adventure', false);

    $this->get(route('admin.tours.index', ['q' => 'adventure-package-4']))
        ->assertOk()
        ->assertSee('Adventure Package 4')
        ->assertDontSee('Adventure Package 5');

    $lombokTour = makeAdminManagedTour(['name' => 'Search Destination', 'slug' => 'search-destination', 'destination' => 'lombok']);
    $this->get(route('admin.tours.index', ['q' => 'lombok']))
        ->assertOk()
        ->assertSee($lombokTour->name)
        ->assertDontSee('Adventure Package 1');
});
