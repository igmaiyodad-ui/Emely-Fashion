<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    @switch($key)
        @case('women')
            <path d="M19 30c0-11 6-17 13-17s13 6 13 17v15H19Z" fill="#3A2B26"/>
            <circle cx="32" cy="30" r="9" fill="#E8C9B0"/>
            <path d="M13 62c2-13 10-17 19-17s17 4 19 17Z" fill="#E9DCC8"/>
            @break
        @case('men')
            <path d="M23 26c0-8 4-13 9-13s9 5 9 13Z" fill="#2A211E"/>
            <circle cx="32" cy="29" r="9" fill="#D9B08F"/>
            <path d="M11 62c2-13 10-17 21-17s19 4 21 17Z" fill="#8A5A3B"/>
            <path d="M26 45l6 9 6-9Z" fill="#F1E8DA"/>
            @break
        @case('dresses')
            <path d="M26 8h12l2 15 11 39H13l11-39Z" fill="#E7C9C4"/>
            <rect x="24" y="22" width="16" height="4" fill="#C9A27A"/>
            @break
        @case('tops')
            <path d="M21 12l-13 9 5 10 8-3v28h24V28l8 3 5-10-13-9c-2 4-6 6-12 6s-10-2-12-6Z" fill="#1D1B1C"/>
            @break
        @case('shoes')
            <path d="M8 18h16l3 14c2 6 8 8 18 10 7 2 11 4 11 11v2H8Z" fill="#1D1B1C"/>
            <rect x="8" y="53" width="48" height="5" rx="2" fill="#B8924A"/>
            @break
        @case('bags')
            <path d="M22 28c0-17 20-17 20 0" stroke="#A67C52" stroke-width="4" fill="none" stroke-linecap="round"/>
            <rect x="12" y="26" width="40" height="30" rx="7" fill="#C9A27A"/>
            <rect x="29" y="34" width="6" height="6" rx="1.5" fill="#B8924A"/>
            @break
        @case('accessories')
            <rect x="6" y="26" width="23" height="16" rx="7" fill="#1D1B1C"/>
            <rect x="35" y="26" width="23" height="16" rx="7" fill="#1D1B1C"/>
            <path d="M29 32h6" stroke="#1D1B1C" stroke-width="3" stroke-linecap="round"/>
            @break
    @endswitch
</svg>
