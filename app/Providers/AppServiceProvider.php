<?php

namespace App\Providers;

use App\Services\InventoryStockService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(InventoryStockService::class, function ($app) {
            return new InventoryStockService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
    setlocale(LC_TIME, 'id_ID.UTF-8'); // Set locale sistem
    Carbon::setLocale('id'); // Set locale untuk Carbon    }
}
}
