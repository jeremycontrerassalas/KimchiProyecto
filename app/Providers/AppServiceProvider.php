<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Application services are registered here when needed.
    }

    public function boot(): void
    {
        View::share('siteSettings', Cache::remember('kimchi.view_settings', 60, function () {
            if (! Schema::hasTable('settings')) {
                return null;
            }

            return Setting::query()->first();
        }));
    }
}
