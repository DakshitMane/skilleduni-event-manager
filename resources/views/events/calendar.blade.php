@extends('layouts.app')

@section('title', 'Event Calendar')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Event Calendar</h1>
            <p class="mt-1 text-sm text-gray-500">Monthly overview of all active school events.</p>
        </div>
        <a href="{{ route('events.index') }}"
           class="inline-flex w-fit rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            List view
        </a>
    </div>

    <div class="mb-4 flex flex-wrap items-center gap-4 text-sm text-gray-600">
        <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full" style="background:#16a34a"></span> Holiday</span>
        <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full" style="background:#dc2626"></span> Exam</span>
        <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full" style="background:#d97706"></span> Meeting</span>
        <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full" style="background:#4f46e5"></span> Event</span>
    </div>

    <div class="rounded-lg bg-white p-4 shadow">
        <div id="calendar"></div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const calendarEl = document.getElementById('calendar');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 'auto',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,listMonth'
                },
                events: @json($eventsJson),
                eventClick: function (info) {
                    if (info.event.url) {
                        info.jsEvent.preventDefault();
                        window.location.href = info.event.url;
                    }
                },
            });

            calendar.render();
        });
    </script>
@endpush
