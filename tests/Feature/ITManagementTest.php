<?php

use App\Models\ITAccountAuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

function createITAccount(): User
{
    return User::factory()->create([
        'name' => 'IT Operator',
        'email' => 'it-operator@example.test',
        'role' => User::ROLE_IT,
    ]);
}

function itCreateUrl(): string
{
    return route('it.users.store');
}

function validITAccountData(string $email = 'new-account@example.test', string $role = 'user'): array
{
    return [
        'name' => 'New Account',
        'email' => $email,
        'role' => $role,
        'password' => 'Strong-account-password-2026!',
        'password_confirmation' => 'Strong-account-password-2026!',
    ];
}

it('restricts IT routes by role and keeps IT out of the admin area', function (): void {
    $it = createITAccount();
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->get(route('it.dashboard'))->assertRedirect(route('login'));
    $this->actingAs($admin)->get(route('it.dashboard'))->assertForbidden();
    $this->actingAs($user)->get(route('it.dashboard'))->assertForbidden();
    $this->actingAs($it)->get(route('it.dashboard'))->assertOk()->assertViewIs('it.dashboard');
    $this->actingAs($it)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
});

it('redirects authenticated accounts and users logging in to their role dashboard', function (): void {
    $it = User::factory()->create(['role' => User::ROLE_IT, 'password' => Hash::make('long test password')]);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'password' => Hash::make('long test password')]);
    $user = User::factory()->create(['role' => User::ROLE_USER, 'password' => Hash::make('long test password')]);

    $this->actingAs($it)->get(route('login'))->assertRedirect(route('it.dashboard', absolute: false));
    auth()->logout();
    $this->actingAs($admin)->get(route('login'))->assertRedirect(route('admin.dashboard', absolute: false));
    auth()->logout();
    $this->withSession(['locale' => 'en'])->actingAs($user)->get(route('login'))->assertRedirect('/en');

    auth()->logout();
    $this->post(route('login'), ['email' => $it->email, 'password' => 'long test password'])
        ->assertRedirect(route('it.dashboard', absolute: false));
});

it('lists accounts with search filtering and pagination', function (): void {
    $it = createITAccount();

    for ($index = 1; $index <= 17; $index++) {
        User::factory()->create([
            'name' => 'Searchable Account '.$index,
            'email' => 'searchable-'.$index.'@example.test',
        ]);
    }

    $this->actingAs($it)
        ->get(route('it.users.index', ['q' => 'Searchable Account', 'role' => User::ROLE_USER, 'page' => 2]))
        ->assertOk()
        ->assertViewHas('users', fn ($users): bool => $users->count() === 2 && $users->total() === 17)
        ->assertSee('searchable-2@example.test');
});

it('creates User Admin and IT accounts with a chosen hashed password and sends no email', function (string $role): void {
    Notification::fake();
    $it = createITAccount();

    $this->actingAs($it)
        ->post(itCreateUrl(), validITAccountData('created-'.$role.'@example.test', $role))
        ->assertRedirect(route('it.users.index'))
        ->assertSessionHas('status', __('it.status.created'));

    $created = User::query()->where('email', 'created-'.$role.'@example.test')->firstOrFail();

    expect($created->role)->toBe($role)
        ->and(Hash::check('Strong-account-password-2026!', $created->password))->toBeTrue()
        ->and($created->password)->toStartWith('$2y$')
        ->and(strlen($created->password))->toBeGreaterThan(50);

    Notification::assertNothingSent();
    $log = ITAccountAuditLog::query()->where('target_user_id', $created->id)->firstOrFail();
    expect($log->action)->toBe('account.created')
        ->and($log->new_values)->toBe(['name' => 'New Account', 'email' => 'created-'.$role.'@example.test', 'role' => $role])
        ->and(json_encode($log->new_values))->not->toContain('password');
})->with([User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_IT]);

