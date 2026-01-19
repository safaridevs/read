<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Reading Quest') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Lexend:wght@400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="kid-body">
        <div class="kid-shell min-h-screen">
            <header class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 flex items-center justify-between">
                <span class="kid-brand">
                    <span class="kid-brand-badge">Read</span>
                    <span class="kid-brand-text">Reading Quest</span>
                </span>
                @if (Route::has('login'))
                    <div class="flex items-center gap-3">
                        @auth
                            <a class="kid-button kid-button-secondary" href="{{ url('/dashboard') }}">Dashboard</a>
                        @else
                            <a class="kid-button kid-button-secondary" href="{{ route('login') }}">Log in</a>
                            @if (Route::has('register'))
                                <a class="kid-button" href="{{ route('register') }}">Get Started</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </header>

            <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div class="kid-card p-8">
                        <p class="kid-badge">Family Reading Tracker</p>
                        <h1 class="kid-section-title mt-4 text-3xl">Turn every page into a daily adventure.</h1>
                        <p class="kid-subtitle mt-4">
                            Reading Quest helps kids log books, track reading minutes, and save story details
                            like characters, settings, and themes.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a class="kid-button" href="{{ route('register') }}">Start a Reading Quest</a>
                            <a class="kid-button kid-button-secondary" href="{{ route('login') }}">I already read</a>
                        </div>
                    </div>
                    <div class="kid-card-soft p-8">
                        <h2 class="text-xl font-semibold text-gray-800">What kids can do</h2>
                        <ul class="mt-4 space-y-3 text-sm text-gray-600">
                            <li>Keep a daily reading log with pages and minutes.</li>
                            <li>Capture favorite characters, themes, and settings.</li>
                            <li>Celebrate progress with friendly stats and summaries.</li>
                            <li>Stay motivated with a colorful, easy to use dashboard.</li>
                        </ul>
                        <div class="mt-6 grid gap-3 md:grid-cols-2">
                            <div class="kid-card p-4">
                                <p class="text-sm text-gray-500">Daily Check-ins</p>
                                <p class="text-lg font-semibold text-gray-800">Stay consistent</p>
                            </div>
                            <div class="kid-card p-4">
                                <p class="text-sm text-gray-500">Story Details</p>
                                <p class="text-lg font-semibold text-gray-800">Remember the magic</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
