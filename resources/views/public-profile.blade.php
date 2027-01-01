<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->user->name }} — SIMPUL</title>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,600,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-kertas font-sans text-tinta antialiased">
    <main class="mx-auto max-w-sm px-5 py-12">
        @if ($profile->avatar)
            <img src="{{ asset('storage/'.$profile->avatar) }}" alt="Foto {{ $profile->user->name }}" class="mx-auto h-24 w-24 rounded-full object-cover">
        @endif
        <h1 class="mt-4 text-center text-2xl font-extrabold">{{ $profile->user->name }}</h1>
        <p class="text-center text-sm text-abu">{{ '@'.$profile->username }}</p>
        @if ($profile->bio)
            <p class="mt-3 break-words text-center">{{ $profile->bio }}</p>
        @endif

        <ul class="ml-1 mt-8 space-y-3 border-l-2 border-hijau">
            @forelse ($links as $link)
                <li class="flex items-center">
                    <span class="-ml-[7px] h-3 w-3 shrink-0 rounded-full bg-bata"></span>
                    <a href="{{ route('link.go', $link->id) }}" target="_blank" rel="noopener noreferrer" class="ml-4 min-w-0 flex-1 rounded-lg border border-garis bg-white px-4 py-3 hover:border-hijau">
                        <span class="block break-words font-semibold">{{ $link->title }}</span>
                        <span class="block text-sm text-abu">{{ ucfirst($link->platform) }}</span>
                    </a>
                </li>
            @empty
                <li class="pl-4 text-abu">Belum ada tautan.</li>
            @endforelse
        </ul>

        <p class="mt-10 text-center text-sm"><a href="{{ url('/') }}" class="font-semibold">simpul<span class="text-bata">.</span></a></p>
    </main>
</body>
</html>