it('applies the role-specific minimum password length when IT creates accounts', function (string $role, string $password, bool $isAccepted): void {
    Notification::fake();
    $it = createITAccount();
    $data = validITAccountData('policy-'.$role.'-'.strlen($password).'@example.test', $role);
    $data['password'] = $password;
    $data['password_confirmation'] = $password;

    $response = $this->actingAs($it)->post(itCreateUrl(), $data);

    if ($isAccepted) {
        $response->assertRedirect(route('it.users.index'));
        $created = User::query()->where('email', $data['email'])->firstOrFail();
        expect(Hash::check($password, $created->password))->toBeTrue();
    } else {
        $response->assertSessionHasErrors('password');
        expect(User::query()->where('email', $data['email'])->exists())->toBeFalse();
    }

    Notification::assertNothingSent();
})->with([
    [User::ROLE_USER, 'User1234', true],
    [User::ROLE_ADMIN, 'Admin123', true],
    [User::ROLE_IT, 'ITpass08', false],
    [User::ROLE_IT, 'ITpass123456', true],
    [User::ROLE_USER, 'User123', false],
    [User::ROLE_ADMIN, 'Admin12', false],
    [User::ROLE_IT, 'ITpass12345', false],
]);

it('rejects duplicate invalid email and unsupported role values', function (): void {
    Notification::fake();
    $it = createITAccount();

    $this->actingAs($it)->from(route('it.users.create'))
        ->post(itCreateUrl(), validITAccountData($it->email))
        ->assertSessionHasErrors('email');

    $this->from(route('it.users.create'))
        ->post(itCreateUrl(), validITAccountData('bad-email'))
        ->assertSessionHasErrors('email');

    $this->from(route('it.users.create'))
        ->post(itCreateUrl(), validITAccountData('role-test@example.test', 'superadmin'))
        ->assertSessionHasErrors('role');

    expect(User::query()->where('email', 'role-test@example.test')->exists())->toBeFalse();
});

it('shows the selected account role password policy on IT create and edit forms', function (): void {
    $it = createITAccount();
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($it)->get(route('it.users.create'))
        ->assertOk()
        ->assertSee(__('it.password_policy_choose_role'))
        ->assertSee('addEventListener(\'change\', updateAccountPasswordPolicy)', false);

    $this->get(route('it.users.edit', $user))
        ->assertOk()
        ->assertSee('minlength="8"', false)
        ->assertSee(__('it.password_policy_user'));

    $targetIT = User::factory()->create(['role' => User::ROLE_IT]);
    $this->get(route('it.users.edit', $targetIT))
        ->assertOk()
        ->assertSee('minlength="12"', false)
        ->assertSee(__('it.password_policy_it'));
});

it('requires a confirmed password of at least sixteen characters when creating accounts', function (): void {
    $it = createITAccount();
    $base = validITAccountData('password-validation@example.test');

    $this->actingAs($it)->from(route('it.users.create'))
        ->post(itCreateUrl(), [...$base, 'password_confirmation' => 'different password value'])
        ->assertSessionHasErrors('password');

    $this->from(route('it.users.create'))
        ->post(itCreateUrl(), [...$base, 'password' => 'short', 'password_confirmation' => 'short'])
        ->assertSessionHasErrors('password');

    expect(User::query()->where('email', 'password-validation@example.test')->exists())->toBeFalse();
});

