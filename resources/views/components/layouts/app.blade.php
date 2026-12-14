@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <nav class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3">
            <div class="flex flex-wrap items-center gap-6">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold text-indigo-600">{{ config('app.name') }}</a>

                @php
                    $links = [['attendance.index', 'My Attendance', 'attendance.*']];

                    if (auth()->user()->canManageUsers()) {
                        $links[] = ['reports.index', 'Reports', 'reports.*'];
                        $links[] = ['users.index', 'Users', 'users.*'];
                    }
                @endphp

                @foreach ($links as [$route, $label, $pattern])
                    <a href="{{ route($route) }}"
                       @class([
                           'text-sm font-medium',
                           'text-indigo-600' => request()->routeIs($pattern),
                           'text-slate-600 hover:text-slate-900' => ! request()->routeIs($pattern),
                       ])>{{ $label }}</a>
                @endforeach
            </div>

            <div class="flex items-center gap-3 text-sm">
                <span class="text-slate-600">{{ auth()->user()->name }}</span>
                <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">{{ auth()->user()->role->label() }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1 text-slate-700 hover:bg-slate-50">Log out</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
