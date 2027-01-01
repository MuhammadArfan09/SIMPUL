<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-11 items-center justify-center rounded-lg bg-hijau px-5 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-hijau focus:ring-offset-2']) }}>
    {{ $slot }}
</button>