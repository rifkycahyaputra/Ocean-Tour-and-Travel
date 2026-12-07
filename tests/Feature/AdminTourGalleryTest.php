<?php

use App\Models\Tour;
use App\Models\TourGallery;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function makeAdminGalleryTour(array $overrides = []): Tour
{
    return Tour::create(array_merge([
        'name' => 'Gallery Test Tour',
        'slug' => 'gallery-test-tour',
        'destination' => 'bali',
        'short_description' => 'A tour package for gallery tests.',
        'description' => 'Gallery test detail.',
        'image_url' => 'https://example.test/main-tour-image.jpg',
        'duration' => '1 Day',
        'price' => 765432,
        'original_price' => 876543,
        'max_pax' => 8,
        'includes' => 'Guide',
        'rating' => 4.8,
        'is_active' => true,
    ], $overrides));
}

function signInAsGalleryAdmin(): User
{
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    test()->actingAs($admin);

    return $admin;
}

function adminGalleryRoute(Tour $tour, string $action, ?TourGallery $gallery = null): string
{
    return match ($action) {
        'index' => route('admin.tours.gallery.index', $tour),
        'store' => route('admin.tours.gallery.store', $tour),
        'order' => route('admin.tours.gallery.order', $tour),
        'destroy' => route('admin.tours.gallery.destroy', [$tour, $gallery]),
    };
}

it('allows admins to open gallery management and displays an empty state', function (): void {
    $tour = makeAdminGalleryTour();
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->get(adminGalleryRoute($tour, 'index'))
        ->assertOk()
        ->assertSee('Gallery Test Tour')
        ->assertSee('Belum ada foto gallery')
        ->assertSee('multiple', false)
        ->assertSee(route('admin.tours.gallery.store', $tour), false);
});

it('redirects guests to login and denies regular users from gallery management', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');

    $this->get(adminGalleryRoute($tour, 'index'))->assertRedirect(route('login'));

    $user = User::factory()->create(['role' => User::ROLE_USER]);
    $this->actingAs($user)->get(adminGalleryRoute($tour, 'index'))->assertForbidden();
});

it('uploads one validated image using a generated name and stores its public disk URL', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    signInAsGalleryAdmin();

    $this->post(adminGalleryRoute($tour, 'store'), [
        'images' => [UploadedFile::fake()->image('my-original-photo.jpg')],
    ])->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHas('status');

    $gallery = TourGallery::query()->firstOrFail();
    expect($gallery->tour_id)->toBe($tour->id)
        ->and($gallery->image_url)->toStartWith(Storage::disk('public')->url('tour-gallery/'.$tour->id));

    $files = Storage::disk('public')->allFiles('tour-gallery/'.$tour->id);
    expect($files)->toHaveCount(1)
        ->and(basename($files[0]))->not->toBe('my-original-photo.jpg');
    Storage::disk('public')->assertExists($files[0]);
});

it('uploads multiple images in the submitted order and creates separate tour gallery records', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    signInAsGalleryAdmin();

    $this->post(adminGalleryRoute($tour, 'store'), [
        'images' => [
            UploadedFile::fake()->image('first.png'),
            UploadedFile::fake()->image('second.webp'),
            UploadedFile::fake()->image('third.jpg'),
        ],
    ])->assertRedirect(adminGalleryRoute($tour, 'index'));

    $this->assertDatabaseCount('tour_galleries', 3);
    $this->assertDatabaseHas('tour_galleries', ['tour_id' => $tour->id, 'sort_order' => 0]);
    $this->assertDatabaseHas('tour_galleries', ['tour_id' => $tour->id, 'sort_order' => 1]);
    $this->assertDatabaseHas('tour_galleries', ['tour_id' => $tour->id, 'sort_order' => 2]);
    expect(Storage::disk('public')->allFiles('tour-gallery/'.$tour->id))->toHaveCount(3);
});

