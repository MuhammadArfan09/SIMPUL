<x-app-layout>
    <h1 class="text-2xl font-extrabold">Analitik</h1>
    <p class="mt-4">Kunjungan profil: <strong>{{ $visits }}</strong></p>
    <p class="text-sm text-abu">Dihitung per pemuatan halaman. Kunjunganmu sendiri saat login tidak dihitung.</p>

    <ul class="mt-6 max-w-lg divide-y divide-garis">
        @forelse ($links as $link)
            <li class="flex justify-between gap-4 py-3">
                <span>{{ $link->title }}
                    @if ($loop->first && $link->clicks_count > 0) <span class="text-sm text-hijau">(paling banyak diklik)</span> @endif
                </span>
                <strong>{{ $link->clicks_count }} klik</strong>
            </li>
        @empty
            <li class="text-abu">Belum ada tautan.</li>
        @endforelse
    </ul>
</x-app-layout>