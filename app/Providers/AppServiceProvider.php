<?php

namespace App\Providers;

use App\Support\SiteSettings;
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
        SiteSettings::apply();

        View::composer(['layouts.app', 'partials.header', 'partials.footer', 'partials.analytics', 'partials.schema-organization', 'partials.whatsapp-fab'], function ($view) {
            $view->with('site', SiteSettings::all());
        });
    }
}
