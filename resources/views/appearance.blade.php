<x-app-layout>
    @php($warna = ['hijau' => '#1F5C46', 'bata' => '#B23A18', 'biru' => '#1D4E89'])

    <div x-data="{ dasar: @js(route('public-profile', $profile->username)), pilihan: @js($profile->only(array_keys(\App\Models\Profile::OPTIONS))) }"
         class="grid max-w-5xl gap-10 lg:grid-cols-[1fr_300px]">
        <div class="min-w-0">
            <h1 class="text-2xl font-extrabold">Tampilan</h1>
            @if (session('status'))
                <p role="status" class="mt-3 font-semibold text-hijau">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('appearance.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                @csrf @method('PUT')

                <fieldset>
                    <legend class="font-semibold">Wallpaper</legend>
                    @if ($profile->wallpaper)
                        <img src="{{ asset('storage/'.$profile->wallpaper) }}" alt="Wallpaper saat ini" class="mt-2 h-32 w-20 rounded-lg object-cover">
                        <label class="flex min-h-11 items-center gap-2 text-sm">
                            <input type="checkbox" name="hapus_wallpaper" value="1" class="rounded border-garis text-hijau"> Hapus wallpaper ini
                        </label>
                    @endif
                    <input type="file" name="wallpaper" accept="image/jpeg,image/png,image/webp" aria-label="Pilih gambar wallpaper" class="mt-2 w-full">
                    <p class="mt-1 text-sm text-abu">JPG, PNG, atau WebP, maks. 2 MB. Muncul setelah disimpan. Selama wallpaper aktif, tema diabaikan dan teks menjadi terang.</p>
                    <x-input-error :messages="$errors->get('wallpaper')" class="mt-2" />
                </fieldset>

                @foreach (['theme' => 'Tema', 'accent_color' => 'Warna aksen', 'button_style' => 'Tombol', 'profile_layout' => 'Posisi profil'] as $field => $label)
                    <fieldset>
                        <legend class="font-semibold">{{ $label }}</legend>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach (\App\Models\Profile::OPTIONS[$field] as $option)
                                <label class="cursor-pointer">
                                    <input type="radio" name="{{ $field }}" value="{{ $option }}" x-model="pilihan.{{ $field }}" @checked($profile->$field === $option) class="peer sr-only">
                                    <span class="flex min-h-11 items-center gap-2 rounded-lg border-2 border-garis bg-white px-4 font-semibold peer-checked:border-hijau peer-focus-visible:ring-2 peer-focus-visible:ring-hijau">
                                        @if ($field === 'accent_color')
                                            <span class="h-4 w-4 rounded-full" style="background: {{ $warna[$option] }}"></span>
                                        @endif
                                        {{ ucfirst($option) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get($field)" class="mt-2" />
                    </fieldset>
                @endforeach

                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>

        <x-pratinjau-hp x-bind:src="dasar + '?pratinjau=1&' + new URLSearchParams(pilihan)" />
    </div>
</x-app-layout>
