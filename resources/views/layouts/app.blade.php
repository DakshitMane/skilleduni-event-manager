<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Events') · {{ config('app.name', 'SkilledUni ERP') }}</title>

    {{-- Tailwind via Play CDN so the module runs without a build step. --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <nav class="bg-indigo-700 text-white shadow">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight">
                    SkilledUni<span class="text-indigo-200"> ERP</span>
                </a>
                @auth
                    <div class="hidden items-center gap-4 sm:flex">
                        <a href="{{ route('events.index') }}"
                           class="text-sm font-medium {{ request()->routeIs('events.index') ? 'text-white' : 'text-indigo-200 hover:text-white' }}">
                            Events
                        </a>
                        <a href="{{ route('events.calendar') }}"
                           class="text-sm font-medium {{ request()->routeIs('events.calendar') ? 'text-white' : 'text-indigo-200 hover:text-white' }}">
                            Calendar
                        </a>
                    </div>
                @endauth
            </div>

            <div class="flex items-center gap-4">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('events.create') }}"
                           class="rounded-md bg-white px-3 py-1.5 text-sm font-semibold text-indigo-700 shadow-sm hover:bg-indigo-50">
                            + New Event
                        </a>
                    @endif

                    <span class="hidden text-sm text-indigo-100 sm:inline">
                        {{ auth()->user()->name }}
                        <span class="ml-1 rounded bg-indigo-500 px-1.5 py-0.5 text-xs uppercase">{{ auth()->user()->role }}</span>
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-indigo-200 hover:text-white">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-indigo-200 hover:text-white">Login</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-white px-3 py-1.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
