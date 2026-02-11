<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Reading Quest') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
        <style>
            :root {
                --scarlet: #e21c2a;
                --sun: #f4c21b;
                --ink: #1f1f1f;
                --cream: #fff6e3;
                --paper: #fffaf0;
                --sky: #6bb4ff;
                --mint: #36c48e;
                --shadow: 0 18px 40px rgba(17, 24, 39, 0.16);
            }

            body {
                font-family: "Nunito", sans-serif;
                color: var(--ink);
                background: radial-gradient(circle at top, #fffbe9, var(--cream) 55%, #ffe7c2 100%);
            }

            .fair-topbar {
                background: var(--scarlet);
                color: #fff;
            }

            .fair-brand {
                font-family: "Bangers", cursive;
                letter-spacing: 0.08em;
                font-size: 1.4rem;
            }

            .fair-nav a {
                font-size: 0.8rem;
                text-transform: uppercase;
                letter-spacing: 0.08em;
            }

            .fair-hero {
                position: relative;
                border-radius: 28px;
                overflow: hidden;
                background:
                    linear-gradient(180deg, rgba(255, 255, 255, 0.9), rgba(255, 250, 240, 0.85)),
                    linear-gradient(90deg, rgba(0, 0, 0, 0.04) 1px, transparent 1px),
                    linear-gradient(180deg, rgba(0, 0, 0, 0.04) 1px, transparent 1px);
                background-size: auto, 48px 48px, 48px 48px;
                box-shadow: var(--shadow);
            }

            .fair-hero::after {
                content: "";
                position: absolute;
                inset: -40px auto auto -60px;
                width: 180px;
                height: 180px;
                background: radial-gradient(circle, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0));
                border-radius: 999px;
            }

            .hero-banner {
                background: linear-gradient(120deg, #ffffff 0%, #fff7e0 48%, #ffe6a6 100%);
                border-radius: 20px;
                border: 3px solid #111;
                box-shadow: 10px 10px 0 rgba(0, 0, 0, 0.08);
            }

            .hero-title {
                font-family: "Bangers", cursive;
                font-size: clamp(2.2rem, 4vw, 3.8rem);
                letter-spacing: 0.05em;
            }

            .hero-callout {
                background: var(--sun);
                border-radius: 20px;
                padding: 24px;
                box-shadow: var(--shadow);
            }

            .hero-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #fff;
                border: 2px solid #111;
                border-radius: 999px;
                padding: 6px 14px;
                font-size: 0.8rem;
                font-weight: 700;
                text-transform: uppercase;
            }

            .cta-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 12px 22px;
                border-radius: 999px;
                font-weight: 700;
                letter-spacing: 0.02em;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .cta-button.primary {
                background: var(--scarlet);
                color: #fff;
                box-shadow: 0 12px 20px rgba(226, 28, 42, 0.35);
            }

            .cta-button.secondary {
                background: #fff;
                border: 2px solid #111;
                color: #111;
            }

            .cta-button:hover {
                transform: translateY(-2px);
            }

            .stripe {
                background: var(--scarlet);
                color: #fff;
            }

            .feature-card {
                border: 2px solid #111;
                border-radius: 18px;
                background: #fff;
                box-shadow: 8px 8px 0 rgba(0, 0, 0, 0.08);
            }

            .tag {
                display: inline-block;
                padding: 4px 10px;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 700;
                background: var(--mint);
                color: #fff;
            }

            .topbar-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
            }

            .topbar-actions {
                display: flex;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            @media (max-width: 768px) {
                .topbar-inner {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .fair-nav {
                    width: 100%;
                    gap: 10px;
                    flex-wrap: wrap;
                    order: 3;
                }

                .fair-nav a {
                    display: inline-flex;
                    align-items: center;
                    padding: 6px 10px;
                    border-radius: 999px;
                    background: rgba(255, 255, 255, 0.18);
                }

                .topbar-actions {
                    width: 100%;
                }

                .topbar-actions .cta-button {
                    flex: 1 1 140px;
                }

                .hero-banner .cta-button {
                    width: 100%;
                }

                .hero-callout {
                    margin-top: 20px;
                }
            }
        </style>
    </head>
    <body>
        <div class="min-h-screen">
            <div class="fair-topbar">
                <div class="topbar-inner max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                    <div class="flex items-center gap-3">
                        <span class="fair-brand">Reading Quest</span>
                        <span class="hero-pill">Book Fair Week</span>
                    </div>
                    <nav class="fair-nav flex items-center gap-6 text-xs font-semibold">
                        <a href="#discover">Discover</a>
                        <a href="#how">How it works</a>
                        <a href="#stories">Stories</a>
                    </nav>
                    @if (Route::has('login'))
                        <div class="topbar-actions">
                            @auth
                                <a class="cta-button secondary" href="{{ url('/dashboard') }}">Dashboard</a>
                            @else
                                <a class="cta-button secondary" href="{{ route('login') }}">Log in</a>
                                @if (Route::has('register'))
                                    <a class="cta-button primary" href="{{ route('register') }}">Get Started</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>

            <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
                <section class="fair-hero p-8 lg:p-12" id="discover">
                    <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
                        <div class="hero-banner p-8">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="hero-pill">Discovery Fair</span>
                                <span class="tag">STEAM Spark</span>
                            </div>
                            <h1 class="hero-title mt-4">Our First Story Powered Reading Fair</h1>
                            <p class="mt-4 text-lg text-gray-700">
                                Turn reading into a colorful quest. Track daily logs, earn streaks, and save
                                favorite quotes like treasured tickets from the fair.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a class="cta-button primary" href="{{ route('register') }}">Start a Reading Quest</a>
                                <a class="cta-button secondary" href="{{ route('login') }}">I already read</a>
                            </div>
                        </div>
                        <div class="hero-callout">
                            <p class="text-sm font-semibold uppercase tracking-wide text-gray-800">Ready to host a quest?</p>
                            <h2 class="mt-2 text-2xl font-bold text-gray-900">Set up your first book adventure.</h2>
                            <p class="mt-3 text-sm text-gray-700">
                                Invite readers, choose goals, and celebrate every chapter with cheerful stats.
                            </p>
                            <div class="mt-6 grid gap-3">
                                <div class="flex items-center justify-between rounded-2xl border border-white/60 bg-white/70 px-4 py-3">
                                    <span class="text-sm font-semibold text-gray-800">Daily logs</span>
                                    <span class="text-sm text-gray-600">1 minute to complete</span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl border border-white/60 bg-white/70 px-4 py-3">
                                    <span class="text-sm font-semibold text-gray-800">Streak rewards</span>
                                    <span class="text-sm text-gray-600">Celebrate consistency</span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl border border-white/60 bg-white/70 px-4 py-3">
                                    <span class="text-sm font-semibold text-gray-800">Story vault</span>
                                    <span class="text-sm text-gray-600">Quotes + themes</span>
                                </div>
                            </div>
                            <a class="cta-button primary mt-6 w-full" href="{{ route('register') }}">Create My Fair</a>
                        </div>
                    </div>
                </section>

                <section class="stripe mt-10 rounded-2xl p-6 text-center">
                    <p class="text-lg font-semibold">The #1 Reading Quest for families who want joyful, consistent readers.</p>
                    <p class="mt-2 text-sm text-white/80">Celebrate pages, minutes, moods, and memories all in one place.</p>
                </section>

                <section class="mt-12 grid gap-6 md:grid-cols-3" id="how">
                    <div class="feature-card p-6">
                        <p class="tag" style="background: var(--sky);">Step 1</p>
                        <h3 class="mt-4 text-xl font-bold">Pick a book</h3>
                        <p class="mt-2 text-sm text-gray-600">Build a tiny library with covers, authors, and genres.</p>
                    </div>
                    <div class="feature-card p-6">
                        <p class="tag">Step 2</p>
                        <h3 class="mt-4 text-xl font-bold">Log the moment</h3>
                        <p class="mt-2 text-sm text-gray-600">Save pages, minutes, moods, and favorite quotes in seconds.</p>
                    </div>
                    <div class="feature-card p-6">
                        <p class="tag" style="background: var(--scarlet);">Step 3</p>
                        <h3 class="mt-4 text-xl font-bold">Celebrate growth</h3>
                        <p class="mt-2 text-sm text-gray-600">Watch streaks build and share progress with the whole family.</p>
                    </div>
                </section>

                <section class="mt-12 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]" id="stories">
                    <div class="feature-card p-8">
                        <h3 class="text-2xl font-bold">Story sparks kids remember</h3>
                        <p class="mt-3 text-sm text-gray-600">
                            Reading Quest keeps the best parts of each story right at their fingertips. From
                            characters to themes, your readers build a memory wall for every adventure.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <span class="hero-pill">Favorite Quotes</span>
                            <span class="hero-pill">New Words</span>
                            <span class="hero-pill">Mood Tracker</span>
                        </div>
                    </div>
                    <div class="hero-banner p-8">
                        <p class="text-sm font-semibold uppercase tracking-wide text-gray-700">Quest check-ins</p>
                        <h3 class="mt-3 text-2xl font-bold">Fresh stats every week</h3>
                        <p class="mt-3 text-sm text-gray-600">
                            See weekly pages, minutes, and streak milestones at a glance. Kids know exactly
                            how close they are to their next celebration.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <div class="feature-card p-4">
                                <p class="text-xs text-gray-500">Weekly streak</p>
                                <p class="text-lg font-semibold">5 days</p>
                            </div>
                            <div class="feature-card p-4">
                                <p class="text-xs text-gray-500">Pages read</p>
                                <p class="text-lg font-semibold">126</p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
