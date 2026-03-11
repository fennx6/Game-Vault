<x-layouts.app :title="'Tambah Game'">
    <section class="grid gap-6 xl:grid-cols-[0.9fr_1.35fr] xl:items-start">
        <aside class="glass-panel p-6 md:p-8">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-ember-700">Entry Baru</p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-ink-950">Tambah ke Koleksi</h1>
            <p class="mt-4 text-sm leading-7 text-ink-600">Baru aja tamat atau baru beli game baru? Catat di sini biar nggak lupa.</p>

            <div class="mt-8 space-y-4">
                <div class="soft-card p-4">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ink-500">Detail Game</p>
                    <ul class="mt-3 space-y-2 text-sm text-ink-600">
                        <li>Nama game</li>
                        <li>Genre</li>
                        <li>Platform</li>
                        <li>Rating skala (0-10)</li>
                    </ul>
                </div>
                <div class="rounded-[1.5rem] border border-skyline-100 bg-skyline-100/50 p-4 text-sm leading-7 text-ink-600">
                    Data yang rapi bikin library kamu makin enak dilihat dan gampang dicari.
                </div>
            </div>
        </aside>

        <section class="glass-panel p-6 md:p-8">
            <form action="{{ route('games.store') }}" method="POST">
                @csrf
                @include('games._form')
            </form>
        </section>
    </section>
</x-layouts.app>