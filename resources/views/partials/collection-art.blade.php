@php
    $themes = [
        'women'       => '--skin:#E8C9B0;--hair:#3A2B26;--g1:#EFE3D0;--g2:#FFFFFF;--g3:#D9C7AE',
        'men'         => '--skin:#D9B08F;--hair:#2A211E;--g1:#8A5A3B;--g2:#F1E8DA;--g3:#2B2A2E',
        'dresses'     => '--skin:#E4BE9F;--hair:#2A211E;--g1:#1D1B1C;--g2:#1D1B1C;--g3:#1D1B1C',
        'accessories' => '--skin:#E4BE9F;--hair:#2A211E;--g1:#E3C9A5;--g2:#B8924A;--g3:#8B6B5A',
    ];
@endphp
<svg class="collection-art" style="{{ $themes[$key] ?? $themes['women'] }}" viewBox="0 0 300 400" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Collection illustration">
    @switch($key)
        @case('women')
            <path class="c-hair" d="M118 120c0-34 16-52 32-52s32 18 32 52v34c0 8-8 14-15 10h-34c-7 4-15-2-15-10Z"/>
            <rect class="c-skin" x="141" y="146" width="18" height="24" rx="6"/>
            <circle class="c-skin" cx="150" cy="122" r="27"/>
            <path class="c-hair" d="M124 114c10-6 22-14 26-26 4 12 16 20 26 26-4-22-14-34-26-34s-22 12-26 34Z"/>
            <path class="c-g1" d="M100 178L128 162 150 186 172 162 200 178 214 304 186 310 184 232 172 306 128 306 116 232 114 310 86 304Z"/>
            <path class="c-g2" d="M128 162L150 186 172 162 172 206 128 206Z"/>
            <path class="c-g3" d="M122 306H178L198 396H160L150 336L140 396H102Z"/>
            @break
        @case('men')
            <rect class="c-skin" x="141" y="146" width="18" height="24" rx="6"/>
            <circle class="c-skin" cx="150" cy="122" r="27"/>
            <path class="c-hair" d="M122 112c0-28 14-38 28-38s28 10 28 38c-8-10-18-14-28-14s-20 4-28 14Z"/>
            <rect x="124" y="116" width="23" height="13" rx="5" fill="#1D1B1C"/>
            <rect x="153" y="116" width="23" height="13" rx="5" fill="#1D1B1C"/>
            <path d="M147 121h6" stroke="#1D1B1C" stroke-width="3"/>
            <path class="c-g1" d="M92 182L126 164 150 190 174 164 208 182 222 312 190 318 186 236 174 312 126 312 114 236 110 318 78 312Z"/>
            <path class="c-g2" d="M126 164L150 190 174 164 174 214 126 214Z"/>
            <path class="c-g3" d="M122 312H178L196 396H160L150 340L140 396H104Z"/>
            @break
        @case('dresses')
            <path class="c-hair" d="M118 120c0-34 16-52 32-52s32 18 32 52v40c0 8-8 14-15 10h-34c-7 4-15-2-15-10Z"/>
            <rect class="c-skin" x="141" y="146" width="18" height="24" rx="6"/>
            <circle class="c-skin" cx="150" cy="124" r="27"/>
            <path class="c-hair" d="M124 116c10-6 22-14 26-26 4 12 16 20 26 26-4-22-14-34-26-34s-22 12-26 34Z"/>
            <path class="c-g1" d="M122 170L150 188 178 170 188 220 226 340H74L112 220Z"/>
            <rect class="c-skin" x="130" y="340" width="14" height="52" rx="5"/>
            <rect class="c-skin" x="156" y="340" width="14" height="52" rx="5"/>
            <rect x="124" y="388" width="26" height="9" rx="4" fill="#1D1B1C"/>
            <rect x="152" y="388" width="26" height="9" rx="4" fill="#1D1B1C"/>
            @break
        @default
            <path d="M104 190C104 92 196 92 196 190" stroke="var(--g2)" stroke-width="12" fill="none" stroke-linecap="round"/>
            <path class="c-g1" d="M66 186H234L252 386H48Z"/>
            <path d="M66 186H234L240 236H60Z" fill="#00000012"/>
            <rect class="c-g2" x="138" y="232" width="24" height="26" rx="5"/>
            <path d="M60 396c0-10 4-16 10-16h160c6 0 10 6 10 16Z" fill="#00000010"/>
    @endswitch
</svg>
