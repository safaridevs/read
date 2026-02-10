<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --scarlet: #e21c2a;
                --cream: #fff6e3;
                --paper: #fffaf0;
                --ink: #1f1f1f;
            }

            body.kid-body {
                font-family: "Nunito", sans-serif;
                color: var(--ink);
                background: radial-gradient(circle at top, #fffbe9, var(--cream) 55%, #ffe7c2 100%);
            }

            .kid-section-title,
            .kid-brand-text {
                font-family: "Bangers", cursive;
                letter-spacing: 0.05em;
            }

            .fair-card {
                border: 2px solid var(--ink);
                border-radius: 20px;
                background: var(--paper);
                box-shadow: 10px 10px 0 rgba(0, 0, 0, 0.08);
            }

            .fair-soft {
                background: #fff;
                border-radius: 16px;
                border: 1px solid rgba(0, 0, 0, 0.08);
            }

            .fair-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 6px 14px;
                border-radius: 999px;
                background: var(--sun);
                color: var(--ink);
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                font-size: 0.75rem;
            }

            .fair-link {
                color: var(--scarlet);
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="kid-body">
        <div class="kid-shell">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                    <div class="kid-card p-4">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
