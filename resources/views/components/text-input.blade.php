@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-11 rounded-lg border-garis focus:border-hijau focus:ring-hijau']) }}>