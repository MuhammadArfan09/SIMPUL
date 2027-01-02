<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMPUL — Satu tempat, semua terhubung</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,600,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-kertas font-sans text-tinta antialiased">
    <header class="border-b border-garis">
        <nav class="mx-auto flex max-w-5xl items-center justify-between px-5 py-3">
            <a href="{{ url('/') }}" class="text-xl font-extrabold">
                simpul<span class="text-bata">.</span>
            </a>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-lg bg-hijau transition duration-300 ease-out hover:brightness-110 px-4 font-semibold text-white">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center px-3 font-semibold">Masuk</a>
                    <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center rounded-lg bg-hijau transition duration-300 ease-out hover:brightness-110 px-4 font-semibold text-white">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>{{ $slot }}</main>
    <footer class="border-t border-garis">
    <p class="mx-auto max-w-5xl px-5 py-8 text-sm text-abu">
        &copy; {{ date('Y') }} SIMPUL. Satu tempat, semua terhubung.
    </p>
</footer>
</body>
</html>