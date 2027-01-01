<x-app-layout>
    <h1 class="text-2xl font-extrabold">Tautan</h1>

    @if (session('status'))
        <p role="status" class="mt-3 font-semibold text-hijau">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('links.store') }}" class="mt-6 max-w-lg space-y-4">
        @csrf
        <div>
            <x-input-label for="title" value="Judul" />
            <x-text-input id="title" name="title" class="mt-1 w-full" :value="old('title')" maxlength="60" required />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="url" value="Alamat (diawali https://)" />
            <x-text-input id="url" name="url" type="url" class="mt-1 w-full" :value="old('url')" required />
            <x-input-error :messages="$errors->get('url')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="platform" value="Jenis" />
            <select id="platform" name="platform" class="mt-1 min-h-11 w-full rounded-lg border-garis">
                @foreach (\App\Models\Link::PLATFORMS as $platform)
                    <option value="{{ $platform }}" @selected(old('platform') === $platform)>{{ ucfirst($platform) }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('platform')" class="mt-2" />
        </div>
        <x-primary-button>Tambah tautan</x-primary-button>
    </form>

    <ul class="mt-10 max-w-lg space-y-3">
        @forelse ($links as $link)
            <li class="flex items-center gap-3 rounded-xl border border-garis bg-white p-4">
                <div class="min-w-0 flex-1">
                    <p class="font-semibold">{{ $link->title }}</p>
                    <p class="truncate text-sm text-abu">{{ $link->url }}</p>
                </div>
                <form method="POST" action="{{ route('links.destroy', $link->id) }}" onsubmit="return confirm('Hapus tautan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="min-h-11 px-3 font-semibold text-red-700">Hapus</button>
                </form>
            </li>
        @empty
            <li class="text-abu">Belum ada tautan. Tambahkan yang pertama lewat form di atas.</li>
        @endforelse
    </ul>
</x-app-layout>