<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

function makeAuthenticationSecurityUser(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'role' => User::ROLE_USER,
        'email_verified_at' => null,
        'password' => Hash::make('Correct-Horse-2026!'),
    ], $attributes));
}

it('renders forgot-password reset and password-confirmation pages', function (): void {
    $user = makeAuthenticationSecurityUser();

    $this->withSession(['locale' => 'en'])
        ->get(route('password.request'))
        ->assertOk()
        ->assertViewIs('auth.forgot-password')
        ->assertSee('Forgot Your Password?');

    $this->get(route('password.reset', ['token' => 'sample-token', 'email' => $user->email]))
        ->assertOk()
        ->assertViewIs('auth.reset-password');

    $this->actingAs($user)
        ->get(route('password.confirm'))
        ->assertOk()
        ->assertViewIs('auth.confirm-password');

});

it('registers an ordinary user with a hashed password and immediate login without sending verification email', function (): void {
    Notification::fake();
    $password = 'A-strong-registration-password-2026!';

    $this->post(route('register'), [
        'name' => 'New Traveler',
        'email' => 'new-traveler@example.test',
        'password' => $password,
        'password_confirmation' => $password,
        'terms' => 'on',
        'role' => User::ROLE_ADMIN,
    ])->assertRedirect(route('home', ['locale' => 'id'], absolute: false));

    $user = User::query()->where('email', 'new-traveler@example.test')->firstOrFail();

    expect($user->role)->toBe(User::ROLE_USER)
        ->and(Hash::check($password, $user->password))->toBeTrue()
        ->and($user->email_verified_at)->toBeNull();

    $this->assertAuthenticatedAs($user);
    Notification::assertNothingSent();
    $this->get(route('admin.dashboard'))->assertForbidden();

    auth()->logout();
    $this->post(route('login'), ['email' => $user->email, 'password' => $password])
        ->assertRedirect(route('home', ['locale' => 'id'], absolute: false));
    $this->assertAuthenticatedAs($user);
});

it('accepts the eight-character minimum for public registration and rejects shorter passwords', function (): void {
    Notification::fake();
    $password = 'User1234';

    $this->post(route('register'), [
        'name' => 'Eight Character User',
        'email' => 'eight-character-user@example.test',
        'password' => $password,
        'password_confirmation' => $password,
        'terms' => 'on',
        'role' => User::ROLE_IT,
    ])->assertRedirect(route('home', ['locale' => 'id'], absolute: false));

    $user = User::query()->where('email', 'eight-character-user@example.test')->firstOrFail();
    expect($user->role)->toBe(User::ROLE_USER)
        ->and(Hash::check($password, $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
    Notification::assertNothingSent();

    auth()->logout();
    $this->from(route('register'))->post(route('register'), [
        'name' => 'Short Password User',
        'email' => 'short-password-user@example.test',
        'password' => 'User123',
        'password_confirmation' => 'User123',
        'terms' => 'on',
    ])->assertSessionHasErrors('password');

    expect(User::query()->where('email', 'short-password-user@example.test')->exists())->toBeFalse();
});

it('keeps optional legacy email timestamps from affecting login or authorization', function (): void {
    $legacyUnverified = makeAuthenticationSecurityUser(['email' => 'legacy-unverified@example.test']);
    $legacyVerified = makeAuthenticationSecurityUser([
        'email' => 'legacy-verified@example.test',
        'email_verified_at' => now(),
    ]);

    $this->post(route('login'), [
        'email' => $legacyUnverified->email,
        'password' => 'Correct-Horse-2026!',
    ])->assertRedirect(route('home', ['locale' => 'id'], absolute: false));
    $this->assertAuthenticatedAs($legacyUnverified);

    auth()->logout();
    $this->post(route('login'), [
        'email' => $legacyVerified->email,
        'password' => 'Correct-Horse-2026!',
    ])->assertRedirect(route('home', ['locale' => 'id'], absolute: false));
    $this->assertAuthenticatedAs($legacyVerified);

    expect(Route::has('verification.notice'))->toBeFalse()
        ->and(Route::has('verification.verify'))->toBeFalse()
        ->and(Route::has('verification.send'))->toBeFalse()
        ->and($legacyUnverified->fresh()->email_verified_at)->toBeNull()
        ->and($legacyVerified->fresh()->email_verified_at)->not->toBeNull();
    $this->get('/verify-email')->assertNotFound();
    $this->get('/verify-email/1/hash')->assertNotFound();
    $this->post('/email/verification-notification')->assertNotFound();
});

it('returns the same generic forgot-password response for known and unknown email addresses', function (): void {
    Notification::fake();
    $user = makeAuthenticationSecurityUser(['email' => 'known-traveler@example.test']);
    $genericMessage = trans('auth.password_reset_if_exists', [], 'id');

    $knownResponse = $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', $genericMessage);

    Notification::assertSentTo($user, ResetPasswordNotification::class);
    $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);

    $unknownResponse = $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => 'missing-traveler@example.test'])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', $genericMessage);

    expect($knownResponse->getSession()->get('status'))->toBe($unknownResponse->getSession()->get('status'));
    Notification::assertNotSentTo(new User(['email' => 'missing-traveler@example.test']), ResetPasswordNotification::class);
    $this->assertDatabaseCount('password_reset_tokens', 1);

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => 'not-an-email'])
        ->assertSessionHasErrors('email');
});

