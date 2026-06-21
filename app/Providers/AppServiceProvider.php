<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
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
        if ($this->app->runningInConsole()) {
            return;
        }

        $request = request();
        $locale = config('app.locale');

        if ($request->hasSession()) {
            $locale = $request->session()->get('locale', $request->cookie('locale', $locale));
        } else {
            $locale = $request->cookie('locale', $locale);
        }

        if (! in_array($locale, ['ar', 'fr'], true)) {
            $locale = 'ar';
        }

        App::setLocale($locale);
    }
}