it('rejects files that are not supported images', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    signInAsGalleryAdmin();

    $this->from(adminGalleryRoute($tour, 'index'))
        ->post(adminGalleryRoute($tour, 'store'), [
            'images' => [UploadedFile::fake()->create('document.pdf', 40, 'application/pdf')],
        ])
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHasErrors('images.0');

    $this->assertDatabaseCount('tour_galleries', 0);
    expect(Storage::disk('public')->allFiles('tour-gallery/'.$tour->id))->toBeEmpty();
});

it('rejects an image larger than five megabytes', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    signInAsGalleryAdmin();

    $this->from(adminGalleryRoute($tour, 'index'))
        ->post(adminGalleryRoute($tour, 'store'), [
            'images' => [UploadedFile::fake()->image('large.jpg')->size(5121)],
        ])
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHasErrors('images.0');

    $this->assertDatabaseCount('tour_galleries', 0);
    expect(Storage::disk('public')->allFiles('tour-gallery/'.$tour->id))->toBeEmpty();
});

it('rejects more than ten images in one upload request', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    signInAsGalleryAdmin();
    $images = [];

    for ($index = 1; $index <= 11; $index++) {
        $images[] = UploadedFile::fake()->image('photo-'.$index.'.jpg');
    }

    $this->from(adminGalleryRoute($tour, 'index'))
        ->post(adminGalleryRoute($tour, 'store'), ['images' => $images])
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHasErrors('images');

    $this->assertDatabaseCount('tour_galleries', 0);
    expect(Storage::disk('public')->allFiles('tour-gallery/'.$tour->id))->toBeEmpty();
});

it('rejects upload when the gallery ordering column capacity is reached', function (): void {
    $tour = makeAdminGalleryTour();
    for ($index = 0; $index < 128; $index++) {
        $tour->galleries()->create([
            'image_url' => 'https://example.test/photo-'.$index.'.jpg',
            'sort_order' => $index,
        ]);
    }
    Storage::fake('public');
    signInAsGalleryAdmin();

    $this->from(adminGalleryRoute($tour, 'index'))
        ->post(adminGalleryRoute($tour, 'store'), [
            'images' => [UploadedFile::fake()->image('overflow.jpg')],
        ])
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHasErrors('images');

    $this->assertDatabaseCount('tour_galleries', 128);
    expect(Storage::disk('public')->allFiles('tour-gallery/'.$tour->id))->toBeEmpty();
});

it('saves a custom order for images and the public detail uses the same order', function (): void {
    $tour = makeAdminGalleryTour();
    $first = $tour->galleries()->create(['image_url' => 'https://example.test/first.jpg', 'sort_order' => 0]);
    $second = $tour->galleries()->create(['image_url' => 'https://example.test/second.jpg', 'sort_order' => 1]);
    $third = $tour->galleries()->create(['image_url' => 'https://example.test/third.jpg', 'sort_order' => 2]);
    signInAsGalleryAdmin();

    $this->put(adminGalleryRoute($tour, 'order'), [
        'image_ids' => [$third->id, $first->id, $second->id],
    ])->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('tour_galleries', ['id' => $third->id, 'sort_order' => 0]);
    $this->assertDatabaseHas('tour_galleries', ['id' => $first->id, 'sort_order' => 1]);
    $this->assertDatabaseHas('tour_galleries', ['id' => $second->id, 'sort_order' => 2]);

    $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSeeInOrder([$third->image_url, $first->image_url, $second->image_url]);
});

it('rejects order updates containing gallery ids from another tour', function (): void {
    $tour = makeAdminGalleryTour();
    $otherTour = makeAdminGalleryTour(['name' => 'Other Gallery Tour', 'slug' => 'other-gallery-tour']);
    $ownedImage = $tour->galleries()->create(['image_url' => 'https://example.test/owned.jpg']);
    $foreignImage = $otherTour->galleries()->create(['image_url' => 'https://example.test/foreign.jpg']);
    signInAsGalleryAdmin();

    $this->put(adminGalleryRoute($tour, 'order'), [
        'image_ids' => [$foreignImage->id],
    ])->assertSessionHasErrors('image_ids');
    $this->delete(adminGalleryRoute($tour, 'destroy', $foreignImage))->assertNotFound();

    $this->assertDatabaseHas('tour_galleries', ['id' => $ownedImage->id, 'tour_id' => $tour->id]);
    $this->assertDatabaseHas('tour_galleries', ['id' => $foreignImage->id, 'tour_id' => $otherTour->id]);
});

