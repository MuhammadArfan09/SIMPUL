<x-app-layout>
    @php
        $pilihan = $profile->only(array_keys(\App\Models\Profile::OPTIONS));
        $warna = ['hijau' => '#1F5C46', 'bata' => '#B23A18', 'biru' => '#1D4E89'];
    @endphp

    <div x-data="{ pilihan: @js($pilihan) }" class="grid gap-10 lg:grid-cols-[1fr_300px]">
        <div>
            <h1 class="text-2xl font-extrabold">Tampilan</h1>
            @if (session('status'))
                <p role="status" class="mt-3 font-semibold text-hijau">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('appearance.update') }}" class="mt-6 space-y-6">
                @csrf @method('PUT')

                @foreach (['theme' => 'Tema', 'accent_color' => 'Warna aksen', 'button_style' => 'Model tombol', 'profile_layout' => 'Posisi profil'] as $field => $label)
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

                <p class="text-sm text-abu">Perubahan baru tersimpan setelah tombol Simpan ditekan.</p>
                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>

        <div class="lg:sticky lg:top-6 lg:self-start">
            <div class="mx-auto w-full max-w-[300px] rounded-[44px] border-[10px] border-tinta bg-tinta">
                <iframe title="Pratinjau halaman publik" class="h-[580px] w-full rounded-[34px] bg-white"
                    :src="'{{ route('public-profile', $profile->username) }}?' + new URLSearchParams(pilihan)"></iframe>
            </div>
            <a href="{{ route('public-profile', $profile->username) }}" target="_blank" class="mt-3 block text-center font-semibold text-hijau underline">Buka halaman publik</a>
        </div>
    </div>
</x-app-layout>