<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Core\Ports\DrivingPorts\ProductServiceInterface;
use App\Core\UseCases\CreateProductUseCase;
use App\Core\Ports\DrivenPorts\ProductRepositoryInterface;
use App\Adapters\Secondary\Eloquent\ProductRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         // bind adapter to port
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        $this->app->bind(
            ProductServiceInterface::class,
            CreateProductUseCase::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
