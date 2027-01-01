@php
    [$bg, $text, $card] = ['kertas' => ['#F7F6F2', '#17211D', '#FFFFFF'], 'putih' => ['#FFFFFF', '#17211D', '#FFFFFF'], 'gelap' => ['#121A17', '#F1F0EA', '#1C2622']][$profile->theme];
    $dark = $profile->theme === 'gelap';
    $accent = ['hijau' => ['#1F5C46', '#7FC7A8'], 'bata' => ['#B23A18', '#F29A7E'], 'biru' => ['#1D4E89', '#94BDEB']][$profile->accent_color][$dark ? 1 : 0];
    $solid = $profile->button_style === 'isi';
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
</head>
<body class="font-sans antialiased" style="background: {{ $bg }}; color: {{ $text }}">
    <main class="mx-auto max-w-sm px-5 py-12">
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

        <ul class="ml-1 mt-8 space-y-3 border-l-2" style="border-color: {{ $accent }}">
            @forelse ($links as $link)
                <li class="flex items-center">
                    <span class="-ml-[7px] h-3 w-3 shrink-0 rounded-full" style="background: {{ $accent }}"></span>
                    <a href="{{ route('link.go', $link->id) }}" target="_blank" rel="noopener noreferrer"
                       class="ml-4 flex min-w-0 flex-1 items-center gap-3 border-2 px-4 py-3 {{ $profile->button_style === 'pil' ? 'rounded-full' : 'rounded-lg' }}"
                       style="border-color: {{ $accent }}; background: {{ $solid ? $accent : $card }}; color: {{ $solid ? ($dark ? '#121A17' : '#FFFFFF') : $text }}">
                        <x-ikon :platform="$link->platform" class="h-5 w-5 shrink-0" />
                        <span class="min-w-0">
                            <span class="block break-words font-semibold">{{ $link->title }}</span>
                            <span class="block text-sm">{{ ucfirst($link->platform) }}</span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="pl-4">Belum ada tautan.</li>
            @endforelse
        </ul>

        <p class="mt-10 text-center text-sm">
            <a href="{{ url('/') }}" class="font-semibold">simpul<span class="text-bata">.</span></a>
        </p>
    </main>
</body>
</html>