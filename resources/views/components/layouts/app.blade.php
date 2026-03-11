<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Game Vault' }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative isolate overflow-hidden">
            <div class="absolute inset-x-0 top-0 -z-10 h-72 bg-[radial-gradient(circle,_rgba(185,243,228,0.85),_transparent_55%)] blur-3xl"></div>
            <div class="absolute -left-12 top-24 -z-10 h-56 w-56 rounded-full bg-skyline-300/25 blur-3xl"></div>
            <div class="absolute right-0 top-24 -z-10 h-56 w-56 rounded-full bg-ember-300/30 blur-3xl"></div>

            <main class="mx-auto min-h-screen max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <header class="glass-panel mb-6 px-5 py-4 sm:px-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('games.index') }}" class="flex h-12 w-12 items-center justify-center rounded-2xl bg-ink-950 text-lg font-extrabold text-white shadow-lg shadow-ink-950/15">
                                GV
                            </a>
                            <div>
                                <a href="{{ route('games.index') }}" class="text-lg font-extrabold tracking-tight text-ink-950 sm:text-xl">Game Vault</a>
                                <p class="text-sm text-ink-500">Arsip digital untuk setiap petualanganmu!</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between lg:justify-end">
                            <nav class="flex flex-wrap gap-2">
                                <a href="{{ route('games.index') }}" class="{{ request()->routeIs('games.index') ? 'bg-ink-950 text-white shadow-lg shadow-ink-950/10' : 'bg-white/80 text-ink-800 hover:bg-white' }} inline-flex rounded-full px-4 py-2 text-sm font-semibold transition">
                                    Dashboard
                                </a>
                                <a href="{{ route('games.create') }}" class="{{ request()->routeIs('games.create') ? 'bg-ember-500 text-white shadow-lg shadow-ember-500/20' : 'bg-white/80 text-ink-800 hover:bg-white' }} inline-flex rounded-full px-4 py-2 text-sm font-semibold transition">
                                    Tambah Game
                                </a>
                            </nav>
                            <div class="rounded-full border border-sand-200 bg-white/70 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-ink-500">
                                Top Rated • Newest Game • Collection
                            </div>
                        </div>
                    </div>
                </header>

                {{ $slot }}

                <footer class="mt-8 px-2 pb-2 text-center text-sm text-ink-500">
                    <p>Game Vault membantu menyusun katalog game dengan cepat, bersih, dan mudah dirawat.</p>
                </footer>
            </main>
        </div>
    </body>
</html>