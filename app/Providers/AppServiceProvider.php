<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        // Prevent errors during migrations if the table doesn't exist yet
        if (Schema::hasTable('settings')) {
            
            // Share settings with ALL views (Home, About, Projects, etc.)
            View::composer('*', function ($view) {
                // This fetches settings as a simple Key => Value pair
                // Example: ['site_name' => 'Karabati Care', 'hero_heading' => '...']
                $view->with('site_settings', Setting::pluck('value', 'key')->all());
            });
            
        }
    }
}