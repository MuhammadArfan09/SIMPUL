@props(['platform'])
<svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($platform)
        @case('instagram') <rect x="3" y="7" width="18" height="13" rx="2"/><circle cx="12" cy="13.5" r="3.5"/><path d="M8 7l1.5-3h5L16 7"/> @break
        @case('github') <path d="M8 7l-5 5 5 5M16 7l5 5-5 5"/> @break
        @case('whatsapp') <path d="M4 5h16v11H10l-6 4z"/> @break
        @case('youtube') <path d="M7 5l12 7-12 7z"/> @break
        @case('tiktok') <path d="M9 18V5l10-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="16" cy="16" r="3"/> @break
        @case('linkedin') <circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 4-7 8-7s7 2 8 7"/> @break
        @case('portofolio') <rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V4h6v3M3 13h18"/> @break
        @default <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>
    @endswitch
</svg>