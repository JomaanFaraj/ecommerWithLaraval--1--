<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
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
        View::composer('components.customer-layout', function ($view) {
            $user = Auth::user();

            $view->with(
                'cartCount',
                $user ? app(CartService::class)->itemsCount($user) : 0
            );
        });
    }
}
