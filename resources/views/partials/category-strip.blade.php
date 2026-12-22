<div class="cat-strip">
    @foreach (config('emely.categories', [
        ['key' => 'blouse',  'label' => 'Blouses',    'image' => 'Pakaian (1).jpeg'],
        ['key' => 'dresses', 'label' => 'Dresses',    'image' => 'Pakaian (2).jpeg'],
        ['key' => 'tunics',  'label' => 'Tunics',     'image' => 'Pakaian (3).jpeg'],
        ['key' => 'outer',   'label' => 'Outerwear',  'image' => 'Pakaian (4).jpeg'],
        ['key' => 'floral',  'label' => 'Floral',     'image' => 'Pakaian (5).jpeg'],
        ['key' => 'brokat',  'label' => 'Ethnic',     'image' => 'Pakaian (6).jpeg'],
        ['key' => 'pants',   'label' => 'Long Pants', 'image' => 'Celana Panjang.jpeg'],
        ['key' => 'shorts',  'label' => 'Shorts',     'image' => 'Celana Pendek.jpeg'],
        ['key' => 'sprei', 'label' => 'Bed Sheets', 'image' => 'Sprei.jpeg'],   
        ['key' => 'sale',    'label' => 'Sale',       'image' => null],
    ]) as $cat)
        <a href="#shop" class="cat-chip {{ ($cat['key'] ?? '') === 'sale' ? 'cat-chip--sale' : '' }}">
            <span class="cat-chip__circle">
                @if (($cat['key'] ?? '') === 'sale')
                    <b>SALE</b>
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