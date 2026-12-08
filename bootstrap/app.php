<?php

use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Middleware\EnsureIsIT;
use App\Http\Middleware\Localization;
use App\Http\Middleware\TraceCustomerReviewSubmission;
use App\Services\RoleLandingPage;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Import middleware localization

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(TraceCustomerReviewSubmission::class);
        // Tambahkan middleware localization ke grup 'web'
        $middleware->web(append: [
            Localization::class,
        ]);

        // Alias middleware jika diperlukan
        $middleware->alias([
            'admin' => EnsureIsAdmin::class,
            'it' => EnsureIsIT::class,
        ]);

        $middleware->redirectUsersTo(fn (Request $request): string => app(RoleLandingPage::class)->for($request->user(), $request));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
