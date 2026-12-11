@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Event</h1>
        <p class="mt-1 text-sm text-gray-500">Update the details of “{{ $event->title }}”.</p>
    </div>

    @include('events._form', [
        'event' => $event,
        'action' => route('events.update', $event),
        'method' => 'PUT',
        'submitLabel' => 'Update Event',
        'types' => $types,
    ])
@endsection
