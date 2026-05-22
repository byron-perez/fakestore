<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Cart\Application\Ports\CartRepositoryPort;
use Src\Cart\Infrastructure\Adapters\Rest\RestCartRepository;
use Src\Product\Application\Ports\ProductRepositoryPort;
use Src\Product\Infrastructure\Adapters\Rest\RestProductRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Binding de puertos a adaptadores (hexagonal wiring)
        $this->app->bind(ProductRepositoryPort::class, RestProductRepository::class);
        $this->app->bind(CartRepositoryPort::class, RestCartRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
