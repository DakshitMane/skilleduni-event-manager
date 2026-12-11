@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <div class="mb-6">
        <a href="{{ route('events.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Back to events</a>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <div class="border-b border-gray-100 px-6 py-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $event->title }}</h1>
                    <div class="mt-2 flex items-center gap-3">
                        <x-type-badge :type="$event->type" />
                        @unless ($event->is_active)
                            <span class="rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-500">Inactive</span>
                        @endunless
                    </div>
                </div>

                @if (auth()->user()->isAdmin())
                    <div class="flex gap-2">
                        <a href="{{ route('events.edit', $event) }}"
                           class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('events.destroy', $event) }}"
                              onsubmit="return confirm('Delete this event? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">
                                Delete
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-6 px-6 py-5 sm:grid-cols-3">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Start date</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $event->start_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">End date</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $event->end_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Created by</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $event->creator?->name ?? '—' }}</dd>
            </div>
        </dl>

        <div class="border-t border-gray-100 px-6 py-5">
            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Description</dt>
            <dd class="mt-2 whitespace-pre-line text-sm text-gray-700">{{ $event->description ?: 'No description provided.' }}</dd>
        </div>
    </div>
@endsection
