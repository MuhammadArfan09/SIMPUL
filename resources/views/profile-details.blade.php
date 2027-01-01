<x-app-layout>
    <h1 class="text-2xl font-extrabold">Profil</h1>

    @if (session('status'))
        <p role="status" class="mt-3 font-semibold text-hijau">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('profile-details.update') }}" enctype="multipart/form-data" class="mt-6 max-w-lg space-y-4">
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="username" value="Username" />
            <x-text-input id="username" name="username" class="mt-1 w-full" :value="old('username', $profile?->username)" required />
            <p class="mt-1 text-sm text-abu">3–30 karakter: huruf, angka, atau garis bawah.</p>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="bio" value="Bio (opsional)" />
            <textarea id="bio" name="bio" maxlength="160" rows="3" class="mt-1 w-full rounded-lg border-garis focus:border-hijau focus:ring-hijau">{{ old('bio', $profile?->bio) }}</textarea>
            <x-input-error :messages="$errors->get('bio')" class="mt-2" />
        </div>

        <div>
            @if ($profile?->avatar)
                <img src="{{ asset('storage/'.$profile->avatar) }}" alt="Foto profil" class="mb-3 h-20 w-20 rounded-full object-cover">
            @endif
            <x-input-label for="avatar" value="Foto profil (JPG, PNG, atau WebP, maks. 2 MB)" />
            <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full">
            <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
        </div>

        <x-primary-button>Simpan</x-primary-button>
    </form>
</x-app-layout>