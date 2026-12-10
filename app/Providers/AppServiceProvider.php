<?php

namespace App\Providers;

use App\Cart\SessionCart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.storefront-layout', function ($view): void {
            $view->with('cartCount', app(SessionCart::class)->count());
        });
    }
}
