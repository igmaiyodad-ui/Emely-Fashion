@php
    $items = config('emely.suggestions', [
        [
            'title' => 'Casual Chic',
            'name'  => 'Blus Garis Pink Pastel Pita',
            'price' => 155000,
            'temp'  => '22°C',
            'image' => 'images/Pakaian (1).jpeg',
            'alt'   => 'Blus garis pink pastel pita leher',
            'tags'  => ['Daily', 'Office'],
        ],
        [
            'title' => 'Statement Ethnic',
            'name'  => 'Outer Panjang Batik Parang',
            'price' => 210000,
            'temp'  => '24°C',
            'image' => 'images/Pakaian (4).jpeg',
            'alt'   => 'Outer panjang batik parang hitam krem',
            'tags'  => ['Elegant', 'Formal'],
        ],
        [
            'title' => 'Relaxed Day',
            'name'  => 'Tunik Biru Muda Motif Daun',
            'price' => 165000,
            'temp'  => '26°C',
            'image' => 'images/Pakaian (3).jpeg',
            'alt'   => 'Tunik biru muda motif daun',
            'tags'  => ['Light', 'Breathable'],
        ],
        [
            'title' => 'Evening Grace',
            'name'  => 'Tunik Brokat Hijau Zamrud',
            'price' => 225000,
            'temp'  => '20°C',
            'image' => 'images/Pakaian (6).jpeg',
            'alt'   => 'Tunik hijau zamrud motif klasik lengan satin',
            'tags'  => ['Night', 'Special Occasion'],
        ],
    ]);
@endphp

<div class="outfit-grid">
    @foreach ($items as $item)
        @php
            $itemName = $item['name'] ?? $item['title'] ?? 'Produk Emely Fashion';
            $rawPrice = isset($item['price'])
                ? (is_numeric($item['price']) ? (int) $item['price'] : (int) preg_replace('/\D/', '', $item['price']))
                : 0;
        @endphp
        <article class="outfit-card">
            <div class="outfit-image-wrapper">
                <span class="temp-badge">{{ $item['temp'] ?? '24°C' }}</span>
                <img
                    src="{{ asset($item['image']) }}"
                    alt="{{ $item['alt'] ?? $itemName }}"
                    class="outfit-photo"
                    loading="lazy"
                >
            </div>

            <div class="outfit-meta">
                <h3>{{ $item['title'] ?? $itemName }}</h3>
                <p class="outfit-subtitle">{{ $itemName }}</p>
                <p class="outfit-price">Rp {{ number_format($rawPrice, 0, ',', '.') }}</p>

                <div class="outfit-tags">
                    @foreach (($item['tags'] ?? []) as $tag)
                        <span class="tag">{{ $tag }}</span>
                    @endforeach
                </div>

                <button
                    type="button"
                    class="btn btn--dark btn--sm btn--order"
                    onclick="openOrderModal('{{ addslashes($itemName) }}', {{ $rawPrice }}, '{{ asset($item['image']) }}')"
                >
                    Pesan via WA
                </button>
            </div>
        </article>
    @endforeach
</div>