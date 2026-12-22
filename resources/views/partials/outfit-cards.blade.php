@php
    $items = !empty($outfits) ? $outfits : config('emely.suggestions', [
        [
            'title' => 'Kasual Elegan',
            'name'  => 'Blus Garis Pink Pastel Pita',
            'temp'  => '22°C',
            'image' => 'images/Pakaian (1).jpeg',
            'alt'   => 'Blus garis pink pastel pita leher',
            'tags'  => ['Harian', 'Kantor'],
        ],
        [
            'title' => 'Sentuhan Etnik',
            'name'  => 'Outer Panjang Batik Parang',
            'temp'  => '24°C',
            'image' => 'images/Pakaian (4).jpeg',
            'alt'   => 'Outer panjang batik parang hitam krem',
            'tags'  => ['Elegan', 'Formal'],
        ],
        [
            'title' => 'Santai Sepanjang Hari',
            'name'  => 'Tunik Biru Muda Motif Daun',
            'temp'  => '26°C',
            'image' => 'images/Pakaian (3).jpeg',
            'alt'   => 'Tunik biru muda motif daun',
            'tags'  => ['Ringan', 'Adem'],
        ],
        [
            'title' => 'Anggun Malam Hari',
            'name'  => 'Tunik Brokat Hijau Zamrud',
            'temp'  => '20°C',
            'image' => 'images/Pakaian (6).jpeg',
            'alt'   => 'Tunik hijau zamrud motif klasik lengan satin',
            'tags'  => ['Malam', 'Acara Spesial'],
        ],
    ]);
@endphp

<div class="outfit-grid">
    @foreach (array_slice($items, 0, 4) as $item)
        @php
            $itemTitle = $item['title'] ?? $item['name'] ?? 'Produk Emely Fashion';
            $itemName  = $item['name'] ?? $itemTitle;
            $showSub   = trim($itemName) !== '' && strcasecmp(trim($itemName), trim($itemTitle)) !== 0;
            $imgUrl    = asset($item['image'] ?? 'images/Pakaian (1).jpeg');
        @endphp
        <article class="outfit-card">
            <div class="outfit-image-wrapper">
                @if (!empty($item['temp']))
                    <span class="temp-badge">{{ $item['temp'] }}</span>
                @endif
                <img
                    src="{{ $imgUrl }}"
                    alt="{{ $item['alt'] ?? $itemName }}"
                    class="outfit-photo"
                    loading="lazy"
                >
            </div>

            <div class="outfit-meta">
                <h3>{{ $itemTitle }}</h3>
                @if ($showSub)
                    <p class="outfit-subtitle">{{ $itemName }}</p>
                @endif

                @if (!empty($item['tags']) && is_array($item['tags']))
                    <div class="outfit-tags">
                        @foreach ($item['tags'] as $tag)
                            <span class="tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif

                <button
                    type="button"
                    class="btn btn--dark btn--order"
                    onclick="openOrderModal('{{ addslashes($itemName) }}', 0, '{{ $imgUrl }}')"
                >
                    Pesan via WA
                </button>
            </div>
        </article>
    @endforeach
</div>