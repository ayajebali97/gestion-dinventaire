<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.saas', function ($view) {
            if (auth()->check()) {
                $view->with([
                    'inventoryLowStockCount' => Product::lowStockCount(),
                    'inventoryOutOfStockCount' => Product::outOfStockCount(),
                ]);
            }
        });
    }
}
