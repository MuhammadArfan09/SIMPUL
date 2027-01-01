<x-app-layout>
    <h1 class="text-2xl font-extrabold">Tampilan</h1>
    @if (session('status'))
        <p role="status" class="mt-3 font-semibold text-hijau">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('appearance.update') }}" class="mt-6 max-w-sm space-y-4">
        @csrf @method('PUT')
        @foreach (['theme' => 'Tema', 'accent_color' => 'Warna aksen', 'button_style' => 'Model tombol', 'profile_layout' => 'Posisi profil'] as $field => $label)
            <div>
                <x-input-label :for="$field" :value="$label" />
                <select id="{{ $field }}" name="{{ $field }}" class="mt-1 min-h-11 w-full rounded-lg border-garis">
                    @foreach (\App\Models\Profile::OPTIONS[$field] as $option)
                        <option value="{{ $option }}" @selected(old($field, $profile->$field) === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get($field)" class="mt-2" />
            </div>
        @endforeach
        <x-primary-button>Simpan</x-primary-button>
    </form>

    <a href="{{ route('public-profile', $profile->username) }}" class="mt-4 inline-block font-semibold text-hijau underline">Lihat hasilnya</a>
</x-app-layout>