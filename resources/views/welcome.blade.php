@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="rounded-lg bg-white p-10 text-center shadow">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">SkilledUni Event Manager</h1>
        <p class="mx-auto mt-3 max-w-2xl text-gray-600">
            Manage school events, holidays, exams and meetings in one place. Administrators can create and
            organise events, while students, teachers and parents can browse the upcoming schedule.
        </p>

        <div class="mt-8 flex justify-center gap-3">
            @auth
                <a href="{{ route('events.index') }}"
                   class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Browse Events
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Register
                </a>
            @endauth
        </div>
    </div>
@endsection