it('updates account details and logs safe changed values including role changes', function (): void {
    $it = createITAccount();
    $target = User::factory()->create([
        'name' => 'Before Name',
        'email' => 'before@example.test',
        'role' => User::ROLE_USER,
    ]);
    $existingVerificationTimestamp = $target->email_verified_at;

    $this->actingAs($it)->put(route('it.users.update', $target), [
        'name' => 'After Name',
        'email' => 'after@example.test',
        'role' => User::ROLE_ADMIN,
    ])->assertRedirect(route('it.users.index'));

    $target->refresh();
    expect($target->name)->toBe('After Name')
        ->and($target->email)->toBe('after@example.test')
        ->and($target->role)->toBe(User::ROLE_ADMIN)
        ->and($target->email_verified_at)->toEqual($existingVerificationTimestamp);

    $accountLog = ITAccountAuditLog::query()->where('action', 'account.updated')->firstOrFail();
    $roleLog = ITAccountAuditLog::query()->where('action', 'role.changed')->firstOrFail();
    expect($accountLog->old_values)->toBe(['name' => 'Before Name', 'email' => 'before@example.test', 'role' => User::ROLE_USER])
        ->and($accountLog->new_values)->toBe(['name' => 'After Name', 'email' => 'after@example.test', 'role' => User::ROLE_ADMIN])
        ->and($roleLog->old_values)->toBe(['role' => User::ROLE_USER])
        ->and($roleLog->new_values)->toBe(['role' => User::ROLE_ADMIN]);
});

it('allows optional password changes, keeps blank passwords and revokes database sessions safely', function (): void {
    $it = createITAccount();
    $target = User::factory()->create([
        'email' => 'password-target@example.test',
        'password' => 'Existing-strong-password-2026!',
    ]);
    $oldHash = $target->password;
    $oldRememberToken = $target->remember_token;

    $this->actingAs($it)->put(route('it.users.update', $target), [
        'name' => $target->name,
        'email' => $target->email,
        'role' => User::ROLE_USER,
        'password' => '',
        'password_confirmation' => '',
    ])->assertRedirect(route('it.users.index'));
    expect($target->fresh()->password)->toBe($oldHash);

    config()->set('session.driver', 'database');
    DB::table('sessions')->insert([
        'id' => 'it-password-change-target-session',
        'user_id' => $target->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test Browser',
        'payload' => 'session-payload',
        'last_activity' => now()->timestamp,
    ]);

    $newPassword = 'Updated-strong-password-2026!';
    $this->put(route('it.users.update', $target), [
        'name' => $target->name,
        'email' => $target->email,
        'role' => User::ROLE_USER,
        'password' => $newPassword,
        'password_confirmation' => $newPassword,
    ])->assertRedirect(route('it.users.index'));

    $target->refresh();
    expect(Hash::check($newPassword, $target->password))->toBeTrue()
        ->and($target->password)->not->toBe($oldHash)
        ->and($target->remember_token)->not->toBe($oldRememberToken);

    $this->assertDatabaseMissing('sessions', ['id' => 'it-password-change-target-session']);
    $passwordAudit = ITAccountAuditLog::query()->where('action', 'account.password_changed')->firstOrFail();
    expect($passwordAudit->old_values)->toBeNull()
        ->and($passwordAudit->new_values)->toBeNull()
        ->and(json_encode([$passwordAudit->old_values, $passwordAudit->new_values]))
        ->not->toContain($newPassword)
        ->not->toContain($target->password);
});

it('validates an edited password against the validated new role', function (): void {
    $it = createITAccount();
    $target = User::factory()->create([
        'email' => 'promoted-account@example.test',
        'role' => User::ROLE_USER,
    ]);
    $data = [
        'name' => $target->name,
        'email' => $target->email,
        'role' => User::ROLE_IT,
        'password' => 'ITpass12345',
        'password_confirmation' => 'ITpass12345',
    ];

    $this->actingAs($it)->from(route('it.users.edit', $target))
        ->put(route('it.users.update', $target), $data)
        ->assertSessionHasErrors('password');
    expect($target->fresh()->role)->toBe(User::ROLE_USER);

    $data['password'] = 'ITpass123456';
    $data['password_confirmation'] = 'ITpass123456';
    $this->put(route('it.users.update', $target), $data)
        ->assertRedirect(route('it.users.index'));
    expect($target->fresh()->role)->toBe(User::ROLE_IT)
        ->and(Hash::check('ITpass123456', $target->fresh()->password))->toBeTrue();
});

