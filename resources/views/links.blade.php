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
            @php($err = $errors->getBag('edit'.$link->id))
            <li class="rounded-xl border border-garis bg-white p-4">
                <p class="font-semibold">{{ $link->title }}
                    @unless ($link->is_active) <span class="text-sm text-abu">(nonaktif)</span> @endunless
                </p>
                <p class="truncate text-sm text-abu">{{ $link->url }}</p>

                <div class="mt-2 flex flex-wrap gap-x-4">
                    @foreach (['naik' => 'Naik', 'turun' => 'Turun'] as $arah => $label)
                        @continue(($arah === 'naik' && $loop->parent->first) || ($arah === 'turun' && $loop->parent->last))
                        <form method="POST" action="{{ route('links.move', $link->id) }}">
                            @csrf @method('PATCH')
                            <button name="arah" value="{{ $arah }}" class="min-h-11 font-semibold">{{ $label }}</button>
                        </form>
                    @endforeach

                    <form method="POST" action="{{ route('links.toggle', $link->id) }}">
                        @csrf @method('PATCH')
                        <button class="min-h-11 font-semibold text-hijau">{{ $link->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>

                    <form method="POST" action="{{ route('links.destroy', $link->id) }}" onsubmit="return confirm('Hapus tautan ini?')">
                        @csrf @method('DELETE')
                        <button class="min-h-11 font-semibold text-red-700">Hapus</button>
                    </form>
                </div>

                <details @if($err->any()) open @endif>
                    <summary class="cursor-pointer py-2 font-semibold">Edit</summary>
                    <form method="POST" action="{{ route('links.update', $link->id) }}" class="space-y-3">
                        @csrf @method('PUT')
                        <x-text-input name="title" aria-label="Judul" class="w-full" :value="$err->any() ? old('title') : $link->title" required />
                        <x-text-input name="url" type="url" aria-label="Alamat" class="w-full" :value="$err->any() ? old('url') : $link->url" required />
                        <select name="platform" aria-label="Jenis" class="min-h-11 w-full rounded-lg border-garis">
                            @foreach (\App\Models\Link::PLATFORMS as $platform)
                                <option value="{{ $platform }}" @selected($link->platform === $platform)>{{ ucfirst($platform) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$err->all()" />
                        <x-primary-button>Simpan perubahan</x-primary-button>
                    </form>
                </details>
            </li>
        @empty
            <li class="text-abu">Belum ada tautan. Tambahkan yang pertama lewat form di atas.</li>
        @endforelse
    </ul>
        
</x-app-layout>