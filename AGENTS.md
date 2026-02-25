# AGENTS.md

## Cursor Cloud specific instructions

### Project overview

This is a **Composer library package** (`theabhishekin/filament-calendar`) — a calendar widget for Filament v5 admin panels. It is **not** a standalone application; it requires a host Laravel + Filament 5 app to run and test.

### Running / testing the package

Since this is a library, you must create a host Laravel application to exercise it:

1. Create a Laravel project (e.g. in `/tmp/test-app`): `composer create-project laravel/laravel /tmp/test-app`
2. Add a path repository pointing to `/workspace` in the host app's `composer.json`
3. `composer require filament/filament:"^5.0" theabhishekin/filament-calendar:@dev` inside the host app
4. Run `php artisan filament:install --panels --no-interaction`
5. Create a Filament admin user via Tinker
6. Create a concrete widget extending `CalendarWidget` in `app/Filament/Widgets/` (the abstract class has nullable typed properties; child classes must match, e.g. `protected ?string $defaultView = 'dayGridMonth'`)
7. Serve with `php artisan serve --host=0.0.0.0 --port=8000` and visit `/admin`

### Gotchas

- **Nullable property types**: The parent `CalendarWidget` declares properties like `$defaultView`, `$dayStartTime`, `$dayEndTime`, `$firstDayOfWeek`, and `$locale` as nullable (`?string`, `?int`). Child classes must use the same nullable type — e.g. `protected ?string $defaultView = 'dayGridMonth'`, not `protected string $defaultView`.
- **No built-in tests**: The package has no `tests/` directory, PHPUnit, or Pest configuration. Linting is done via `pint --test` from a host app, and syntax checking via `php -l`.
- **SQLite works fine**: The host app defaults to SQLite — no external database server required.

### Linting

Run from the host app directory (or any project with Pint installed):

```bash
./vendor/bin/pint --test /workspace/src
```

Or validate PHP syntax directly:

```bash
php -l src/Widgets/CalendarWidget.php
```