it('deletes a managed local image after deleting its database record', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    $path = UploadedFile::fake()->image('remove-me.jpg')->store('tour-gallery/'.$tour->id, 'public');
    $gallery = $tour->galleries()->create(['image_url' => Storage::disk('public')->url($path)]);
    signInAsGalleryAdmin();

    $this->delete(adminGalleryRoute($tour, 'destroy', $gallery))
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHas('status');

    $this->assertDatabaseMissing('tour_galleries', ['id' => $gallery->id]);
    Storage::disk('public')->assertMissing($path);
});

it('deletes external image records without attempting to delete an external URL', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    $externalFile = UploadedFile::fake()->image('unrelated.jpg')->store('unrelated', 'public');
    $gallery = $tour->galleries()->create(['image_url' => 'https://images.example.test/external.jpg']);
    signInAsGalleryAdmin();

    $this->delete(adminGalleryRoute($tour, 'destroy', $gallery))
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHas('status');

    $this->assertDatabaseMissing('tour_galleries', ['id' => $gallery->id]);
    Storage::disk('public')->assertExists($externalFile);
});

it('cleans every newly uploaded file when a database write fails', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    signInAsGalleryAdmin();
    $databaseWriteFailed = false;

    DB::listen(function (QueryExecuted $query) use (&$databaseWriteFailed): void {
        if (! $databaseWriteFailed && str_contains(strtolower($query->sql), 'insert into "tour_galleries"')) {
            $databaseWriteFailed = true;
            throw new RuntimeException('Simulated gallery database failure.');
        }
    });

    $this->from(adminGalleryRoute($tour, 'index'))
        ->post(adminGalleryRoute($tour, 'store'), [
            'images' => [
                UploadedFile::fake()->image('first.jpg'),
                UploadedFile::fake()->image('second.png'),
            ],
        ])
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHasErrors('images');

    $this->assertDatabaseCount('tour_galleries', 0);
    expect(Storage::disk('public')->allFiles('tour-gallery/'.$tour->id))->toBeEmpty();
});

it('does not delete a file that is still referenced as the tour main image', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    $path = UploadedFile::fake()->image('main-image.jpg')->store('tour-gallery/'.$tour->id, 'public');
    $imageUrl = Storage::disk('public')->url($path);
    $tour->update(['image_url' => $imageUrl]);
    $gallery = $tour->galleries()->create(['image_url' => $imageUrl]);
    signInAsGalleryAdmin();

    $this->delete(adminGalleryRoute($tour, 'destroy', $gallery))
        ->assertRedirect(adminGalleryRoute($tour, 'index'))
        ->assertSessionHas('status');

    $this->assertDatabaseMissing('tour_galleries', ['id' => $gallery->id]);
    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'image_url' => $imageUrl]);
    Storage::disk('public')->assertExists($path);
});

it('shows uploaded gallery images on public tour detail and removes deleted images from the page', function (): void {
    $tour = makeAdminGalleryTour();
    Storage::fake('public');
    signInAsGalleryAdmin();
    $this->post(adminGalleryRoute($tour, 'store'), [
        'images' => [UploadedFile::fake()->image('public-photo.webp')],
    ])->assertRedirect(adminGalleryRoute($tour, 'index'));
    $gallery = TourGallery::query()->firstOrFail();
    $this->assertDatabaseHas('tours', ['id' => $tour->id, 'image_url' => 'https://example.test/main-tour-image.jpg']);

    $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertSee('src="'.$tour->image_url.'"', false)
        ->assertSee($gallery->image_url);

    $this->delete(adminGalleryRoute($tour, 'destroy', $gallery))
        ->assertRedirect(adminGalleryRoute($tour, 'index'));

    $this->withSession(['customer_category' => 'wni'])
        ->get(route('tours.show', ['locale' => 'id', 'slug' => $tour->slug]))
        ->assertOk()
        ->assertDontSee($gallery->image_url);
});
