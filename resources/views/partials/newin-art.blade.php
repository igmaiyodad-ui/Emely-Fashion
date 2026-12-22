<svg viewBox="0 0 280 240" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Clothes rack with new arrivals">
    <rect x="14" y="26" width="252" height="6" rx="3" fill="#8B6B5A"/>
    @php
        $garments = [
            [24, 150, '#EADCC8'], [56, 170, '#D8C2A3'], [88, 140, '#F5EDE0'], [120, 180, '#8B6B5A'],
            [152, 160, '#1D1B1C'], [184, 175, '#D9C7AE'], [216, 145, '#B8A78F'],
        ];
    @endphp
    @foreach ($garments as [$x, $h, $fill])
        <path d="M{{ $x + 14 }} 12v16" stroke="#8B6B5A" stroke-width="3"/>
        <path d="M{{ $x + 3 }} 44L{{ $x + 14 }} 36 {{ $x + 25 }} 44" stroke="#8B6B5A" stroke-width="3" fill="none"/>
        <path d="M{{ $x }} 46L{{ $x + 14 }} 38 {{ $x + 28 }} 46V{{ 38 + $h }}H{{ $x }}Z" fill="{{ $fill }}"/>
    @endforeach
</svg>
