<?php

namespace App\Providers;

use App\Interfaces\AuthModuleInterface;
use App\Modules\AuthModule;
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
        $this->app->bind(AuthModuleInterface::class, AuthModule::class);
    }
}