it('ends the current IT session after its password is changed', function (): void {
    $it = createITAccount();
    $newPassword = 'IT-self-password-change-2026!';

    $this->actingAs($it)->put(route('it.users.update', $it), [
        'name' => $it->name,
        'email' => $it->email,
        'role' => User::ROLE_IT,
        'password' => $newPassword,
        'password_confirmation' => $newPassword,
    ])->assertRedirect(route('login'));

    $this->assertGuest();
    expect(Hash::check($newPassword, $it->fresh()->password))->toBeTrue();
});

it('prevents self role downgrade and protects the last IT account', function (): void {
    $it = createITAccount();

    $this->actingAs($it)->from(route('it.users.edit', $it))
        ->put(route('it.users.update', $it), ['name' => $it->name, 'email' => $it->email, 'role' => User::ROLE_ADMIN])
        ->assertRedirect(route('it.users.edit', $it))
        ->assertSessionHasErrors('role');

    $this->from(route('it.users.edit', $it))
        ->put(route('it.users.update', $it), ['name' => $it->name, 'email' => $it->email, 'role' => User::ROLE_USER])
        ->assertSessionHasErrors('role');

    $this->from(route('it.users.index'))->delete(route('it.users.destroy', $it))->assertSessionHasErrors('delete');
    expect(User::query()->where('role', User::ROLE_IT)->count())->toBe(1);
});

it('allows managing another IT account while at least one IT account remains', function (): void {
    $actor = createITAccount();
    $target = User::factory()->create(['role' => User::ROLE_IT]);

    $this->actingAs($actor)
        ->put(route('it.users.update', $target), ['name' => $target->name, 'email' => $target->email, 'role' => User::ROLE_ADMIN])
        ->assertRedirect(route('it.users.index'));

    $target->refresh();
    expect($target->role)->toBe(User::ROLE_ADMIN)
        ->and(User::query()->where('role', User::ROLE_IT)->count())->toBe(1);

    $anotherIT = User::factory()->create(['role' => User::ROLE_IT]);
    $this->delete(route('it.users.destroy', $anotherIT))->assertRedirect(route('it.users.index'));
    expect(User::query()->where('role', User::ROLE_IT)->count())->toBe(1);
});

it('deletes another account and preserves a deletion audit record without sensitive fields', function (): void {
    $it = createITAccount();
    $target = User::factory()->create([
        'name' => 'Delete Target',
        'email' => 'delete-target@example.test',
        'password' => 'highly confidential plaintext',
    ]);
    $targetId = $target->id;

    $this->actingAs($it)->delete(route('it.users.destroy', $target))->assertRedirect(route('it.users.index'));

    $this->assertDatabaseMissing('users', ['id' => $targetId]);
    $log = ITAccountAuditLog::query()->where('target_user_id', $targetId)->firstOrFail();
    expect($log->action)->toBe('account.deleted')
        ->and($log->old_values)->toBe(['name' => 'Delete Target', 'email' => 'delete-target@example.test', 'role' => User::ROLE_USER])
        ->and(json_encode($log->old_values))->not->toContain('password')
        ->and(json_encode($log->old_values))->not->toContain($target->password);
});

it('keeps audit log access read only and restricts logs to IT accounts', function (): void {
    $it = createITAccount();
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $user = User::factory()->create(['role' => User::ROLE_USER]);

    $this->get(route('it.audit-logs.index'))->assertRedirect(route('login'));
    $this->actingAs($admin)->get(route('it.audit-logs.index'))->assertForbidden();
    $this->actingAs($user)->get(route('it.audit-logs.index'))->assertForbidden();
    $this->actingAs($it)->get(route('it.audit-logs.index'))->assertOk();

    expect(Route::has('it.audit-logs.update'))->toBeFalse()
        ->and(Route::has('it.audit-logs.destroy'))->toBeFalse();
});

