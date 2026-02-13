<?php

namespace TheAbhishekIN\FilamentCalendar;

use Illuminate\Support\ServiceProvider;

class FilamentCalendarServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/filament-calendar.php', 'filament-calendar');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'filament-calendar');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/filament-calendar.php' => config_path('filament-calendar.php'),
            ], 'filament-calendar-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/filament-calendar'),
            ], 'filament-calendar-views');
        }
    }
}
