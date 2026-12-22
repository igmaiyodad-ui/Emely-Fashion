<section class="palette-promo">
    <div class="container palette-promo__grid">

        <div class="palette-card" id="palette">
            <h2 class="palette-card__title">
                Your color palette
                <x-icon name="palette" :size="22" :stroke="1.5" class="gold" />
            </h2>
            <p class="muted">Colors that suit you best</p>

            <div class="swatches">
                @foreach (config('emely.palette', [
                    ['name' => 'Warm Sand',    'hex' => '#F6EFE6'],
                    ['name' => 'Mustard Gold', 'hex' => '#C99A3B'],
                    ['name' => 'Terracotta',   'hex' => '#B87D6A'],
                    ['name' => 'Warm Taupe',   'hex' => '#9E8E7E'],
                    ['name' => 'Sage Olive',   'hex' => '#6E7F6B'],
                    ['name' => 'Slate Blue',   'hex' => '#6F8291'],
                    ['name' => 'Obsidian',     'hex' => '#1C1B1A'],
                ]) as $color)
                    @php
                        $hex  = $color['hex'] ?? $color[0] ?? '#F6EFE6';
                        $name = $color['name'] ?? $color[1] ?? 'Color';
                    @endphp
                    <button
                        type="button"
                        class="swatch"
                        style="--c: {{ $hex }}"
                        data-hex="{{ $hex }}"
                        title="{{ $name }} {{ $hex }}"
                        aria-label="{{ $name }} {{ $hex }}"
                    ></button>
                @endforeach
            </div>

            <div class="palette-card__foot">
                <button type="button" class="pill-link pill-link--icon">
                    <x-icon name="pencil" :size="17" :stroke="1.6" /> Edit palette
                </button>
            </div>
        </div>

        <div class="promo-card" id="wardrobe">
            <div class="promo-card__text">
                <h2 class="promo-card__title">Build your looks<br>with what you already have!</h2>
                <p class="promo-card__copy">Add your pieces and create<br>amazing combinations.</p>
                <a href="#wardrobe" class="btn btn--dark btn--sm">
                    Go to my wardrobe <x-icon name="hanger" :size="20" />
                </a>
            </div>

            <div class="promo-card__art">
                @php
                    $promoImage = config('emely.promo_image', 'Pakaian (4).jpeg');
                @endphp
                @if (! empty($promoImage))
                    <img src="{{ asset('images/' . $promoImage) }}" alt="Wardrobe" loading="lazy">
                @else
                    @include('partials.promo-illustration')
                @endif
            </div>
        </div>

    </div>
</section>