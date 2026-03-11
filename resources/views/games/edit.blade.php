<x-layouts.app :title="'Edit Game'">
    <section class="grid gap-6 xl:grid-cols-[0.9fr_1.35fr] xl:items-start">
        <aside class="glass-panel p-6 md:p-8">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-ember-700">Edit Data</p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-ink-950">Perbarui detail game</h1>
            <p class="mt-4 text-sm leading-7 text-ink-600">Sesuaikan data untuk menjaga katalog tetap akurat dan enak dilihat. Perubahan akan langsung tercermin di dashboard utama setelah disimpan.</p>

            <div class="mt-8 space-y-4">
                <div class="soft-card p-4">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ink-500">Sedang diedit</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink-950">{{ $game->name }}</h2>
                    <p class="mt-2 text-sm leading-7 text-ink-600">{{ $game->genre }} • {{ $game->platform }} • {{ number_format($game->rating, 1) }}/10</p>
                </div>
                <div class="rounded-[1.5rem] border border-ember-100 bg-ember-50/70 p-4 text-sm leading-7 text-ink-600">
                    Gunakan penamaan dan format rating yang konsisten agar pengalaman pengguna tetap terasa profesional.
                </div>
            </div>
        </aside>

        <section class="glass-panel p-6 md:p-8">
            <form action="{{ route('games.update', $game) }}" method="POST">
                @csrf
                @method('PUT')
                @include('games._form', ['game' => $game])
            </form>
        </section>
    </section>
</x-layouts.app>