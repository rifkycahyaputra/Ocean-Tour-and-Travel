<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders only the dedicated topbar on mobile and keeps the desktop navbar at large breakpoints', function (): void {
    $this->get(route('home', ['locale' => 'id']))
        ->assertOk()
        ->assertSee('class="hidden lg:block fixed top-0 inset-x-0 z-50 font-sans transition-all duration-500"', false)
        ->assertSee('class="lg:hidden fixed top-0 inset-x-0 z-50 mob-topbar"', false)
        ->assertSee('id="hero" class="relative h-screen flex items-end overflow-hidden"', false);
});
