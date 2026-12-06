<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
   public function register(): void
{
    $this->app->bind(\App\Contracts\ProductRepositoryInterface::class, \App\Repositories\EloquentProductRepository::class);
    $this->app->bind(\App\Contracts\OrderRepositoryInterface::class, \App\Repositories\EloquentOrderRepository::class);
    $this->app->bind(\App\Contracts\DiscountPolicy::class, \App\Discounts\BulkDiscount::class);
}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
