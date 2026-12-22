@php
    $palette = array_merge([
        'top' => '#F3E6D8', 'bottom' => '#AFC8E3', 'band' => '#9DB9D8',
        'bag' => '#C68B5A', 'inner' => '#FFFFFF', 'shoe' => '#E8B9A0',
    ], $colors ?? []);

    $style = collect($palette)->map(fn ($value, $key) => '--'.$key.':'.$value)->implode(';');
@endphp
<svg class="outfit-svg" style="{{ $style }}" viewBox="0 0 260 300" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Outfit illustration">
    @if ($shape === 1)
        <path class="o-top" d="M30 30L62 16Q80 30 98 16L130 30L142 68L118 74L114 58V112H46V58L42 74L18 68Z"/>
        <path class="o-bottom" d="M118 52H228L238 262H188L176 126L164 262H112Z"/>
        <rect class="o-band" x="118" y="52" width="110" height="14"/>
        <path class="o-handle" d="M48 168c0-34 40-34 40 0"/>
        <rect class="o-bag" x="30" y="168" width="76" height="76" rx="12"/>
        <rect class="o-sneaker" x="108" y="262" width="60" height="22" rx="10"/>
        <rect class="o-sneaker" x="176" y="262" width="60" height="22" rx="10"/>
    @elseif ($shape === 2)
        <path class="o-bottom" d="M124 52H224L232 262H188L176 126L166 262H118Z"/>
        <path class="o-top" d="M20 30L54 18 72 40 90 18 122 30 130 160 108 162 104 80V170H36V80L32 162 10 160Z"/>
        <path class="o-inner" d="M60 26L72 40 84 26 88 56 72 104 56 56Z"/>
        <path class="o-handle" d="M52 190c0-32 40-32 40 0"/>
        <rect class="o-bag" x="34" y="190" width="76" height="62" rx="10"/>
        <path class="o-shoe" d="M122 262h40l-6 20h-30Z"/>
        <path class="o-shoe" d="M180 262h40l-6 20h-30Z"/>
    @elseif ($shape === 3)
        <path class="o-bottom o-outline" d="M150 30H200L206 84L238 270H116L146 84Z"/>
        <path class="o-top" d="M18 34L52 20 70 42 88 20 120 34 128 160 106 162 102 84V170H34V84L30 162 8 160Z"/>
        <path class="o-handle" d="M52 196c0-30 36-30 36 0"/>
        <rect class="o-bag" x="34" y="196" width="68" height="58" rx="10"/>
        <rect class="o-sneaker" x="108" y="264" width="62" height="22" rx="10"/>
        <rect class="o-sneaker" x="178" y="264" width="62" height="22" rx="10"/>
    @else
        <path class="o-top" d="M14 28L50 14 70 36 90 14 126 28 142 256H6Z"/>
        <rect class="o-band" x="6" y="140" width="136" height="12"/>
        <path class="o-inner" d="M150 30L176 24Q196 38 216 24L242 30L252 70L232 74L228 60V116H164V60L160 74L140 70Z"/>
        <path class="o-bottom" d="M164 116H228L236 262H206L196 176L186 262H156Z"/>
        <rect class="o-bag" x="52" y="190" width="66" height="54" rx="10"/>
        <rect class="o-shoe" x="146" y="262" width="34" height="26" rx="8"/>
        <rect class="o-shoe" x="190" y="262" width="34" height="26" rx="8"/>
    @endif
</svg>
