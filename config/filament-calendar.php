<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default view
    |--------------------------------------------------------------------------
    |
    | The initial calendar view when the widget loads. Can be overridden per
    | widget via the $defaultView property.
    |
    | Options: 'dayGridMonth', 'timeGridWeek', 'timeGridDay'
    |
    */
    'default_view' => 'dayGridMonth',

    /*
    |--------------------------------------------------------------------------
    | First day of week
    |--------------------------------------------------------------------------
    |
    | 0 = Sunday, 1 = Monday. Can be overridden per widget via $firstDayOfWeek.
    |
    */
    'first_day_of_week' => 1,

    /*
    |--------------------------------------------------------------------------
    | Day boundaries (time-grid views)
    |--------------------------------------------------------------------------
    |
    | Earliest and latest hour shown in week/day time-grid views.
    | Can be overridden per widget via $dayStartTime and $dayEndTime.
    |
    */
    'day_start_time' => '08:00',
    'day_end_time' => '20:00',

    /*
    |--------------------------------------------------------------------------
    | Locale
    |--------------------------------------------------------------------------
    |
    | Locale for date formatting in the calendar. Can be overridden per
    | widget via the $locale property.
    |
    */
    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Column span
    |--------------------------------------------------------------------------
    |
    | Default column span for the calendar widget. Use 'full' for full width.
    | Can be overridden per widget via the $columnSpan property.
    |
    */
    'column_span' => 'full',

    /*
    |--------------------------------------------------------------------------
    | View state persistence
    |--------------------------------------------------------------------------
    |
    | When enabled, the last selected view (Month/Week/Day) is stored in
    | the session and restored on the next request.
    |
    */
    'persist_view' => true,

    /*
    |--------------------------------------------------------------------------
    | View session key
    |--------------------------------------------------------------------------
    |
    | The session key used to persist the calendar view when persist_view
    | is enabled. Change this if you have multiple calendar widgets that
    | should maintain separate view states.
    |
    */
    'view_storage_key' => 'filament-calendar-view',

    /*
    |--------------------------------------------------------------------------
    | Named colors
    |--------------------------------------------------------------------------
    |
    | Hex values for named event colors (primary, success, warning, etc.).
    | Events can use these names in their 'color' field.
    |
    */
    'colors' => [
        'primary' => '#6366f1',
        'success' => '#22c55e',
        'warning' => '#f59e0b',
        'danger' => '#ef4444',
        'info' => '#3b82f6',
        'gray' => '#6b7280',
    ],

];
