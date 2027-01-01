<x-guest-layout>
    <h1 class="mb-5 text-xl font-extrabold">Buat akun</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        @foreach ([
            ['name', 'Nama', 'text', 'name'],
            ['email', 'Email', 'email', 'username'],
            ['password', 'Password', 'password', 'new-password'],
            ['password_confirmation', 'Ulangi password', 'password', 'new-password'],
        ] as [$field, $label, $type, $autocomplete])
            <div>
                <x-input-label :for="$field" :value="$label" />
                <x-text-input :id="$field" :name="$field" :type="$type" :autocomplete="$autocomplete"
                    :value="$type === 'password' ? null : old($field)" class="mt-1 w-full" required />
                <x-input-error :messages="$errors->get($field)" class="mt-2" />
            </div>
        @endforeach
        <x-primary-button class="w-full">Daftar</x-primary-button>
    </form>

    <p class="mt-5 text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-hijau underline">Masuk</a></p>
</x-guest-layout>