<?php

namespace App\Providers;

use App\Contracts\CustomerReviewMediaProcessor;
use App\Services\ReviewMediaProcessor;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CustomerReviewMediaProcessor::class, ReviewMediaProcessor::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
