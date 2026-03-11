@php
    $isEditing = isset($game);
@endphp

<div>
    <div class="mb-8 flex flex-col gap-4 border-b border-sand-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-ember-700">{{ $isEditing ? 'Perbarui Koleksi' : 'Detail Koleksi Kamu.' }}</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-ink-950">{{ $isEditing ? 'Edit informasi game' : 'Lengkapi detail game baru' }}</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-ink-600">Isi detail gamenya di bawah ya. Semakin lengkap, makin enak dilihat di katalog nanti.</p>
        </div>
        <div class="rounded-full border border-sand-200 bg-white/80 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-ink-500">
            Lengkapi Form
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-[1.5rem] border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali input Anda.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="name" class="mb-2 block text-sm font-semibold text-ink-800">Nama Game</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $game->name ?? '') }}"
            class="input-field"
            placeholder="Contoh: Elden Ring"
            required
        >
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
        </div>

        <div>
            <label for="genre" class="mb-2 block text-sm font-semibold text-ink-800">Genre</label>
            <input
                id="genre"
                name="genre"
                type="text"
                value="{{ old('genre', $game->genre ?? '') }}"
                class="input-field"
                placeholder="Action RPG"
                required
            >
            @error('genre')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="platform" class="mb-2 block text-sm font-semibold text-ink-800">Platform</label>
            <input
                id="platform"
                name="platform"
                type="text"
                value="{{ old('platform', $game->platform ?? '') }}"
                class="input-field"
                placeholder="PC, PlayStation 5"
                required
            >
            @error('platform')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="rating" class="mb-2 block text-sm font-semibold text-ink-800">Rating</label>
            <div class="grid gap-4 lg:grid-cols-[1fr_220px]">
                <div>
                    <input
                        id="rating"
                        name="rating"
                        type="number"
                        min="0"
                        max="10"
                        step="0.1"
                        value="{{ old('rating', $game->rating ?? '') }}"
                        class="input-field"
                        placeholder="8.5"
                        required
                    >
                    @error('rating')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="rounded-[1.5rem] border border-ember-100 bg-ember-50/80 p-4 text-sm leading-7 text-ink-600">
                    Masukkan rating skala <span class="font-semibold text-ink-950">0 sampai 10</span>. Angka desimal seperti <span class="font-semibold text-ink-950">8.5</span> diperbolehkan.
                </div>
            </div>
        </div>

        <div class="md:col-span-2 flex flex-col gap-3 border-t border-sand-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-ink-600">
                {{ $isEditing ? 'Perubahan akan langsung memperbarui tampilan katalog.' : 'Data kamu bakal langsung tersimpan aman di library.' }}
            </p>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('games.index') }}" class="button-secondary">
                    Kembali
                </a>
                <button type="submit" class="button-primary">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Simpan ke Library' }}
                </button>
            </div>
        </div>
    </div>
</div>
</div>