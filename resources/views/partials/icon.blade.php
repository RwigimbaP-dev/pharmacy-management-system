@php
    $name = $name ?? 'grid';
    $cls = $class ?? 'w-5 h-5';
@endphp

@switch($name)
    @case('grid')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <rect x="3" y="3" width="7.5" height="7.5" rx="1.8"/>
            <rect x="13.5" y="3" width="7.5" height="7.5" rx="1.8"/>
            <rect x="3" y="13.5" width="7.5" height="7.5" rx="1.8"/>
            <rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.8"/>
        </svg>
        @break

    @case('capsule')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <rect x="2.5" y="9" width="19" height="6" rx="3" transform="rotate(-38 12 12)"/>
            <line x1="10.2" y1="7.2" x2="13.8" y2="16.8" transform="rotate(-38 12 12)"/>
        </svg>
        @break

    @case('doctor')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <path d="M6 4v5a4 4 0 0 0 8 0V4"/>
            <path d="M17 8v3a5 5 0 0 1-10 0"/>
            <circle cx="19" cy="6" r="2"/>
        </svg>
        @break

    @case('users')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <circle cx="9" cy="8" r="3.2"/>
            <path d="M2.5 20a6.5 6.5 0 0 1 13 0"/>
            <circle cx="17.5" cy="9" r="2.5"/>
            <path d="M15.5 13.2A5.5 5.5 0 0 1 21.5 18.5"/>
        </svg>
        @break

    @case('calendar')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <rect x="3" y="5" width="18" height="16" rx="2.5"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
            <line x1="7.5" y1="2.5" x2="7.5" y2="6.5"/>
            <line x1="16.5" y1="2.5" x2="16.5" y2="6.5"/>
        </svg>
        @break

    @case('bag')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <path d="M6 8h12l-1 12.5a1.5 1.5 0 0 1-1.5 1.5h-8a1.5 1.5 0 0 1-1.5-1.5L6 8z"/>
            <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
        </svg>
        @break

    @case('chat')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v8A2.5 2.5 0 0 1 17.5 16H10l-4.5 4v-4H6.5A2.5 2.5 0 0 1 4 13.5v-8z"/>
        </svg>
        @break

    @case('chart')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <line x1="5" y1="21" x2="5" y2="11"/>
            <line x1="12" y1="21" x2="12" y2="6"/>
            <line x1="19" y1="21" x2="19" y2="14"/>
            <line x1="2.5" y1="21" x2="21.5" y2="21"/>
        </svg>
        @break

    @case('logout')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <path d="M9 21H5.5A1.5 1.5 0 0 1 4 19.5v-15A1.5 1.5 0 0 1 5.5 3H9"/>
            <line x1="20" y1="12" x2="9.5" y2="12"/>
            <polyline points="16 7.5 20 12 16 16.5"/>
        </svg>
        @break

    @case('search')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <circle cx="10.5" cy="10.5" r="6.5"/>
            <line x1="19.5" y1="19.5" x2="15.3" y2="15.3"/>
        </svg>
        @break

    @case('bell')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <path d="M6 10a6 6 0 0 1 12 0c0 4 1.5 5.5 1.5 5.5H4.5S6 14 6 10z"/>
            <path d="M10 19a2 2 0 0 0 4 0"/>
        </svg>
        @break

    @case('menu')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <line x1="3.5" y1="6.5" x2="20.5" y2="6.5"/>
            <line x1="3.5" y1="12" x2="20.5" y2="12"/>
            <line x1="3.5" y1="17.5" x2="20.5" y2="17.5"/>
        </svg>
        @break

    @case('close')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <line x1="5" y1="5" x2="19" y2="19"/>
            <line x1="19" y1="5" x2="5" y2="19"/>
        </svg>
        @break

    @case('send')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <line x1="21" y1="3" x2="10" y2="14"/>
            <polygon points="21 3 14.5 21 10 14 3 9.5 21 3"/>
        </svg>
        @break

    @case('paperclip')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <path d="M17 7.5l-7.5 7.5a3 3 0 0 0 4.2 4.2l8-8a5 5 0 0 0-7-7l-8 8a7 7 0 0 0 9.9 9.9"/>
        </svg>
        @break

    @case('pulse')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <polyline points="2 12 7 12 9.5 5 13 19 15.5 12 22 12"/>
        </svg>
        @break

    @case('arrow-right')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <line x1="4" y1="12" x2="19" y2="12"/>
            <polyline points="13 6 19 12 13 18"/>
        </svg>
        @break

    @case('plus')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <line x1="12" y1="4" x2="12" y2="20"/>
            <line x1="4" y1="12" x2="20" y2="12"/>
        </svg>
        @break

    @case('check')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $cls }}">
            <polyline points="4 13 9.5 18.5 20 6"/>
        </svg>
        @break
@endswitch
