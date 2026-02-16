<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ServicesProviderRepositories extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Repositories\Interfaces\CancionRepositoryInterface::class,
            \App\Repositories\Eloquent\CancionRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
