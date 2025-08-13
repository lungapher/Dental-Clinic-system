<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Inertia::share('brand', function() {
            $name = Setting::where('key','brand.name')->value('value') ?? 'Evolution Dental';
            $primary = Setting::where('key','brand.colors.primary')->value('value') ?? '#D50000';
            $secondary = Setting::where('key','brand.colors.secondary')->value('value') ?? '#000000';
            $accent = Setting::where('key','brand.colors.accent')->value('value') ?? '#EEEEEE';
            return compact('name','primary','secondary','accent');
        });
    }
}
