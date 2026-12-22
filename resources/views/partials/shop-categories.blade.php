<section class="shop" id="shop">
    <div class="container">

        @include('partials.category-strip')

        <div class="shop__head">
            <div>
                <p class="eyebrow">Shop by category</p>
                <h2 class="shop__title">Find Your<br>Perfect Style</h2>
            </div>
            <a href="#shop" class="link-arrow">View All Categories <x-icon name="arrow" :size="18" :stroke="1.8" /></a>
        </div>

        <div class="collection-grid">
            @foreach (config('emely.collections') as $collection)
                <a href="#shop" class="collection">
                    <div class="collection__art" style="background: {{ $collection['bg'] }}">
                        @if (! empty($collection['image']))
                            <img src="{{ asset('images/'.$collection['image']) }}" alt="{{ $collection['title'] }}">
                        @else
                            @include('partials.collection-art', ['key' => $collection['key']])
                        @endif
                    </div>
                    <div class="collection__text">
                        <h3>{{ $collection['title'] }}</h3>
                        <span>Explore Now <x-icon name="arrow" :size="16" :stroke="1.8" /></span>
                    </div>
                </a>
            @endforeach
        </div>

    </div>
</section>