it('applies the account role password policy when resetting passwords', function (string $role, string $password, bool $isAccepted): void {
    Notification::fake();
    $user = makeAuthenticationSecurityUser([
        'role' => $role,
        'email' => 'reset-policy-'.$role.'-'.strlen($password).'@example.test',
    ]);
    $token = Password::createToken($user);
    $data = [
        'token' => $token,
        'email' => $user->email,
        'password' => $password,
        'password_confirmation' => $password,
    ];

    $response = $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->post(route('password.store'), $data);

    if ($isAccepted) {
        $response->assertRedirect(route('login'));
        expect(Hash::check($password, $user->fresh()->password))->toBeTrue();
    } else {
        $response->assertSessionHasErrors('password');
        expect(Hash::check('Correct-Horse-2026!', $user->fresh()->password))->toBeTrue();
    }

    Notification::assertNothingSent();
})->with([
    [User::ROLE_USER, 'User1234', true],
    [User::ROLE_ADMIN, 'Admin123', true],
    [User::ROLE_IT, 'ITpass08', false],
    [User::ROLE_IT, 'ITpass123456', true],
]);

it('respects reset token throttling without changing the non-enumerating response', function (): void {
    Notification::fake();
    $user = makeAuthenticationSecurityUser();
    $genericMessage = trans('auth.password_reset_if_exists', [], 'id');

    $this->from(route('password.request'))->post(route('password.email'), ['email' => $user->email]);
    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHas('status', $genericMessage);

    $this->assertDatabaseCount('password_reset_tokens', 1);
    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

it('keeps reset-token state consistent when the notification transport throws', function (): void {
    $user = makeAuthenticationSecurityUser();
    $notificationDispatcher = Mockery::mock(Dispatcher::class);
    $notificationDispatcher->shouldReceive('send')
        ->once()
        ->andThrow(new RuntimeException('Sensitive SMTP failure detail.'));
    $this->app->instance(Dispatcher::class, $notificationDispatcher);

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', trans('auth.password_reset_if_exists', [], 'id'));

    $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    $this->assertDatabaseHas('users', ['id' => $user->id, 'email_verified_at' => null]);
});

it('resets a password with a valid one-time token and removes existing database sessions', function (): void {
    $user = makeAuthenticationSecurityUser();
    $oldRememberToken = $user->remember_token;
    $token = Password::createToken($user);
    config()->set('session.driver', 'database');

    DB::table('sessions')->insert([
        'id' => 'old-session-for-reset-user',
        'user_id' => $user->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Browser',
        'payload' => 'test-session-payload',
        'last_activity' => now()->timestamp,
    ]);

    $newPassword = 'A-new-strong-password-2026!';
    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => $newPassword,
        'password_confirmation' => $newPassword,
    ])->assertRedirect(route('login'));

    expect(Hash::check($newPassword, $user->fresh()->password))->toBeTrue()
        ->and($user->fresh()->remember_token)->not->toBe($oldRememberToken);

    $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    $this->assertDatabaseMissing('sessions', ['id' => 'old-session-for-reset-user']);

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'Another-strong-password-2026!',
        'password_confirmation' => 'Another-strong-password-2026!',
    ])->assertSessionHasErrors('email');
});

it('rejects invalid expired and mismatched password reset requests', function (): void {
    $user = makeAuthenticationSecurityUser();
    $validPassword = 'A-new-strong-password-2026!';

    $this->post(route('password.store'), [
        'token' => 'invalid-token',
        'email' => $user->email,
        'password' => $validPassword,
        'password_confirmation' => $validPassword,
    ])->assertSessionHasErrors('email');

    $expiredToken = Password::createToken($user);
    $this->travel(61)->minutes();
    $this->post(route('password.store'), [
        'token' => $expiredToken,
        'email' => $user->email,
        'password' => $validPassword,
        'password_confirmation' => $validPassword,
    ])->assertSessionHasErrors('email');

    $this->post(route('password.store'), [
        'token' => $expiredToken,
        'email' => $user->email,
        'password' => $validPassword,
        'password_confirmation' => 'a-different-password',
    ])->assertSessionHasErrors('password');
});

it('confirms the current password and redirects to the account role landing page', function (): void {
    $user = makeAuthenticationSecurityUser();

    Route::middleware('web')
        ->get('/_test/reauth-required', fn () => response('confirmed'))
        ->middleware(['auth', 'password.confirm']);

    $this->actingAs($user)
        ->get('/_test/reauth-required')
        ->assertRedirect(route('password.confirm'));

    $this->from(route('password.confirm'))
        ->post(route('password.confirm'), ['password' => 'incorrect-password'])
        ->assertSessionHasErrors('password');

    $this->from(route('password.confirm'))
        ->post(route('password.confirm'), ['password' => 'Correct-Horse-2026!'])
        ->assertRedirect('/id')
        ->assertSessionHas('auth.password_confirmed_at');

    $this->get('/_test/reauth-required')->assertOk()->assertSeeText('confirmed');
});

it('keeps active routes free of email verification enforcement and retains password reset', function (): void {
    foreach (['admin.dashboard', 'home', 'password.request', 'password.reset'] as $routeName) {
        expect(Route::getRoutes()->getByName($routeName)->gatherMiddleware())->not->toContain('verified');
    }

    $this->get(route('password.request'))->assertOk();
});
