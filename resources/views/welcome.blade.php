<x-landing-layout>
    <section class="mx-auto grid max-w-5xl gap-12 px-5 py-16 md:grid-cols-2 md:items-center md:py-24">
        <div>
            <h1 class="text-4xl font-extrabold leading-tight md:text-5xl">
                Semua tautanmu, diikat jadi satu.
            </h1>
            <p class="mt-4 max-w-md text-abu">
                SIMPUL sedang dibangun untuk mengumpulkan media sosial dan portofoliomu di satu halaman.
            </p>
            @guest
                <a href="{{ route('register') }}" class="mt-8 inline-flex min-h-11 items-center rounded-lg bg-hijau px-5 font-semibold text-white">
                    Buat akun
                </a>
            @endguest
        </div>

        <figure class="mx-auto w-full max-w-xs">
            <div class="rounded-xl border border-garis bg-white p-6">
                <p class="text-lg font-extrabold">Nadia Putri</p>
                <p class="text-sm text-abu">Mahasiswa desain dan ilustrator</p>

                <ul class="ml-1 mt-6 space-y-3 border-l-2 border-hijau">
                    @foreach (['Portofolio', 'Instagram', 'LinkedIn'] as $tautan)
                        <li class="flex items-center">
                            <span class="-ml-[7px] h-3 w-3 rounded-full bg-bata"></span>
                            <span class="ml-4 flex-1 rounded-lg border border-garis px-4 py-3 font-semibold">{{ $tautan }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <figcaption class="mt-3 text-center text-sm text-abu">Contoh tampilan (data demo)</figcaption>
        </figure>
    </section>
    <section class="border-t border-garis">
    <div class="mx-auto max-w-5xl px-5 py-16 md:py-24">
        <h2 class="text-2xl font-extrabold md:text-3xl">Cukup bagikan satu alamat</h2>
        <p class="mt-3 max-w-lg text-abu">
            Tidak perlu mengirim tautan satu per satu. Fitur berikut sedang dikembangkan.
        </p>

        <dl class="mt-10 divide-y divide-garis border-y border-garis">
            @foreach ([
                'Kelola tautan' => 'Tambah, ubah, urutkan, dan sembunyikan tautan.',
                'Halaman publik' => 'Satu alamat berisi foto, bio, dan tautanmu.',
                'Tampilan' => 'Pilih tema, warna aksen, dan model tombol.',
                'Statistik' => 'Lihat jumlah kunjungan profil dan klik tautan.',
            ] as $judul => $isi)
                <div class="grid gap-1 py-5 md:grid-cols-3">
                    <dt class="font-semibold">{{ $judul }}</dt>
                    <dd class="text-abu md:col-span-2">{{ $isi }}</dd>
                </div>
            @endforeach
        </dl>

        @guest
            <p class="mt-4 max-w-md text-abu">
                Kumpulkan media sosial dan portofoliomu di satu halaman, lalu bagikan lewat satu alamat.
            </p>
            <a href="{{ route('register') }}" class="mt-4 inline-flex min-h-11 items-center rounded-lg bg-hijau px-5 font-semibold text-white">
                Daftar
            </a>
        @endguest
    </div>
</section>
</x-landing-layout>