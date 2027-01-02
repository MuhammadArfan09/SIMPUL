<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-11 items-center justify-center rounded-lg bg-hijau transition duration-300 ease-out hover:brightness-110 px-5 font-semibold text-white focus:outline-none focus:ring-2 focus:ring-hijau focus:ring-offset-2']) }}>
    {{ $slot }}
</button>