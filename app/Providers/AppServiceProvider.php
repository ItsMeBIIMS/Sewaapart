<?php

namespace App\Providers;

use App\Models\ContactSetting;
use Illuminate\Support\Facades\Schema;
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
        View::composer(['layouts.app', 'layouts.admin', 'admin.settings.contact'], function ($view) {
            if (Schema::hasTable('contact_settings')) {
                $view->with('contactSetting', ContactSetting::getSettings());
            }
        });
    }
}
