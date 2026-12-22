<section class="banners">
    <div class="container banners__grid">

        @php $sale = config('emely.banners.sale'); @endphp
        <article class="banner banner--sale" id="sale">
            <div class="banner__text">
                <p class="eyebrow">{{ $sale['eyebrow'] }}</p>
                <h2 class="banner__title">{!! nl2br(e($sale['title'])) !!}</h2>
                <a href="#shop" class="btn btn--dark btn--sm">{{ $sale['button'] }} <x-icon name="arrow" :size="16" :stroke="1.8" /></a>
            </div>
            <div class="banner__art">
                @if (! empty($sale['image']))
                    <img src="{{ asset('images/'.$sale['image']) }}" alt="{{ $sale['button'] }}">
                @else
                    @include('partials.sale-art')
                @endif
            </div>
        </article>

        @php $new = config('emely.banners.new'); @endphp
        <article class="banner banner--new" id="new-in">
            <div class="banner__text">
                <p class="eyebrow">{{ $new['eyebrow'] }}</p>
                <h2 class="banner__title">{!! nl2br(e($new['title'])) !!}</h2>
                <a href="#shop" class="btn btn--dark btn--sm">{{ $new['button'] }} <x-icon name="arrow" :size="16" :stroke="1.8" /></a>
            </div>
            <div class="banner__art">
                @if (! empty($new['image']))
                    <img src="{{ asset('images/'.$new['image']) }}" alt="{{ $new['button'] }}">
                @else
                    @include('partials.newin-art')
                @endif
            </div>
        </article>

    </div>
</section>
