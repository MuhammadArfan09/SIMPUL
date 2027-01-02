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
                <a href="{{ route('register') }}" class="mt-8 inline-flex min-h-11 items-center rounded-lg bg-hijau transition duration-300 ease-out hover:brightness-110 px-5 font-semibold text-white">
                    Buat akun
                </a>
            @endguest
        </div>

        <figure class="mx-auto w-full max-w-sm">
            <div class="overflow-hidden rounded-2xl border border-[#2B3932] bg-[#121A17] p-6 text-[#F1F0EA] shadow-2xl">

                {{-- Header --}}
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium tracking-wide text-[#91A399]">
                        simpul.id/u/profil
                    </span>

                    <span class="flex items-center gap-2 text-[11px] text-[#91A399]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#8EBDA3]"></span>
                        Available online
                    </span>
                </div>

                {{-- Profile --}}
                <div class="mt-10">

                    <h2 class="mt-5 text-3xl font-bold tracking-tight">
                        Arfan Nichol<span class="text-[#8EBDA3]">.</span>
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-[#A8B6AD]">
                        Programmer, Innovator, Learner.
                    </p>

                    <p class="mt-4 max-w-[280px] text-sm leading-6 text-[#D0D8D2]">
                        Sedang membangun sesuatu di dunia digital. Berikut beberapa tempat untuk menemukan karya dan aktivitas saya.
                    </p>
                </div>

                {{-- Links --}}
                <div class="mt-8">
                    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#82958A]">
                        Explore my space
                    </p>

                    <ul class="space-y-2">
                        @foreach ([
                            ['portofolio', 'Portofolio', 'Proyek dan karya saya'],
                            ['github', 'GitHub', 'Kode dan eksperimen'],
                            ['instagram', 'Instagram', 'Cerita di luar layar'],
                        ] as [$platform, $nama, $deskripsi])
                            <li>
                                <a href="#"
                                class="group flex items-center gap-3 rounded-xl border border-[#2B3932] bg-[#19231E] p-4 transition duration-200 hover:border-[#718F7D] hover:bg-[#202E26]">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#26372D] text-[#A8CEB5]">
                                        <x-ikon :platform="$platform" class="h-5 w-5" />
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-[#F1F0EA]">
                                            {{ $nama }}
                                        </span>
                                        <span class="mt-0.5 block text-xs text-[#91A399]">
                                            {{ $deskripsi }}
                                        </span>
                                    </div>

                                    <span class="text-lg text-[#718F7D] transition-transform group-hover:translate-x-1">
                                        →
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Footer --}}
                <div class="mt-7 flex items-center justify-between border-t border-[#2B3932] pt-5">
                    <span class="text-[11px] tracking-wide text-[#82958A]">
                        © {{ date('Y') }} Arfan Nichol
                    </span>
                    <span class="text-[11px] font-medium text-[#A8CEB5]">
                        Made with Simpul.
                    </span>
                </div>
            </div>

            <figcaption class="mt-4 text-center text-xs text-abu">
                Preview halaman profil Simpul
            </figcaption>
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
            <a href="{{ route('register') }}" class="mt-4 inline-flex min-h-11 items-center rounded-lg bg-hijau transition duration-300 ease-out hover:brightness-110 px-5 font-semibold text-white">
                Daftar
            </a>
        @endguest
    </div>
</section>
</x-landing-layout>