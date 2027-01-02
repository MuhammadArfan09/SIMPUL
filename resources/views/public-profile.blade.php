@php
    $wall = $profile->wallpaper ? asset('storage/'.$profile->wallpaper) : null;
    $tema = $wall ? 'gelap' : $profile->theme;
    [$bg, $text, $card] = ['kertas' => ['#F7F6F2', '#17211D', '#FFFFFF'], 'putih' => ['#FFFFFF', '#17211D', '#FFFFFF'], 'gelap' => ['#121A17', '#F1F0EA', '#1C2622']][$tema];
    $dark = $tema === 'gelap';
    $text = $wall ? '#FFFFFF' : $text;
    $accent = ['hijau' => ['#1F5C46', '#7FC7A8'], 'bata' => ['#B23A18', '#F29A7E'], 'biru' => ['#1D4E89', '#94BDEB']][$profile->accent_color][$dark ? 1 : 0];
    $garis = $dark ? 'rgba(255,255,255,.3)' : 'rgba(23,33,29,.18)';
    $tombol = match ($profile->button_style) {
        'isi' => "background:$accent;border-color:$accent;color:".($dark ? '#121A17' : '#FFFFFF'),
        'hitam' => "background:#0F0F0F;border-color:$garis;color:#FFFFFF",
        'putih' => "background:#FFFFFF;border-color:$garis;color:#17211D",
        'kaca' => 'background:'.($dark ? 'rgba(255,255,255,.14)' : 'rgba(255,255,255,.55)').";border-color:$garis;color:$text;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px)",
        default => "background:$card;border-color:$accent;color:".($dark ? '#F1F0EA' : '#17211D'),
    };
    $sudut = match ($profile->button_style) { 'pil' => 'rounded-full', 'garis', 'isi' => 'rounded-lg', default => 'rounded-2xl' };
    $align = $profile->profile_layout === 'kiri' ? 'text-left' : 'text-center';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->user->name }} — SIMPUL</title>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,600,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    @if (request()->boolean('pratinjau'))
        <style>html { scrollbar-width: none }</style>
    @endif
</head>
<body class="font-sans antialiased" style="background: {{ $bg }}; color: {{ $text }}">
    @if ($wall)
        <div class="fixed inset-0 -z-10 bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)), url('{{ $wall }}')"></div>
    @endif
    <main class="mx-auto max-w-sm px-5 py-14">
        <div class="{{ $align }}">
            @if ($profile->avatar)
                <img src="{{ asset('storage/'.$profile->avatar) }}" alt="Foto {{ $profile->user->name }}" class="inline-block h-24 w-24 rounded-full object-cover">
            @endif
            <h1 class="mt-4 break-words text-2xl font-extrabold">{{ $profile->user->name }}</h1>
            <p class="text-sm">{{ '@'.$profile->username }}</p>
            @if ($profile->bio)
                <p class="mt-3 break-words">{{ $profile->bio }}</p>
            @endif
        </div>

        <ul class="mt-8 space-y-3">
            @forelse ($links as $link)
                <li>
                    <a href="{{ route('link.go', $link->id) }}" target="_blank" rel="noopener noreferrer"
                       class="flex min-h-14 items-center gap-3 border-2 px-4 py-3 group transition duration-300 ease-out hover:shadow-md active:scale-[0.99] {{ $sudut }}" style="{{ $tombol }}">
                        <x-ikon :platform="$link->platform" class="h-5 w-5 shrink-0" />
                        <span class="min-w-0 flex-1 break-words text-center font-semibold">{{ $link->title }}</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0 -translate-x-1 opacity-0 transition duration-300 ease-out motion-reduce:transition-none group-hover:translate-x-0 group-hover:opacity-100 group-focus-visible:translate-x-0 group-focus-visible:opacity-100"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </li>
            @empty
                <li class="text-center">Belum ada tautan.</li>
            @endforelse
        </ul>
        <p class="mt-10 text-center text-sm"><a href="{{ url('/') }}" class="font-semibold">simpul<span class="text-bata">.</span></a></p>
    </main>
</body>
</html>
