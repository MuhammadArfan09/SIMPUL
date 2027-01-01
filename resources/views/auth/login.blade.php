<x-guest-layout>
    <h1 class="mb-5 text-xl font-extrabold">Masuk</h1>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="rounded border-garis text-hijau focus:ring-hijau">
            Ingat saya
        </label>
        <x-primary-button class="w-full">Masuk</x-primary-button>
    </form>

    <p class="mt-5 text-sm">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-hijau underline">Daftar</a></p>
</x-guest-layout>