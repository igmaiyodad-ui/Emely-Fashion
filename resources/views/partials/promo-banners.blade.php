<section class="banners">
    <div class="container banners__grid">

        @php
            $sale = config('emely.banners.sale', [
                'eyebrow' => 'Limited Time',
                'title'   => "Season\nEnd Sale",
                'button'  => 'Shop Sale',
                'image'   => 'Pakaian (6).jpeg',
            ]);
        @endphp
        <article class="banner banner--sale" id="sale">
            <div class="banner__text">
                <p class="eyebrow">{{ $sale['eyebrow'] ?? 'Limited Time' }}</p>
                <h2 class="banner__title">{!! nl2br(e($sale['title'] ?? "Season\nEnd Sale")) !!}</h2>
                <a href="#shop" class="btn btn--dark btn--sm">{{ $sale['button'] ?? 'Shop Sale' }} <x-icon name="arrow" :size="16" :stroke="1.8" /></a>
            </div>
            <div class="banner__art">
                @if (! empty($sale['image']))
                    <img src="{{ asset('images/' . $sale['image']) }}" alt="{{ $sale['button'] ?? 'Sale' }}" loading="lazy">
                @else
                    @include('partials.sale-art')
                @endif
            </div>
        </article>

        @php
            $new = config('emely.banners.new', [
                'eyebrow' => 'Just Arrived',
                'title'   => "New In\nThis Week",
                'button'  => 'Explore New',
                'image'   => 'Pakaian (1).jpeg',
            ]);
        @endphp
        <article class="banner banner--new" id="new-in">
            <div class="banner__text">
                <p class="eyebrow">{{ $new['eyebrow'] ?? 'Just Arrived' }}</p>
                <h2 class="banner__title">{!! nl2br(e($new['title'] ?? "New In\nThis Week")) !!}</h2>
                <a href="#shop" class="btn btn--dark btn--sm">{{ $new['button'] ?? 'Explore New' }} <x-icon name="arrow" :size="16" :stroke="1.8" /></a>
            </div>
            <div class="banner__art">
                @if (! empty($new['image']))
                    <img src="{{ asset('images/' . $new['image']) }}" alt="{{ $new['button'] ?? 'New Arrivals' }}" loading="lazy">
                @else
                    @include('partials.newin-art')
                @endif
            </div>
        </article>

    </div>
</section>