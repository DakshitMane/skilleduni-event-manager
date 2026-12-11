<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handles CRUD for school events, holidays, exams and meetings.
 *
 * Authorisation is applied at the route level:
 *  - index / show / calendar  -> any authenticated user
 *  - create / store / edit / update / destroy -> administrators only
 */
class EventController extends Controller
{
    /**
     * Display a filterable, paginated list of events.
     *
     * Supported query string filters:
     *  - type  : holiday | exam | event | meeting
     *  - start : YYYY-MM-DD lower bound of the date range
     *  - end   : YYYY-MM-DD upper bound of the date range
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['type', 'start', 'end']);

        $events = Event::query()
            ->with('creator:id,name')
            ->ofType($filters['type'] ?? null)
            ->dateRange($filters['start'] ?? null, $filters['end'] ?? null)
            ->orderBy('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'filters' => $filters,
            'types' => Event::TYPES,
        ]);
    }

    /**
     * Show the form for creating a new event.
     */
    public function create(): View
    {
        return view('events.create', [
            'types' => Event::TYPES,
        ]);
    }

    /**
     * Persist a newly created event.
     */
    public function store(StoreEventRequest $request): RedirectResponse
    {
        $event = Event::create([
            ...$request->validated(),
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event created successfully.');
    }

    /**
     * Display a single event.
     */
    public function show(Event $event): View
    {
        $event->load('creator:id,name');

        return view('events.show', [
            'event' => $event,
        ]);
    }

    /**
     * Show the form for editing an existing event.
     */
    public function edit(Event $event): View
    {
        return view('events.edit', [
            'event' => $event,
            'types' => Event::TYPES,
        ]);
    }

    /**
     * Update an existing event.
     */
    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Delete an event.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }

    /**
     * Display the monthly calendar view with events rendered client-side.
     */
    public function calendar(): View
    {
        // Only the columns FullCalendar needs, avoiding unnecessary payloads.
        $events = Event::query()
            ->active()
            ->orderBy('start_date')
            ->get(['id', 'title', 'start_date', 'end_date', 'type'])
            ->map(fn (Event $event) => [
                'id' => $event->id,
                'title' => $event->title,
                // FullCalendar uses an exclusive end date; add one day for all-day events.
                'start' => $event->start_date->toDateString(),
                'end' => $event->end_date->copy()->addDay()->toDateString(),
                'color' => match ($event->type) {
                    'exam' => '#dc2626',
                    'holiday' => '#16a34a',
                    'meeting' => '#d97706',
                    default => '#4f46e5',
                },
                'url' => route('events.show', $event),
            ]);

        return view('events.calendar', [
            'eventsJson' => $events,
        ]);
    }
}