it('filters audit logs and supports pagination', function (): void {
    $it = createITAccount();

    for ($index = 1; $index <= 23; $index++) {
        ITAccountAuditLog::query()->create([
            'actor_user_id' => $it->id,
            'actor_name' => $it->name,
            'actor_email' => $it->email,
            'target_user_id' => $index,
            'target_name' => 'Audit Target '.$index,
            'target_email' => 'audit-'.$index.'@example.test',
            'action' => $index === 23 ? 'role.changed' : 'account.updated',
            'old_values' => ['name' => 'Old '.$index],
            'new_values' => ['name' => 'New '.$index],
        ]);
    }

    $this->actingAs($it)
        ->get(route('it.audit-logs.index', ['q' => 'Audit Target 23', 'action' => 'role.changed']))
        ->assertOk()
        ->assertViewHas('logs', fn ($logs): bool => $logs->total() === 1)
        ->assertSee('Audit Target 23');

    $this->get(route('it.audit-logs.index', ['page' => 2]))
        ->assertOk()
        ->assertViewHas('logs', fn ($logs): bool => $logs->currentPage() === 2 && $logs->count() === 3);
});

it('keeps public registration as user role, logs in immediately and sends no email', function (): void {
    Notification::fake();
    $this->post(route('register'), [
        'name' => 'Public Account',
        'email' => 'public-account@example.test',
        'password' => 'a sufficiently long password',
        'password_confirmation' => 'a sufficiently long password',
        'terms' => 'yes',
    ])->assertRedirect('/id');

    $registered = User::query()->where('email', 'public-account@example.test')->firstOrFail();
    expect($registered->role)->toBe(User::ROLE_USER)
        ->and(Hash::check('a sufficiently long password', $registered->password))->toBeTrue();
    $this->assertAuthenticatedAs($registered);
    Notification::assertNothingSent();

    auth()->logout();
    $legacyAccount = User::factory()->create([
        'email' => 'unverified-login@example.test',
        'email_verified_at' => null,
        'password' => Hash::make('correct test password'),
    ]);

    $this->post(route('login'), ['email' => $legacyAccount->email, 'password' => 'correct test password'])
        ->assertRedirect('/id');
    $this->assertAuthenticatedAs($legacyAccount);
});

it('removes all email verification routes while retaining reset password routes', function (): void {
    expect(Route::has('verification.notice'))->toBeFalse()
        ->and(Route::has('verification.verify'))->toBeFalse()
        ->and(Route::has('verification.send'))->toBeFalse()
        ->and(Route::has('password.request'))->toBeTrue()
        ->and(Route::has('password.reset'))->toBeTrue()
        ->and(Route::has('password.email'))->toBeTrue()
        ->and(Route::has('password.store'))->toBeTrue();

    $this->get('/verify-email')->assertNotFound();
    $this->post('/email/verification-notification')->assertNotFound();
});

it('bootstraps only with valid explicit configuration and leaves existing accounts unchanged', function (): void {
    config()->set('services.it_account.email', null);
    config()->set('services.it_account.password', null);
    expect(Artisan::call('it:bootstrap'))->toBe(1);
    $this->assertDatabaseCount('users', 0);

    config()->set('services.it_account.email', 'initial-it@example.test');
    config()->set('services.it_account.password', 'ITpass123456');
    expect(Artisan::call('it:bootstrap'))->toBe(0);
    $it = User::query()->where('email', 'initial-it@example.test')->firstOrFail();
    expect($it->role)->toBe(User::ROLE_IT)
        ->and(Hash::check('ITpass123456', $it->password))->toBeTrue();

    $existingHash = $it->password;
    config()->set('services.it_account.email', 'replacement@example.test');
    config()->set('services.it_account.password', 'a different secure password');
    expect(Artisan::call('it:bootstrap'))->toBe(0);
    $this->assertDatabaseMissing('users', ['email' => 'replacement@example.test']);
    expect($it->fresh()->password)->toBe($existingHash);
});

it('rejects IT bootstrap passwords shorter than twelve characters', function (): void {
    config()->set('services.it_account.email', 'short-password@example.test');
    config()->set('services.it_account.password', 'ITpass12345');

    expect(Artisan::call('it:bootstrap'))->toBe(1);
    $this->assertDatabaseCount('users', 0);
});
