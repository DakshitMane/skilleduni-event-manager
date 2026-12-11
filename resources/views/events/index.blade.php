@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Events</h1>
            <p class="mt-1 text-sm text-gray-500">Upcoming school events, holidays, exams and meetings.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('events.calendar') }}"
               class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Calendar view
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('events.create') }}"
                   class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    + New Event
                </a>
            @endif
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('events.index') }}"
          class="mb-6 grid grid-cols-1 gap-4 rounded-lg bg-white p-4 shadow sm:grid-cols-4">
        <div>
            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
            <select id="type" name="type"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">All types</option>
                @foreach (array_keys($types) as $type)
                    <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="start" class="block text-sm font-medium text-gray-700">From</label>
            <input id="start" name="start" type="date" value="{{ $filters['start'] ?? '' }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <div>
            <label for="end" class="block text-sm font-medium text-gray-700">To</label>
            <input id="end" name="end" type="date" value="{{ $filters['end'] ?? '' }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <div class="flex items-end gap-2">
            <button type="submit"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Filter
            </button>
            <a href="{{ route('events.index') }}"
               class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Reset
            </a>
        </div>
    </form>

    {{-- Event list --}}
    <div class="overflow-hidden rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Start</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">End</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Created by</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($events as $event)
                    <tr class="{{ $event->is_active ? '' : 'opacity-60' }}">
                        <td class="px-6 py-4">
                            <a href="{{ route('events.show', $event) }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                {{ $event->title }}
                            </a>
                            @unless ($event->is_active)
                                <span class="ml-2 rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-500">Inactive</span>
                            @endunless
                        </td>
                        <td class="px-6 py-4"><x-type-badge :type="$event->type" /></td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">{{ $event->start_date->format('d M Y') }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">{{ $event->end_date->format('d M Y') }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">{{ $event->creator?->name ?? '—' }}</td>
                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('events.show', $event) }}" class="font-medium text-gray-600 hover:text-gray-900">View</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('events.edit', $event) }}" class="font-medium text-indigo-600 hover:text-indigo-500">Edit</a>
                                    <form method="POST" action="{{ route('events.destroy', $event) }}"
                                          onsubmit="return confirm('Delete this event? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-500">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                            No events found for the selected filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
