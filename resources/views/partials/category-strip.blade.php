<div class="cat-strip">
    @foreach (config('emely.categories') as $cat)
        <a href="#shop" class="cat-chip {{ $cat['key'] === 'sale' ? 'cat-chip--sale' : '' }}">
            <span class="cat-chip__circle">
                @if ($cat['key'] === 'sale')
                    <b>SALE</b>
                @elseif (! empty($cat['image']))
                    <img src="{{ asset('images/'.$cat['image']) }}" alt="{{ $cat['label'] }}">
                @else
                    @include('partials.category-icon', ['key' => $cat['key']])
                @endif
            </span>
            <span class="cat-chip__label">{{ $cat['label'] }}</span>
        </a>
    @endforeach
</div>
