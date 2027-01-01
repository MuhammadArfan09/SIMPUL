<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — SIMPUL</title>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,600,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-kertas font-sans text-tinta antialiased">
    <div class="min-h-screen md:flex">
        <aside class="border-b border-garis bg-white p-4 md:w-60 md:shrink-0 md:border-b-0 md:border-r">
            <a href="{{ url('/') }}" class="text-xl font-extrabold">simpul<span class="text-bata">.</span></a>

            <nav class="mt-4 flex flex-wrap gap-1 md:mt-8 md:flex-col">
                @foreach (['dashboard' => 'Ringkasan', 'profile-details.edit' => 'Profil', 'links.index' => 'Tautan', 'profile.edit' => 'Pengaturan akun'] as $route => $label)
                    <a href="{{ route($route) }}"
                       @class([
                           'flex min-h-11 items-center rounded-lg px-3 font-semibold',
                           'bg-hijau text-white' => request()->routeIs($route),
                           'text-abu hover:bg-kertas' => ! request()->routeIs($route),
                       ])>
                        {{ $label }}
                    </a>
                @endforeach

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex min-h-11 w-full items-center rounded-lg px-3 font-semibold text-abu hover:bg-kertas">Keluar</button>
                </form>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 p-5 md:p-10">
            @isset($header)
                <header class="mb-6">{{ $header }}</header>
            @endisset
            {{ $slot }}
        </main>
    </div>
</body>
</html>