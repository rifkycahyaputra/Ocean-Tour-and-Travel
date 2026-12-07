<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

it('removes account management routes from the operational admin area', function (): void {
    expect(Route::has('admin.users.index'))->toBeFalse()
        ->and(Route::has('admin.users.update'))->toBeFalse()
        ->and(Route::has('admin.users.destroy'))->toBeFalse();

    $this->get('/admin/users')->assertNotFound();
});

it('keeps an administrator out of the IT dashboard and account management', function (): void {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)->get(route('it.dashboard'))->assertForbidden();
    $this->actingAs($admin)->get(route('it.users.index'))->assertForbidden();
    $this->actingAs($admin)->get(route('it.audit-logs.index'))->assertForbidden();
});

it('does not show account management links or account records on the admin dashboard', function (): void {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $account = User::factory()->create([
        'name' => 'Private Account Record',
        'email' => 'private-account@example.test',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertDontSee(route('it.users.index'), false)
        ->assertDontSee('/admin/users', false)
        ->assertDontSee($account->email);
});
