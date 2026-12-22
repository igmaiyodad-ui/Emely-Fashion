<div class="cat-strip">
    @foreach (config('emely.categories', [
        ['key' => 'dresses', 'label' => 'Dress',          'image' => 'Pakaian (2).jpeg'],
        ['key' => 'tunics',  'label' => 'Tunik',          'image' => 'Pakaian (3).jpeg'],
        ['key' => 'outer',   'label' => 'Outer',          'image' => 'Pakaian (4).jpeg'],
        ['key' => 'floral',  'label' => 'Floral',         'image' => 'Pakaian (5).jpeg'],
        ['key' => 'brokat',  'label' => 'Etnik',          'image' => 'Pakaian (6).jpeg'],
        ['key' => 'pants',   'label' => 'Celana Panjang', 'image' => 'Celana Panjang.jpeg'],
        ['key' => 'shorts',  'label' => 'Celana Pendek',  'image' => 'Celana Pendek.jpeg'],
        ['key' => 'sprei',   'label' => 'Sprei',          'image' => 'Sprei.jpeg'],
    ]) as $cat)
        <a href="#shop" class="cat-chip {{ ($cat['key'] ?? '') === 'sale' ? 'cat-chip--sale' : '' }}">
            <span class="cat-chip__circle">
                @if (($cat['key'] ?? '') === 'sale')
                    <b>PROMO</b>
                @elseif (! empty($cat['image']))
                    <img src="{{ asset('images/' . $cat['image']) }}" alt="{{ $cat['label'] ?? '' }}" loading="lazy">
                @else
                    @include('partials.category-icon', ['key' => $cat['key'] ?? ''])
                @endif
            </span>
            <span class="cat-chip__label">{{ $cat['label'] ?? '' }}</span>
        </a>
    @endforeach
</div>