<?php

use App\Models\Tour;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function createFoundationTestTour(string $slug, bool $isActive): Tour
{
    return Tour::create([
        'name' => $slug,
        'slug' => $slug,
        'destination' => 'bali',
        'short_description' => 'Admin dashboard test tour.',
        'image_url' => 'https://example.test/tour.jpg',
        'duration' => '1 Day',
        'price' => 100000,
        'includes' => 'Guide',
        'is_active' => $isActive,
    ]);
}

it('allows admins to access the dashboard and keeps ordinary users out', function (): void {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->withSession(['detected_country' => 'ID'])
        ->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewIs('admin.dashboard');

    $this->withSession(['detected_country' => 'ID'])
        ->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('redirects guests to login and sends authenticated accounts to their proper landing page', function (): void {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

    $admin = User::factory()->create([
        'email' => 'admin@example.test',
        'password' => Hash::make('correct horse battery staple'),
        'role' => User::ROLE_ADMIN,
    ]);
    $user = User::factory()->create([
        'email' => 'traveler@example.test',
        'password' => Hash::make('correct horse battery staple'),
        'role' => User::ROLE_USER,
    ]);

    $this->post(route('login'), [
        'email' => $admin->email,
        'password' => 'correct horse battery staple',
    ])->assertRedirect(route('admin.dashboard', absolute: false));

    auth()->logout();

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'correct horse battery staple',
    ])->assertRedirect(route('home', ['locale' => 'id'], absolute: false));
});

it('shows the admin dashboard link only to administrators', function (): void {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->withSession(['detected_country' => 'ID'])
        ->actingAs($admin)
        ->get(route('about', ['locale' => 'id']))
        ->assertOk()
        ->assertSee('href="'.route('admin.dashboard').'"', false)
        ->assertDontSee('href="/dashboard"', false);

    $this->withSession(['detected_country' => 'ID'])
        ->actingAs($user)
        ->get(route('about', ['locale' => 'id']))
        ->assertOk()
        ->assertDontSee('href="'.route('admin.dashboard').'"', false)
        ->assertDontSee('href="/dashboard"', false);
});

it('reports total and active tour counts separately', function (): void {
    createFoundationTestTour('active-tour-one', true);
    createFoundationTestTour('active-tour-two', true);
    createFoundationTestTour('inactive-tour', false);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->withSession(['detected_country' => 'ID'])
        ->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('totalTours', 3)
        ->assertViewHas('activeTours', 2)
        ->assertViewHas('inactiveTours', 1)
        ->assertSee('Nonaktif');
});

it('does not show fabricated booking metrics and provides actual zero-valued review metrics', function (): void {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->withSession(['detected_country' => 'ID'])
        ->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertDontSee('Total Booking')
        ->assertViewHas('totalReviews', 0)
        ->assertViewHas('approvedReviews', 0)
        ->assertViewHas('pendingReviews', 0)
        ->assertViewHas('averageReviewRating', null)
        ->assertViewMissing('totalBookings')
        ->assertViewMissing('recentBookings');
});

it('provisions an admin only with configured credentials and a hashed password', function (): void {
    config()->set('admin.bootstrap.email', 'first-admin@example.test');
    config()->set('admin.bootstrap.name', 'First Admin');
    config()->set('admin.bootstrap.password', 'a-strong-bootstrap-secret');

    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'first-admin@example.test')->firstOrFail();
    expect($admin->role)->toBe(User::ROLE_ADMIN)
        ->and(Hash::check('a-strong-bootstrap-secret', $admin->password))->toBeTrue();
});

it('refuses admin seeding when no strong bootstrap password is configured', function (): void {
    config()->set('admin.bootstrap.email', 'first-admin@example.test');
    config()->set('admin.bootstrap.password', 'weak');

    expect(fn () => $this->seed(AdminSeeder::class))
        ->toThrow(InvalidArgumentException::class);

    $this->assertDatabaseMissing('users', ['email' => 'first-admin@example.test']);
});
