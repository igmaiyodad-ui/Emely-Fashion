<section class="palette-promo">
    <div class="container palette-promo__grid">

        <div class="palette-card" id="palette">
            <h2 class="palette-card__title">
                Your color palette
                <x-icon name="palette" :size="22" :stroke="1.5" class="gold" />
            </h2>
            <p class="muted">Colors that suit you best</p>

            <div class="swatches">
                @foreach (config('emely.palette') as $color)
                    <button type="button" class="swatch" style="--c: {{ $color[0] }}" data-hex="{{ $color[0] }}" title="{{ $color[1] }} {{ $color[0] }}" aria-label="{{ $color[1] }} {{ $color[0] }}"></button>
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
                @if (config('emely.promo_image'))
                    <img src="{{ asset('images/'.config('emely.promo_image')) }}" alt="Wardrobe">
                @else
                    @include('partials.promo-illustration')
                @endif
            </div>
        </div>

    </div>
</section>
