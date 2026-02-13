<?php

namespace TheAbhishekIN\FilamentCalendar\Widgets;

use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Widgets\Widget;
use Illuminate\Contracts\Support\Htmlable;

abstract class CalendarWidget extends Widget implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public ?string $dateClickDate = null;

    protected string $view = 'filament-calendar::widgets.calendar-widget';

    /**
     * Column span for the widget. Use 'full' or 1–12. Config default: config('filament-calendar.column_span').
     */
    protected int|string|array $columnSpan = 'full';

    /**
     * Default calendar view: 'dayGridMonth', 'timeGridWeek', or 'timeGridDay'.
     * Falls back to config('filament-calendar.default_view') when null.
     */
    protected ?string $defaultView = null;

    /**
     * First day of the week: 0 = Sunday, 1 = Monday.
     * Falls back to config('filament-calendar.first_day_of_week') when null.
     */
    protected ?int $firstDayOfWeek = null;

    /**
     * Earliest hour shown in time-grid views.
     * Falls back to config('filament-calendar.day_start_time') when null.
     */
    protected ?string $dayStartTime = null;

    /**
     * Latest hour shown in time-grid views.
     * Falls back to config('filament-calendar.day_end_time') when null.
     */
    protected ?string $dayEndTime = null;

    /**
     * Locale for date formatting.
     * Falls back to config('filament-calendar.locale') when null.
     */
    protected ?string $locale = null;

    /**
     * Return events for the given date range.
     *
     * Each event should be an array with:
     * - id: string|int (required)
     * - title: string (required)
     * - start: string 'Y-m-d' or 'Y-m-d H:i' (required)
     * - end: string 'Y-m-d' or 'Y-m-d H:i' (optional)
     * - color: string — hex color or named: primary, success, warning, danger, info, gray (optional)
     * - url: string (optional, navigates on click)
     * - draggable: bool (optional, default true) — whether the event can be dragged to another date/time
     *
     * @return array<int, array<string, mixed>>
     */
    abstract protected function getEvents(string $start, string $end): array;

    /**
     * Return the names of Filament actions shown when a date cell is clicked.
     * Override to return custom action names (e.g. ['createAppointment', 'createEvent']).
     * Each name must correspond to a method {name}Action() that returns an Action.
     *
     * @return array<int, string>
     */
    protected function getDateClickModalActionNames(): array
    {
        return ['handleDateClick'];
    }

    public function handleDateClickAction(): Action
    {
        return Action::make('handleDateClick')
            ->label('Create')
            ->action(fn () => $this->onDateClick($this->dateClickDate ?? ''));
    }

    /**
     * Handle when an event is clicked. Override to add behavior.
     */
    protected function onEventClick(string $eventId): void
    {
        //
    }

    /**
     * Handle when a date cell is clicked. Override to add behavior.
     */
    protected function onDateClick(string $date): void
    {
        //
    }

    /**
     * Handle when a draggable event is dropped to a new date/time. Override to persist the change.
     */
    protected function onEventDrop(string $eventId, string $newStart, string $newEnd): void
    {
        //
    }

    /**
     * Return the widget heading shown above the calendar.
     */
    public function getHeading(): string|Htmlable|null
    {
        return null;
    }

    /**
     * Return the schema for filter form components in the widget header.
     * Override to add filters (e.g. staff, service, status). Use statePath('filters').
     */
    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    /**
     * Return events for a single date (for modal display).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEventsForDate(string $date): array
    {
        return $this->loadEvents($date, $date);
    }

    /**
     * Called by Alpine.js to fetch events for a date range.
     *
     * @return array<int, array<string, mixed>>
     */
    public function loadEvents(string $start, string $end): array
    {
        $events = $this->getEvents($start, $end);

        return array_map(function (array $event): array {
            $event['color'] = $this->resolveColor($event['color'] ?? 'primary');
            $event['draggable'] = $event['draggable'] ?? true;

            if (isset($event['start']) && strlen($event['start']) > 10) {
                $event['time'] = substr($event['start'], 11, 5);
            }

            if (isset($event['end']) && strlen($event['end']) > 10) {
                $event['endTime'] = substr($event['end'], 11, 5);
            }

            return $event;
        }, $events);
    }

    /**
     * Livewire action: event clicked.
     */
    public function handleEventClick(string $eventId): void
    {
        $this->onEventClick($eventId);
    }

    /**
     * Livewire action: date cell clicked.
     */
    public function handleDateClick(string $date): void
    {
        $this->onDateClick($date);
    }

    /**
     * Livewire action: event dropped to new date/time.
     */
    public function handleEventDrop(string $eventId, string $newStart, string $newEnd): void
    {
        $this->onEventDrop($eventId, $newStart, $newEnd);
    }

    public function openDateClickModal(string $date): void
    {
        $this->dateClickDate = $date;
        $this->dispatch('open-modal', id: 'calendar-date-click-modal');
    }

    public function persistView(string $view): void
    {
        if (! config('filament-calendar.persist_view', true)) {
            return;
        }
        $key = config('filament-calendar.view_storage_key', 'filament-calendar-view');
        $valid = in_array($view, ['dayGridMonth', 'timeGridWeek', 'timeGridDay'], true);
        if ($valid) {
            session()->put($key, $view);
        }
    }

    public function getColumnSpan(): int|string|array
    {
        if ($this->columnSpan === 'full') {
            return config('filament-calendar.column_span', 'full');
        }

        return $this->columnSpan;
    }

    /**
     * Resolve a named color to a hex value.
     */
    protected function resolveColor(string $color): string
    {
        $colors = config('filament-calendar.colors', []);

        return $colors[$color] ?? $color;
    }

    /**
     * Build the initial configuration passed to the Alpine.js component.
     *
     * @return array<string, mixed>
     */
    public function getCalendarConfig(): array
    {
        $today = Carbon::today();

        $start = $today->copy()->startOfMonth()->subDays(7);
        $end = $today->copy()->endOfMonth()->addDays(14);

        $defaultView = $this->defaultView ?? config('filament-calendar.default_view', 'dayGridMonth');
        $initialView = $defaultView;
        if (config('filament-calendar.persist_view', true)) {
            $key = config('filament-calendar.view_storage_key', 'filament-calendar-view');
            $stored = session()->get($key);
            if ($stored && in_array($stored, ['dayGridMonth', 'timeGridWeek', 'timeGridDay'], true)) {
                $initialView = $stored;
            }
        }

        return [
            'initialDate' => $today->format('Y-m-d'),
            'initialView' => $initialView,
            'events' => $this->loadEvents($start->format('Y-m-d'), $end->format('Y-m-d')),
            'firstDayOfWeek' => $this->firstDayOfWeek ?? config('filament-calendar.first_day_of_week', 1),
            'dayStartTime' => $this->dayStartTime ?? config('filament-calendar.day_start_time', '08:00'),
            'dayEndTime' => $this->dayEndTime ?? config('filament-calendar.day_end_time', '20:00'),
            'locale' => $this->locale ?? config('filament-calendar.locale', 'en'),
            'persistView' => config('filament-calendar.persist_view', true),
        ];
    }
}
