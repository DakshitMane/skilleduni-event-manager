@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Create Event</h1>
        <p class="mt-1 text-sm text-gray-500">Add a new event, holiday, exam or meeting to the school calendar.</p>
    </div>

    @include('events._form', [
        'action' => route('events.store'),
        'method' => 'POST',
        'submitLabel' => 'Create Event',
        'types' => $types,
    ])
@endsection
