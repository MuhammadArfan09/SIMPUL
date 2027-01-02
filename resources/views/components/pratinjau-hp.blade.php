@php($username = auth()->user()->profile?->username)

<div class="lg:sticky lg:top-6 lg:self-start">
    @if ($username)
        <div class="relative mx-auto w-full max-w-[300px] rounded-[3.25rem] bg-[#1B1B1D] p-3 shadow-2xl shadow-black/25">
            <span class="absolute -left-1 top-28 h-14 w-1 rounded-l bg-[#1B1B1D]"></span>
            <span class="absolute -right-1 top-36 h-20 w-1 rounded-r bg-[#1B1B1D]"></span>
            <div class="relative overflow-hidden rounded-[2.5rem]">
                <span class="absolute left-1/2 top-2.5 h-6 w-24 -translate-x-1/2 rounded-full bg-black"></span>
                <iframe src="{{ route('public-profile', ['username' => $username, 'pratinjau' => 1]) }}" {{ $attributes }}
                        title="Pratinjau halaman publik" class="block h-[580px] w-full bg-white"></iframe>
            </div>
        </div>
        <a href="{{ route('public-profile', $username) }}" target="_blank" class="mt-4 block text-center font-semibold text-hijau underline">Buka halaman publik</a>
    @else
        <p class="rounded-xl border border-garis bg-white p-5 text-abu">
            Buat username dulu agar pratinjau muncul.
            <a href="{{ route('profile-details.edit') }}" class="font-semibold text-hijau underline">Buka Profil</a>
        </p>
    @endif
</div>
