<x-layouts.app :title="'Game Vault'">
    @php
        $topGame = $games->sortByDesc('rating')->first();
    @endphp

    <section class="glass-panel mb-6 overflow-hidden p-6 md:p-8">
        <div class="grid gap-8 xl:grid-cols-[1.5fr_0.9fr] xl:items-end">
            <div>
                <p class="mb-4 inline-flex rounded-full border border-ember-300 bg-ember-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.24em] text-ember-700">Dashboard Koleksi Game</p>
                <h1 class="max-w-3xl text-4xl font-extrabold tracking-tight text-ink-950 sm:text-5xl lg:text-6xl">Kelola Library Game Anda</h1>
                <p class="mt-5 max-w-2xl text-base leading-8 text-ink-600">Rapikan katalog game kamu biar ga berantakan.</p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('games.create') }}" class="button-primary px-6">
                        Tambah Koleksi
                    </a>
                    <a href="#game-list" class="button-secondary">
                        Lihat Koleksi
                    </a>
                </div>
            </div>

            <div class="soft-card relative overflow-hidden p-5 sm:p-6">
                <div class="absolute right-0 top-0 h-28 w-28 rounded-full bg-ember-300/20 blur-2xl"></div>
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-ink-500">Highlight</p>
                <div class="mt-4 space-y-4">
                    <div>
                        <p class="text-sm text-ink-500">Game rating tertinggi</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight text-ink-950">{{ $topGame?->name ?? 'Belum ada data' }}</p>
                        <p class="mt-1 text-sm text-ink-600">{{ $topGame ? number_format($topGame->rating, 1) . '/10 • ' . $topGame->platform : 'Tambahkan game untuk mulai membangun katalog.' }}</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl bg-sand-100/80 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-ink-500">Genre Unik</p>
                            <p class="mt-2 text-3xl font-extrabold text-ink-950">{{ $stats['genres'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-skyline-100/60 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-ink-500">Platform</p>
                            <p class="mt-2 text-3xl font-extrabold text-ink-950">{{ $stats['platforms'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="soft-card p-5">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-ink-500">Total Game</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <p class="text-4xl font-extrabold tracking-tight text-ink-950">{{ $stats['total'] }}</p>
                <span class="rounded-full bg-ember-50 px-3 py-1 text-xs font-bold text-ember-700">Library</span>
            </div>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-ink-500">Rata-rata Rating</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <p class="text-4xl font-extrabold tracking-tight text-ink-950">{{ $stats['average_rating'] }}</p>
                <span class="rounded-full bg-skyline-100 px-3 py-1 text-xs font-bold text-skyline-500">Score</span>
            </div>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-ink-500">Genre Tersimpan</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <p class="text-4xl font-extrabold tracking-tight text-ink-950">{{ $stats['genres'] }}</p>
                <span class="rounded-full bg-sand-100 px-3 py-1 text-xs font-bold text-ink-600">Types</span>
            </div>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-ink-500">Platform Tersimpan</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <p class="text-4xl font-extrabold tracking-tight text-ink-950">{{ $stats['platforms'] }}</p>
                <span class="rounded-full bg-mint-200/50 px-3 py-1 text-xs font-bold text-ink-800">Access</span>
            </div>
        </article>
    </section>

    @if (session('success'))
        <div class="mb-6 rounded-[1.5rem] border border-mint-200 bg-mint-200/40 px-5 py-4 text-sm font-medium text-ink-950 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <section id="game-list" class="glass-panel overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-sand-200 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-bold text-ink-950">Koleksi Game Kamu</h2>
                <p class="mt-1 text-sm text-ink-600">Daftar semua game yang sudah kamu amankan di library.</p>
            </div>
            <div class="rounded-full border border-sand-200 bg-ember-25 px-4 py-2 text-sm font-semibold text-ink-600">
                {{ $stats['total'] }} Game Tersimpan
            </div>
        </div>

        @if ($games->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="mx-auto max-w-md">
                    <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-[1.75rem] bg-ember-50 text-4xl shadow-sm">🎮</div>
                    <h3 class="text-2xl font-bold text-ink-950">Belum ada game</h3>
                    <p class="mt-3 text-sm leading-7 text-ink-600">Mulai isi koleksi dengan menambahkan game pertama Anda. Setelah itu dashboard ini akan otomatis menampilkan ringkasan statistik dan daftar katalog.</p>
                    <a href="{{ route('games.create') }}" class="button-primary mt-6 bg-ember-500 hover:bg-ember-700">
                        Tambah Sekarang
                    </a>
                </div>
            </div>
        @else
            <div class="grid gap-4 p-4 md:hidden">
                @foreach ($games as $game)
                    <article class="soft-card p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-ink-950">{{ $game->name }}</h3>
                                <p class="mt-1 text-sm text-ink-500">Ditambahkan {{ $game->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="rounded-full bg-ember-50 px-3 py-1 text-xs font-bold text-ember-700">{{ number_format($game->rating, 1) }}/10</span>
                        </div>
                        <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.18em] text-ink-500">Genre</dt>
                                <dd class="mt-1 font-semibold text-ink-800">{{ $game->genre }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.18em] text-ink-500">Platform</dt>
                                <dd class="mt-1 font-semibold text-ink-800">{{ $game->platform }}</dd>
                            </div>
                        </dl>
                        <div class="mt-5 flex gap-2">
                            <a href="{{ route('games.edit', $game) }}" class="button-secondary flex-1 px-4 py-2.5 text-xs">
                                Edit
                            </a>
                            <form action="{{ route('games.destroy', $game) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus game ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-full border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-sand-200 text-left text-sm text-ink-800">
                    <thead class="bg-sand-100/70 text-xs font-bold uppercase tracking-[0.18em] text-ink-600">
                        <tr>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Genre</th>
                            <th class="px-6 py-4">Platform</th>
                            <th class="px-6 py-4">Rating</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-200/80">
                        @foreach ($games as $game)
                            <tr class="transition hover:bg-white/90">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-ink-950">{{ $game->name }}</div>
                                    <div class="mt-1 text-xs text-ink-500">Ditambahkan {{ $game->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4">{{ $game->genre }}</td>
                                <td class="px-6 py-4">{{ $game->platform }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-ember-50 px-3 py-1 text-xs font-bold text-ember-700">{{ number_format($game->rating, 1) }}/10</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('games.edit', $game) }}" class="button-secondary px-4 py-2 text-xs">
                                            Edit
                                        </a>
                                        <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm('Hapus game ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-layouts.app>