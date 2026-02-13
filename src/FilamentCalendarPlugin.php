<?php

namespace TheAbhishekIN\FilamentCalendar;

use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentCalendarPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-calendar';
    }

    public function register(Panel $panel): void
    {
        //
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
