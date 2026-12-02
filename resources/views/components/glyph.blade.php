@props(['name'])

<svg {{ $attributes->merge(['width' => 20, 'height' => 20]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('calendar')<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>@break
        @case('chat')<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>@break
        @case('buildings')<path d="M4 21V5l9-2v18M13 9h7v12M3 21h18M8 8h1M8 12h1M8 16h1M16 13h1M16 17h1"/>@break
        @case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>@break
        @case('x')<path d="M6 6l12 12M18 6L6 18"/>@break
        @case('check')<path d="M5 12.5l4.5 4.5L19 7"/>@break
        @case('arrow-up-right')<path d="M7 17L17 7M8 7h9v9"/>@break
        @case('arrow-right')<path d="M4 12h16M14 6l6 6-6 6"/>@break
        @case('arrow-down-right')<path d="M7 7l10 10M17 8v9H8"/>@break
        @case('arrow-counter-clockwise')<path d="M4 4v5h5"/><path d="M4.6 9A8 8 0 1 1 6 17.6"/>@break
        @case('chevron-left')<path d="M15 5l-7 7 7 7"/>@break
        @case('chevron-right')<path d="M9 5l7 7-7 7"/>@break
        @case('quotes')<path fill="currentColor" stroke="none" d="M10 8c-3 0-5 2-5 5v5h5v-5H7.5c0-1.5 1-3 2.5-3zM19 8c-3 0-5 2-5 5v5h5v-5h-2.5c0-1.5 1-3 2.5-3z"/>@break
        @case('send')<path d="M21 3L10 14M21 3l-7 18-4-7-7-4z"/>@break
        @case('copy')<rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/>@break
        @case('play-circle')<circle cx="12" cy="12" r="9"/><path d="M10 8.5l5.5 3.5-5.5 3.5z"/>@break
        @case('piggy-bank')<path d="M19 11.5c0-3.6-3.1-6.5-7-6.5S5 7.9 5 11.5c0 2 1 3.8 2.6 5L8 20h3v-2h2v2h3l.5-3.3c.9-.6 1.6-1.4 2-2.2H21v-3h-2z"/><path d="M15 10h.01M3 9.5c0 1.1.9 2 2 2M10 5.2V4"/>@break
        @case('tooth')<path d="M7.5 3C5 3 3.5 5 3.5 7.5c0 3 1.5 4.5 2 7 .6 3 1 6.5 2.5 6.5s1.5-4 4-4 2.5 4 4 4 1.9-3.5 2.5-6.5c.5-2.5 2-4 2-7C20.5 5 19 3 16.5 3c-2 0-2.8 1-4.5 1s-2.5-1-4.5-1z"/>@break
        @case('calculator')<rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M8.5 6.5h7v3h-7zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/>@break
        @case('wrench')<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/>@break
        @case('package')<path d="M21 7.5l-9-4.5-9 4.5v9l9 4.5 9-4.5z"/><path d="M3 7.5l9 4.5 9-4.5M12 12v9M7.5 5.2l9 4.6"/>@break
        @case('whatsapp')<path d="M3.5 20.5l1.4-4.2a8.5 8.5 0 1 1 3 3z"/><path d="M9 8.5c0 3.6 2.9 6.5 6.5 6.5l1-1.6-2.2-1-1 1c-1.2-.4-2.3-1.5-2.7-2.7l1-1-1-2.2z"/>@break
        @case('envelope')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6 8.5-6"/>@break
        @case('messenger')<path d="M12 3c-5 0-9 3.7-9 8.4 0 2.6 1.2 4.9 3.2 6.4V21l2.9-1.6c.9.3 1.9.4 2.9.4 5 0 9-3.7 9-8.4S17 3 12 3z"/><path d="M7.5 13.5l3.2-3.4 2.6 2.2 3.2-3.4-3.2 3.4-2.6-2.2z"/>@break
        @case('address-book')<rect x="5.5" y="3" width="15" height="18" rx="2"/><circle cx="13" cy="10" r="2.5"/><path d="M9 16.5c.8-1.7 2.3-2.5 4-2.5s3.2.8 4 2.5M3 7h3M3 12h3M3 17h3"/>@break
        @case('device-mobile')<rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M10.5 18h3"/>@break
        @case('bell-ringing')<path d="M6 16v-5a6 6 0 0 1 12 0v5l1.5 2h-15z"/><path d="M10 21h4M3 8a8 8 0 0 1 2.5-4.5M21 8a8 8 0 0 0-2.5-4.5"/>@break
    @endswitch
</svg>
