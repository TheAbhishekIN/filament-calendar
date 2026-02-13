@php
    $config = $this->getCalendarConfig();
    $filtersSchema = $this->getSchema('filtersForm');
    $hasFilters = $filtersSchema && count($filtersSchema->getComponents()) > 0;
@endphp

<x-filament-widgets::widget>
    <x-filament::section :heading="$this->getHeading()">
        @if($hasFilters)
            <div class="mb-4 rounded-lg border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-white/5">
                {!! $filtersSchema->toEmbeddedHtml() !!}
            </div>
        @endif
        <style>
            /* ── Base ── */
            .fc {
                position: relative;
                font-family: inherit;
                font-size: .875rem;
                --fc-border: #ddd;
                --fc-today-bg: #fcf8e3;
                --fc-slot-h: 3rem;
                --fc-page-bg: #fff;
                --fc-neutral-bg: #f8f8f8;
                --fc-text: #333;
                --fc-text-muted: #808080;
                --fc-primary: #2c3e50
            }

            .dark .fc {
                --fc-border: #374151;
                --fc-today-bg: rgba(59, 130, 246, .07);
                --fc-page-bg: #111827;
                --fc-neutral-bg: #1f2937;
                --fc-text: #e5e7eb;
                --fc-text-muted: #9ca3af;
                --fc-primary: #60a5fa
            }

            /* ── Toolbar ── */
            .fc-toolbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: .75em;
                flex-wrap: wrap;
                gap: .5em
            }

            .fc-toolbar-chunk {
                display: flex;
                align-items: center;
                gap: .4em
            }

            .fc-toolbar-title h2 {
                font-size: 1.2em;
                font-weight: 700;
                color: var(--fc-text);
                margin: 0;
                white-space: nowrap
            }

            /* ── Buttons ── */
            .fc-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: .4em .65em;
                font-size: .85em;
                font-weight: 400;
                font-family: inherit;
                line-height: 1.5;
                border: 1px solid var(--fc-border);
                background: var(--fc-page-bg);
                color: var(--fc-text);
                cursor: pointer;
                transition: background .15s;
                white-space: nowrap;
                text-transform: capitalize
            }

            .fc-button:hover {
                background: var(--fc-neutral-bg)
            }

            .fc-button:disabled {
                opacity: .65;
                cursor: default;
                pointer-events: none
            }

            .fc-button-active {
                background: var(--fc-primary) !important;
                color: #fff !important;
                border-color: var(--fc-primary) !important
            }

            .fc-button-group {
                display: inline-flex
            }

            .fc-button-group .fc-button {
                border-radius: 0;
                margin-left: -1px
            }

            .fc-button-group .fc-button:first-child {
                border-radius: .25em 0 0 .25em;
                margin-left: 0
            }

            .fc-button-group .fc-button:last-child {
                border-radius: 0 .25em .25em 0
            }

            .fc-today-button {
                border-radius: .25em
            }

            .fc-icon-chevron-left::before {
                content: '\2039';
                font-size: 1.5em;
                line-height: 1
            }

            .fc-icon-chevron-right::before {
                content: '\203A';
                font-size: 1.5em;
                line-height: 1
            }

            /* ── Day-Grid Month View ── */
            .fc-daygrid {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed
            }

            .fc-daygrid,
            .fc-daygrid th,
            .fc-daygrid td {
                border: 1px solid var(--fc-border)
            }

            .fc-col-header-cell {
                padding: .5em 0;
                text-align: center;
                font-weight: 400;
                font-size: .88em;
                color: var(--fc-text-muted);
                background: var(--fc-page-bg)
            }

            .fc-daygrid-day {
                vertical-align: top;
                min-height: 11em;
                cursor: pointer;
                background: var(--fc-page-bg);
                transition: background .1s
            }

            .fc-daygrid-day:hover {
                background: var(--fc-neutral-bg)
            }

            .fc-day-other {
                background: var(--fc-neutral-bg)
            }

            .fc-day-other .fc-daygrid-day-number {
                color: var(--fc-text-muted);
                opacity: .6
            }

            .fc-day-today {
                background: var(--fc-today-bg) !important
            }

            .fc-daygrid-day-top {
                display: flex;
                justify-content: flex-end;
                padding: .35em .45em .15em
            }

            .fc-daygrid-day-number {
                font-size: .85em;
                font-weight: 400;
                color: var(--fc-text)
            }

            .fc-day-today-number {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 1.6em;
                height: 1.6em;
                border-radius: 50%;
                background: #3788d8;
                color: #fff !important;
                font-weight: 700;
                font-size: .85em
            }

            .fc-daygrid-day-events {
                padding: 0 .3em .2em;
                display: flex;
                flex-direction: column;
                gap: 2px
            }

            .fc-daygrid-event {
                display: flex;
                align-items: center;
                gap: .2em;
                padding: 0 3px;
                border-radius: 3px;
                font-size: .75em;
                line-height: 1.6;
                color: #fff;
                cursor: pointer;
                overflow: hidden;
                white-space: nowrap;
                transition: opacity .15s
            }

            .fc-daygrid-event:hover {
                opacity: .85
            }

            .fc-daygrid-event.fc-event-draggable {
                cursor: grab
            }

            .fc-daygrid-event.fc-event-draggable:active {
                cursor: grabbing
            }

            .fc-drop-target.fc-drag-over {
                background: var(--fc-primary) !important;
                opacity: .15
            }

            .fc-daygrid-event .fc-event-time {
                font-weight: 700;
                flex-shrink: 0
            }

            .fc-daygrid-event .fc-event-title {
                overflow: hidden;
                text-overflow: ellipsis
            }

            .fc-daygrid-more {
                font-size: .75em;
                font-weight: 500;
                color: var(--fc-text-muted);
                padding: 0 3px;
                cursor: pointer
            }

            .fc-daygrid-more:hover {
                color: #3788d8
            }

            /* ── Time-Grid Header ── */
            .fc-timegrid-header {
                display: grid;
                border: 1px solid var(--fc-border);
                border-bottom: 0
            }

            .fc-timegrid-axis {
                background: var(--fc-page-bg);
                border-right: 1px solid var(--fc-border);
                min-width: 3.5rem
            }

            .fc-timegrid-col-header {
                display: flex;
                flex-direction: column;
                align-items: center;
                padding: .3em 0;
                border-right: 1px solid var(--fc-border);
                background: var(--fc-page-bg)
            }

            .fc-timegrid-col-header.fc-day-today {
                background: var(--fc-today-bg)
            }

            .fc-col-header-day {
                font-size: .7em;
                text-transform: uppercase;
                font-weight: 400;
                color: var(--fc-text-muted);
                letter-spacing: .03em
            }

            .fc-col-header-date {
                font-size: 1.1em;
                font-weight: 700;
                color: var(--fc-text);
                margin-top: 1px
            }

            /* ── Time-Grid Body ── */
            .fc-timegrid-body {
                overflow-y: auto;
                max-height: 720px;
                border: 1px solid var(--fc-border);
                border-top: 0;
                scrollbar-width: thin
            }

            .fc-timegrid-slots {
                display: grid;
                min-height: 100%
            }

            .fc-timegrid-axis-col {
                border-right: 1px solid var(--fc-border);
                min-width: 3.5rem;
                background: var(--fc-page-bg)
            }

            .fc-timegrid-slot-label {
                height: var(--fc-slot-h);
                display: flex;
                align-items: flex-start;
                justify-content: flex-end;
                padding: 0 .4em
            }

            .fc-timegrid-slot-label span {
                font-size: .7em;
                color: var(--fc-text-muted);
                position: relative;
                top: -.55em
            }

            .fc-timegrid-col {
                position: relative;
                border-right: 1px solid var(--fc-border);
                background: var(--fc-page-bg)
            }

            .fc-timegrid-col.fc-day-today {
                background: var(--fc-today-bg)
            }

            .fc-timegrid-col-bg {
                position: relative
            }

            .fc-timegrid-slot {
                height: var(--fc-slot-h);
                border-bottom: 1px solid var(--fc-border);
                box-sizing: border-box
            }

            .fc-timegrid-col-events {
                position: absolute;
                inset: 0;
                pointer-events: none
            }

            /* ── Time-Grid Events ── */
            .fc-timegrid-event {
                position: absolute;
                left: 0;
                right: 0;
                margin: 0 2px;
                border-radius: 3px;
                padding: 1px 4px;
                font-size: .72em;
                line-height: 1.4;
                color: #fff;
                overflow: hidden;
                cursor: pointer;
                pointer-events: auto;
                z-index: 1;
                border-left: 4px solid rgba(0, 0, 0, .2);
                transition: opacity .15s;
                box-shadow: 0 0 0 1px rgba(0, 0, 0, .07)
            }

            .fc-timegrid-event:hover {
                opacity: .88;
                z-index: 2
            }

            .fc-timegrid-event.fc-event-draggable {
                cursor: grab
            }

            .fc-timegrid-event.fc-event-draggable:active {
                cursor: grabbing
            }

            .fc-timegrid-col.fc-drag-over {
                background: rgba(99, 102, 241, .12) !important
            }

            .fc-timegrid-event .fc-event-time {
                font-weight: 700;
                font-size: .92em
            }

            .fc-timegrid-event .fc-event-title {
                font-weight: 600;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis
            }

            /* ── Now Indicator ── */
            .fc-now-indicator {
                position: absolute;
                left: 0;
                right: 0;
                z-index: 3;
                pointer-events: none
            }

            .fc-now-indicator-line {
                height: 2px;
                background: #e74c3c
            }

            .fc-now-indicator-dot {
                width: 12px;
                height: 12px;
                background: #e74c3c;
                border-radius: 50%;
                position: absolute;
                left: -6px;
                top: -5px
            }

            /* ── Loading ── */
            .fc-loading {
                position: absolute;
                inset: 0;
                background: rgba(255, 255, 255, .55);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10;
                border-radius: .5em
            }

            .dark .fc-loading {
                background: rgba(17, 24, 39, .55)
            }
        </style>

        <div x-data="filamentCalendar(@js($config))"
             x-on:calendar-filters-changed.window="_fetchEvents()"
             wire:ignore
             class="fc">
            {{-- FullCalendar-style Toolbar --}}
            <div class="fc-toolbar">
                <div class="fc-toolbar-chunk">
                    <div class="fc-button-group">
                        <button type="button" x-on:click="prev()" class="fc-button" aria-label="Previous">
                            <span class="fc-icon fc-icon-chevron-left"></span>
                        </button>
                        <button type="button" x-on:click="next()" class="fc-button" aria-label="Next">
                            <span class="fc-icon fc-icon-chevron-right"></span>
                        </button>
                    </div>
                    <button type="button" x-on:click="today()" class="fc-button fc-today-button"
                        :disabled="isToday">today</button>
                </div>
                <div class="fc-toolbar-chunk fc-toolbar-title">
                    <h2 x-text="title"></h2>
                </div>
                <div class="fc-toolbar-chunk">
                    <div class="fc-button-group">
                        <button type="button" x-on:click="changeView('dayGridMonth')" class="fc-button"
                            :class="{ 'fc-button-active': view === 'dayGridMonth' }">month</button>
                        <button type="button" x-on:click="changeView('timeGridWeek')" class="fc-button"
                            :class="{ 'fc-button-active': view === 'timeGridWeek' }">week</button>
                        <button type="button" x-on:click="changeView('timeGridDay')" class="fc-button"
                            :class="{ 'fc-button-active': view === 'timeGridDay' }">day</button>
                    </div>
                </div>
            </div>

            {{-- ============ DAY-GRID MONTH VIEW ============ --}}
            <div x-show="view === 'dayGridMonth'" class="fc-view">
                <table class="fc-daygrid">
                    <thead>
                        <tr>
                            <template x-for="d in dayHeaders" :key="d">
                                <th class="fc-col-header-cell" x-text="d"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(week, wi) in monthWeeks" :key="wi">
                            <tr>
                                <template x-for="day in week" :key="day.date">
                                    <td class="fc-daygrid-day fc-drop-target" :class="{
                                            'fc-day-other': !day.isCurrentMonth,
                                            'fc-day-today': day.isToday,
                                        }" x-on:click="openDateClickModal(day.date)"
                                        x-on:dragover.prevent="handleDragOver($event)"
                                        x-on:dragleave="handleDragLeave($event)"
                                        x-on:drop="handleDayDrop($event, day.date)">
                                        <div class="fc-daygrid-day-top">
                                            <span class="fc-daygrid-day-number"
                                                :class="{ 'fc-day-today-number': day.isToday }"
                                                x-text="day.number"></span>
                                        </div>
                                        <div class="fc-daygrid-day-events">
                                            <template x-for="event in getEventsForDate(day.date).slice(0, 3)"
                                                :key="event.id">
                                                <div class="fc-daygrid-event"
                                                    :class="{ 'fc-event-draggable': event.draggable !== false }"
                                                    :style="`background:${event.color};border-color:${event.color}`"
                                                    :draggable="event.draggable !== false"
                                                    x-on:click.stop="handleEventClick(event)"
                                                    x-on:dragstart="handleDragStart($event, event)"
                                                    :title="event.title">
                                                    <span class="fc-event-time" x-show="event.time"
                                                        x-text="event.time"></span>
                                                    <span class="fc-event-title" x-text="event.title"></span>
                                                </div>
                                            </template>
                                            <div x-show="getEventsForDate(day.date).length > 3" class="fc-daygrid-more"
                                                x-text="'+' + (getEventsForDate(day.date).length - 3) + ' more'"></div>
                                        </div>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- ============ TIME-GRID WEEK / DAY VIEW ============ --}}
            <div x-show="view === 'timeGridWeek' || view === 'timeGridDay'" class="fc-view">
                {{-- Column headers --}}
                <div class="fc-timegrid-header" :style="gridCols">
                    <div class="fc-timegrid-axis"></div>
                    <template x-for="day in gridDays" :key="day.date">
                        <div class="fc-col-header-cell fc-timegrid-col-header" :class="{ 'fc-day-today': day.isToday }">
                            <span class="fc-col-header-day" x-text="day.dayName"></span>
                            <span class="fc-col-header-date" :class="{ 'fc-day-today-number': day.isToday }"
                                x-text="day.number"></span>
                        </div>
                    </template>
                </div>

                {{-- Scrollable time body --}}
                <div class="fc-timegrid-body" x-ref="timeGridBody">
                    <div class="fc-timegrid-slots" :style="gridCols">
                        {{-- Time axis --}}
                        <div class="fc-timegrid-axis-col">
                            <template x-for="slot in timeSlots" :key="slot.hour">
                                <div class="fc-timegrid-slot-label">
                                    <span x-text="slot.label"></span>
                                </div>
                            </template>
                        </div>

                        {{-- Day columns --}}
                        <template x-for="day in gridDays" :key="'body-' + day.date">
                            <div class="fc-timegrid-col fc-drop-target" :class="{ 'fc-day-today': day.isToday }"
                                :data-date="day.date" x-on:dragover.prevent="handleTimeDragOver($event, day.date)"
                                x-on:dragleave="handleTimeDragLeave($event)"
                                x-on:drop="handleTimeDrop($event, day.date)">
                                {{-- Slot lines --}}
                                <div class="fc-timegrid-col-bg">
                                    <template x-for="slot in timeSlots" :key="'bg-' + day.date + '-' + slot.hour">
                                        <div class="fc-timegrid-slot"></div>
                                    </template>
                                </div>

                                {{-- Now indicator --}}
                                <div x-show="day.isToday && nowIndicatorTop !== null" class="fc-now-indicator"
                                    :style="`top:${nowIndicatorTop}px`">
                                    <div class="fc-now-indicator-dot"></div>
                                    <div class="fc-now-indicator-line"></div>
                                </div>

                                {{-- Events --}}
                                <div class="fc-timegrid-col-events">
                                    <template x-for="event in getEventsForDate(day.date)" :key="'ev-' + event.id">
                                        <div class="fc-timegrid-event"
                                            :class="{ 'fc-event-draggable': event.draggable !== false }"
                                            :style="getTimedEventStyle(event)" :draggable="event.draggable !== false"
                                            x-on:click.stop="handleEventClick(event)"
                                            x-on:dragstart="handleDragStart($event, event)" :title="event.title">
                                            <div class="fc-event-time"
                                                x-text="event.time + (event.endTime ? ' – ' + event.endTime : '')">
                                            </div>
                                            <div class="fc-event-title" x-text="event.title"></div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Loading overlay --}}
            <div x-show="loading" x-transition.opacity class="fc-loading">
                <x-filament::loading-indicator class="w-8 h-8" />
            </div>
        </div>

        @if($dateClickDate)
            @php
                $dateClickEvents = $this->getEventsForDate($dateClickDate);
                $dateDisplay = \Carbon\Carbon::parse($dateClickDate)->locale(config('filament.locale', 'en'))->translatedFormat('D, j M Y');
            @endphp
            <x-filament::modal id="calendar-date-click-modal" width="md">
                <x-slot name="header">
                    <div class="flex w-full flex-col gap-4">
                        <h2 id="calendar-date-click-modal.heading" class="text-xl font-bold text-gray-950 dark:text-white">
                            {{ $dateDisplay }}
                        </h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($this->getDateClickModalActionNames() as $actionName)
                                @if($action = $this->getAction($actionName, isMounting: false))
                                    {{ $action }}
                                @endif
                            @endforeach
                        </div>
                    </div>
                </x-slot>
                <div>
                    <h3 class="mb-3 text-sm font-semibold text-gray-950 dark:text-white">
                        Scheduled ({{ count($dateClickEvents) }})
                    </h3>
                    @if(count($dateClickEvents) > 0)
                        <ul class="space-y-2">
                            @foreach($dateClickEvents as $ev)
                                @php
                                    $title = $ev['title'] ?? '';
                                    $parts = str_contains($title, ' — ') ? explode(' — ', $title, 2) : [$title, null];
                                    $service = $parts[0];
                                    $person = $parts[1] ?? null;
                                    $accentColor = $ev['color'] ?? '#6366f1';
                                @endphp
                                <li class="flex cursor-pointer gap-4 rounded-lg bg-gray-100 py-3 pl-3 pr-4 transition hover:bg-gray-200 dark:bg-white/5 dark:hover:bg-white/10"
                                    wire:click="handleEventClick('{{ $ev['id'] }}')"
                                    wire:key="event-{{ $ev['id'] }}"
                                    role="button">
                                    <div class="w-1 shrink-0 rounded-full" style="background-color: {{ $accentColor }};"></div>
                                    <div class="min-w-0 flex-1">
                                        @if(isset($ev['time']))
                                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                                {{ $ev['time'] }}{{ isset($ev['endTime']) ? ' – ' . $ev['endTime'] : '' }}
                                            </p>
                                        @endif
                                        <p class="font-medium text-gray-950 dark:text-white">{{ $service }}</p>
                                        @if($person)
                                            <p class="mt-0.5 flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400">
                                                {{ \Filament\Support\generate_icon_html(\Filament\Support\Icons\Heroicon::User, attributes: (new \Illuminate\View\ComponentAttributeBag)->class('size-4 shrink-0')) }}
                                                {{ $person }}
                                            </p>
                                        @endif
                                    </div>
                                    <span class="shrink-0 self-start rounded-full bg-gray-200 px-2.5 py-0.5 text-xs font-medium text-gray-700 dark:bg-white/10 dark:text-gray-300">
                                        {{ $service }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="rounded-lg border border-dashed border-gray-200 py-12 text-center dark:border-white/10">
                            {{ \Filament\Support\generate_icon_html(\Filament\Support\Icons\Heroicon::CalendarDays, attributes: (new \Illuminate\View\ComponentAttributeBag)->class('mx-auto size-12 text-gray-400 dark:text-gray-500')) }}
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No events on this date</p>
                        </div>
                    @endif
                </div>
            </x-filament::modal>
        @endif

        <x-filament-actions::modals />
    </x-filament::section>
</x-filament-widgets::widget>

@script
<script>
    Alpine.data('filamentCalendar', (config) => ({
        currentDate: null,
        view: 'dayGridMonth',
        events: [],
        loading: false,
        nowIndicatorTop: null,

        firstDayOfWeek: 1,
        dayStartHour: 8,
        dayEndHour: 20,
        _locale: 'en',
        _nowTimer: null,

        init() {
            const [y, m, d] = config.initialDate.split('-').map(Number);
            this.currentDate = new Date(y, m - 1, d);
            this.view = config.initialView || 'dayGridMonth';
            this.events = config.events || [];
            this.firstDayOfWeek = config.firstDayOfWeek ?? 1;
            this._locale = config.locale || 'en';
            this._persistView = config.persistView || false;

            const [sh] = (config.dayStartTime || '08:00').split(':');
            const [eh] = (config.dayEndTime || '20:00').split(':');
            this.dayStartHour = parseInt(sh);
            this.dayEndHour = parseInt(eh);

            this._startNowTimer();
        },

        destroy() { clearInterval(this._nowTimer); },

        // ── Getters ──

        get title() {
            const d = this.currentDate;
            if (this.view === 'dayGridMonth') {
                return d.toLocaleDateString(this._locale, { month: 'long', year: 'numeric' });
            }
            if (this.view === 'timeGridDay') {
                return d.toLocaleDateString(this._locale, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
            }
            const ws = this._weekStart(d);
            const we = new Date(ws); we.setDate(we.getDate() + 6);
            if (ws.getMonth() === we.getMonth()) {
                return ws.toLocaleDateString(this._locale, { month: 'long', day: 'numeric' }) + ' \u2013 ' + we.getDate() + ', ' + we.getFullYear();
            }
            return ws.toLocaleDateString(this._locale, { month: 'short', day: 'numeric' }) + ' \u2013 ' + we.toLocaleDateString(this._locale, { month: 'short', day: 'numeric', year: 'numeric' });
        },

        get isToday() {
            const t = new Date(); t.setHours(0, 0, 0, 0);
            const c = new Date(this.currentDate); c.setHours(0, 0, 0, 0);
            return c.getTime() === t.getTime();
        },

        get dayHeaders() {
            const full = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            return [...full.slice(this.firstDayOfWeek), ...full.slice(0, this.firstDayOfWeek)];
        },

        get monthWeeks() {
            const y = this.currentDate.getFullYear(), mo = this.currentDate.getMonth();
            const first = new Date(y, mo, 1);
            const offset = (first.getDay() - this.firstDayOfWeek + 7) % 7;
            const start = new Date(first); start.setDate(start.getDate() - offset);
            const today = new Date(); today.setHours(0, 0, 0, 0);
            const weeks = [];
            for (let w = 0; w < 6; w++) {
                const week = [];
                for (let d = 0; d < 7; d++) {
                    const dt = new Date(start); dt.setDate(dt.getDate() + w * 7 + d);
                    week.push({
                        date: this._fmt(dt),
                        number: dt.getDate(),
                        isCurrentMonth: dt.getMonth() === mo,
                        isToday: dt.getTime() === today.getTime(),
                        isPast: dt < today,
                    });
                }
                weeks.push(week);
            }
            return weeks;
        },

        get gridDays() {
            if (this.view === 'timeGridDay') {
                const d = new Date(this.currentDate);
                const today = new Date(); today.setHours(0, 0, 0, 0);
                return [{
                    date: this._fmt(d),
                    number: d.getDate(),
                    dayName: d.toLocaleDateString(this._locale, { weekday: 'short' }),
                    isToday: d.getTime() === today.getTime(),
                }];
            }
            const ws = this._weekStart(this.currentDate);
            const today = new Date(); today.setHours(0, 0, 0, 0);
            const days = [];
            for (let i = 0; i < 7; i++) {
                const d = new Date(ws); d.setDate(d.getDate() + i);
                days.push({
                    date: this._fmt(d),
                    number: d.getDate(),
                    dayName: d.toLocaleDateString(this._locale, { weekday: 'short' }),
                    isToday: d.getTime() === today.getTime(),
                });
            }
            return days;
        },

        get gridCols() {
            const cols = this.view === 'timeGridDay' ? 1 : 7;
            return 'grid-template-columns: 3.5rem repeat(' + cols + ', 1fr)';
        },

        get timeSlots() {
            const slots = [];
            for (let h = this.dayStartHour; h < this.dayEndHour; h++) {
                const hr = h % 12 || 12;
                const ampm = h < 12 ? 'am' : 'pm';
                slots.push({ hour: h, label: hr + ampm });
            }
            return slots;
        },

        // ── Navigation ──

        prev() {
            if (this.view === 'dayGridMonth') {
                this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() - 1, 1);
            } else if (this.view === 'timeGridWeek') {
                const d = new Date(this.currentDate); d.setDate(d.getDate() - 7); this.currentDate = d;
            } else {
                const d = new Date(this.currentDate); d.setDate(d.getDate() - 1); this.currentDate = d;
            }
            this._fetchEvents();
        },

        next() {
            if (this.view === 'dayGridMonth') {
                this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 1);
            } else if (this.view === 'timeGridWeek') {
                const d = new Date(this.currentDate); d.setDate(d.getDate() + 7); this.currentDate = d;
            } else {
                const d = new Date(this.currentDate); d.setDate(d.getDate() + 1); this.currentDate = d;
            }
            this._fetchEvents();
        },

        today() {
            this.currentDate = new Date(); this.currentDate.setHours(0, 0, 0, 0);
            this._fetchEvents();
        },

        changeView(v) {
            this.view = v;
            if (this._persistView) {
                this.$wire.persistView(v);
            }
            this._fetchEvents();
        },

        // ── Events ──

        getEventsForDate(dateStr) {
            return this.events.filter(e => e.start && e.start.substring(0, 10) === dateStr);
        },

        getTimedEventStyle(event) {
            const parts = (event.time || '08:00').split(':');
            const startMin = parseInt(parts[0]) * 60 + parseInt(parts[1]);

            let endMin = startMin + 60;
            if (event.endTime) {
                const ep = event.endTime.split(':');
                endMin = parseInt(ep[0]) * 60 + parseInt(ep[1]);
            }

            const slotH = 48; // --fc-slot-h: 3rem = 48px
            const pxPerMin = slotH / 60;
            const dayStart = this.dayStartHour * 60;

            const top = Math.max(0, (startMin - dayStart) * pxPerMin);
            const height = Math.max((endMin - startMin) * pxPerMin, 20);

            return 'top:' + top + 'px;height:' + height + 'px;background:' + event.color + ';';
        },

        // ── Actions ──

        handleEventClick(event) {
            if (event.url) { window.location.href = event.url; return; }
            this.$wire.handleEventClick(String(event.id));
        },

    openDateClickModal(dateStr) {
        this.$wire.openDateClickModal(dateStr);
    },

        handleDateClick(dateStr) {
            this.$wire.handleDateClick(dateStr);
        },

        handleDragStart(ev, event) {
            if (event.draggable === false) return;
            ev.dataTransfer.setData('text/plain', JSON.stringify({ id: event.id, start: event.start, end: event.end, time: event.time, endTime: event.endTime }));
            ev.dataTransfer.effectAllowed = 'move';
        },

        handleDragOver(ev) {
            if (ev.dataTransfer.types.includes('text/plain')) ev.currentTarget.classList.add('fc-drag-over');
        },

        handleDragLeave(ev) {
            if (!ev.currentTarget.contains(ev.relatedTarget)) ev.currentTarget.classList.remove('fc-drag-over');
        },

        handleDayDrop(ev, dateStr) {
            ev.currentTarget.classList.remove('fc-drag-over');
            const raw = ev.dataTransfer.getData('text/plain');
            if (!raw) return;
            try {
                const data = JSON.parse(raw);
                const newStart = data.time ? dateStr + ' ' + data.time : dateStr;
                let newEnd = newStart;
                if (data.endTime) newEnd = dateStr + ' ' + data.endTime;
                else if (data.end && data.end.length > 10) newEnd = dateStr + ' ' + data.end.substring(11);
                this.$wire.handleEventDrop(String(data.id), newStart, newEnd);
                this._fetchEvents();
            } catch (_) { }
        },

        handleTimeDragOver(ev, dateStr) {
            ev.currentTarget.classList.add('fc-drag-over');
        },

        handleTimeDragLeave(ev) {
            if (!ev.currentTarget.contains(ev.relatedTarget)) ev.currentTarget.classList.remove('fc-drag-over');
        },

        handleTimeDrop(ev, dateStr) {
            ev.currentTarget.classList.remove('fc-drag-over');
            const raw = ev.dataTransfer.getData('text/plain');
            if (!raw) return;
            try {
                const data = JSON.parse(raw);
                const col = ev.currentTarget.closest('.fc-timegrid-col');
                const body = this.$refs.timeGridBody;
                if (!col || !body) return;
                const rect = col.getBoundingClientRect();
                const y = ev.clientY - rect.top + body.scrollTop;
                const slotH = 48;
                const totalMin = this.dayStartHour * 60 + Math.floor(y / slotH) * 60;
                const h = Math.floor(totalMin / 60);
                const m = totalMin % 60;
                const timeStr = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
                let durationMin = 60;
                if (data.time && data.endTime) {
                    const [sh, sm] = data.time.split(':').map(Number);
                    const [eh, em] = data.endTime.split(':').map(Number);
                    durationMin = (eh - sh) * 60 + (em - sm);
                }
                const endMin = totalMin + Math.max(durationMin, 15);
                const endH = Math.floor(endMin / 60);
                const endM = endMin % 60;
                const endTimeStr = String(endH).padStart(2, '0') + ':' + String(endM).padStart(2, '0');
                const newStart = dateStr + ' ' + timeStr;
                const newEnd = dateStr + ' ' + endTimeStr;
                this.$wire.handleEventDrop(String(data.id), newStart, newEnd);
                this._fetchEvents();
            } catch (_) { }
        },

        // ── Internal ──

        async _fetchEvents() {
            this.loading = true;
            try {
                const range = this._dateRange();
                this.events = await this.$wire.loadEvents(range.start, range.end);
            } finally {
                this.loading = false;
            }
        },

        _dateRange() {
            if (this.view === 'dayGridMonth') {
                const y = this.currentDate.getFullYear(), m = this.currentDate.getMonth();
                const first = new Date(y, m, 1);
                const offset = (first.getDay() - this.firstDayOfWeek + 7) % 7;
                const s = new Date(first); s.setDate(s.getDate() - offset);
                const e = new Date(s); e.setDate(e.getDate() + 41);
                return { start: this._fmt(s), end: this._fmt(e) };
            }
            if (this.view === 'timeGridDay') {
                const ds = this._fmt(this.currentDate);
                return { start: ds, end: ds };
            }
            const ws = this._weekStart(this.currentDate);
            const we = new Date(ws); we.setDate(we.getDate() + 6);
            return { start: this._fmt(ws), end: this._fmt(we) };
        },

        _weekStart(date) {
            const d = new Date(date);
            const diff = (d.getDay() - this.firstDayOfWeek + 7) % 7;
            d.setDate(d.getDate() - diff);
            return d;
        },

        _fmt(d) {
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        },

        _startNowTimer() {
            const update = () => {
                const now = new Date();
                const min = now.getHours() * 60 + now.getMinutes();
                const dayStart = this.dayStartHour * 60;
                const dayEnd = this.dayEndHour * 60;
                if (min >= dayStart && min <= dayEnd) {
                    const slotH = 48;
                    this.nowIndicatorTop = ((min - dayStart) / 60) * slotH;
                } else {
                    this.nowIndicatorTop = null;
                }
            };
            update();
            this._nowTimer = setInterval(update, 60000);
        },
    }));
</script>
@endscript