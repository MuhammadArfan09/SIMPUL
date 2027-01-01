<x-app-layout>
    <h1 class="text-2xl font-extrabold">Halo, {{ auth()->user()->name }}</h1>

    <dl class="mt-6 max-w-lg rounded-xl border border-garis bg-white p-6">
        <dt class="text-sm text-abu">Email</dt>
        <dd class="break-all font-semibold">{{ auth()->user()->email }}</dd>
        <dt class="mt-4 text-sm text-abu">Bergabung sejak</dt>
        <dd class="font-semibold">{{ auth()->user()->created_at->translatedFormat('j F Y') }}</dd>
    </dl>
    @if ($username = auth()->user()->profile?->username)
        <a href="{{ route('public-profile', $username) }}" class="mt-4 inline-flex min-h-11 items-center font-semibold text-hijau underline">Lihat halaman publik</a>
    @else
        <a href="{{ route('profile-details.edit') }}" class="mt-4 inline-flex min-h-11 items-center font-semibold text-hijau underline">Buat username untuk halaman publikmu</a>
    @endif
</x-app-layout>