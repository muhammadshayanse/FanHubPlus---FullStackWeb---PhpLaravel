@props(['name' => 'sparkles', 'class' => 'h-4 w-4'])

<svg {{ $attributes->class([$class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('heart')
            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
            @break
        @case('thumb-up')
            <path d="M7 10v11H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3Zm0 0 4-8a3 3 0 0 1 2 3v5h5.2a2.5 2.5 0 0 1 2.45 3l-1.4 7a2.5 2.5 0 0 1-2.45 2H7" />
            @break
        @case('thanks')
            <path d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.6-7 10-7 10Z" /><path d="m8.8 12 2.1 2.1 4.3-4.3" />
            @break
        @case('inbox')
            <path d="M4 4h16l2 11v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-4L4 4Z" /><path d="M2 15h6l2 3h4l2-3h6" />
            @break
        @case('bookmark')
            <path d="M6 4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18l-6-4-6 4V4Z" />
            @break
        @case('search')
            <circle cx="10.8" cy="10.8" r="6.8" /><path d="m16 16 4.5 4.5" />
            @break
        @case('alert')
            <path d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.6L13.7 3.9a2 2 0 0 0-3.4 0Z" /><path d="M12 9v4m0 3h.01" />
            @break
        @case('wifi')
            <path d="M5 9.5a11 11 0 0 1 14 0M8 13a6.5 6.5 0 0 1 8 0m-5 3.5a2 2 0 0 1 2 0M12 20h.01" />
            @break
        @case('film')
            <rect x="3" y="3" width="18" height="18" rx="2" /><path d="M7 3v4m5-4v4m5-4v4M7 17v4m5-4v4m5-4v4M3 7h4m10 0h4M3 17h4m10 0h4" />
            @break
        @case('palette')
            <path d="M12 3a9 9 0 1 0 0 18h1.2a2 2 0 0 0 1.4-3.4 1.8 1.8 0 0 1 1.3-3.1H18a3 3 0 0 0 3-3c0-4.7-4-8.5-9-8.5Z" /><path d="M7.5 11h.01M10 7.5h.01M15 8h.01" />
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18m-13 4h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01" />
            @break
        @case('community')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m17 0v-2a4 4 0 0 0-3-3.9M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm11-4a4 4 0 0 1-3 3.9" />
            @break
        @case('pin')
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" />
            @break
        @case('fire')
            <path d="M12 22a7 7 0 0 0 7-7c0-3.2-2-5.2-4-7-.3 2-1.5 3-2 3-1-3-3-6-6-8 .5 4-2 7.5-2 12a7 7 0 0 0 7 7Z" /><path d="M12 22a3.5 3.5 0 0 0 3.5-3.5c0-1.5-1-2.7-2.5-4-.3 1.4-1.2 2.1-1.8 2.1-.4-1.1-1.1-2-2-2.8 0 1.7-1 2.9-1 4.7A3.5 3.5 0 0 0 12 22Z" />
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" />
            @break
        @default
            <path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Zm7 12 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" />
    @endswitch
</svg>
