<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMPUL</title>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,600,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-kertas font-sans text-tinta antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-sm flex-col justify-center px-5 py-10">
        <a href="{{ url('/') }}" class="mb-6 text-2xl font-extrabold">
            simpul<span class="text-bata">.</span>
        </a>
        <div class="rounded-xl border border-garis bg-white p-6">
            {{ $slot }}
        </div>
    </main>
</body>
</html>