@extends('layouts.app')

@section('title', 'Emely Fashion – Busana Custom & Sprei Pre-Order')

@section('content')
    @include('partials.navbar')

    <main>
        @include('partials.hero')
        @include('partials.suggestions', ['outfits' => $outfits ?? []])
        @include('partials.shop-categories')
        @include('partials.promo-banners')

        <!-- Katalog Produk (Seluruh Produk Pre-Order / Dibuat Sesuai Pesanan) -->
        <section class="catalog-section" id="catalog">
            <div class="container">
                <div class="new-arrivals-head">
                    <div class="new-arrivals-left">
                        <h2 class="new-arrivals-title">Koleksi</h2>

                        <!-- Tab Filter Kategori Produk -->
                        <div class="new-arrivals-tabs" id="catalogFilters" role="tablist" aria-label="Filter kategori produk">
                            <button type="button" class="tab-link is-active" data-filter="all"
                                onclick="filterCatalogBy('all', this)">Semua</button>
                            <button type="button" class="tab-link" data-filter="Dress"
                                onclick="filterCatalogBy('Dress', this)">Dress</button>
                            <button type="button" class="tab-link" data-filter="Atasan"
                                onclick="filterCatalogBy('Atasan', this)">Tunik</button>
                            <button type="button" class="tab-link" data-filter="Atasan"
                                onclick="filterCatalogBy('Atasan', this)">Outer</button>
                            <button type="button" class="tab-link" data-filter="Dress"
                                onclick="filterCatalogBy('Dress', this)">Floral</button>
                            <button type="button" class="tab-link" data-filter="Atasan"
                                onclick="filterCatalogBy('Atasan', this)">Etnik</button>
                            <button type="button" class="tab-link" data-filter="Celana"
                                onclick="filterCatalogBy('Celana', this)">Celana Panjang</button>
                            <button type="button" class="tab-link" data-filter="Celana"
                                onclick="filterCatalogBy('Celana', this)">Celana Pendek</button>
                        </div>
                    </div>

                    <div class="new-arrivals-right">
                        <div class="catalog-nav">
                            <button type="button" id="catalogPrevBtn" class="catalog-arrow"
                                onclick="scrollCatalog(-1)" aria-label="Geser ke kiri">&lsaquo;</button>
                            <button type="button" id="catalogNextBtn" class="catalog-arrow"
                                onclick="scrollCatalog(1)" aria-label="Geser ke kanan">&rsaquo;</button>
                        </div>
                    </div>
                </div>

                @php
                    $spreiCandidates = [
                        'images/Sprei.jpeg',
                        'images/sprei.jpeg',
                        'images/Sprei.jpg',
                        'images/sprei.jpg',
                        'images/Sprei.png',
                        'images/sprei.png',
                    ];
                    $spreiImage = 'images/Sprei.jpeg';
                    foreach ($spreiCandidates as $cand) {
                        if (file_exists(public_path($cand))) {
                            $spreiImage = $cand;
                            break;
                        }
                    }

                    $catalogItems = [
                        [
                            'id'       => 'celana-panjang-plaid',
                            'name'     => 'Celana Panjang Kotak Merah',
                            'subtitle' => 'Potongan santai & nyaman dipakai',
                            'category' => 'Celana',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Celana Panjang.jpeg',
                            'tags'     => ['Kotak-Kotak', 'Santai'],
                        ],
                        [
                            'id'       => 'celana-pendek-etnik',
                            'name'     => 'Celana Pendek Etnik Kuning',
                            'subtitle' => 'Motif etnik cerah untuk harian',
                            'category' => 'Celana',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Celana Pendek.jpeg',
                            'tags'     => ['Etnik', 'Harian'],
                        ],
                        [
                            'id'       => 'dress-midi-abstrak',
                            'name'     => 'Dress Midi Kuning Abstrak',
                            'subtitle' => 'Siluet midi ringan & adem',
                            'category' => 'Dress',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (2).jpeg',
                            'tags'     => ['Midi', 'Harian'],
                        ],
                        [
                            'id'       => 'dress-hitam-floral',
                            'name'     => 'Dress Hitam Floral Pastel',
                            'subtitle' => 'Motif floral elegan untuk acara santai',
                            'category' => 'Dress',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (5).jpeg',
                            'tags'     => ['Floral', 'Elegan'],
                        ],
                        [
                            'id'       => 'blus-garis-pastel',
                            'name'     => 'Blus Garis Pink Pastel',
                            'subtitle' => 'Detail pita manis untuk gaya rapi',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (1).jpeg',
                            'tags'     => ['Kantor', 'Harian'],
                        ],
                        [
                            'id'       => 'tunik-biru-daun',
                            'name'     => 'Tunik Biru Motif Daun',
                            'subtitle' => 'Bahan adem dengan sentuhan motif daun',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (3).jpeg',
                            'tags'     => ['Ringan', 'Adem'],
                        ],
                        [
                            'id'       => 'outer-batik-parang',
                            'name'     => 'Outer Panjang Batik Parang',
                            'subtitle' => 'Outer elegan untuk tampilan formal',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (4).jpeg',
                            'tags'     => ['Batik', 'Formal'],
                        ],
                        [
                            'id'       => 'tunik-brokat-zamrud',
                            'name'     => 'Tunik Brokat Hijau Zamrud',
                            'subtitle' => 'Nuansa klasik untuk acara spesial',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (6).jpeg',
                            'tags'     => ['Brokat', 'Acara Spesial'],
                        ],
                        [
                            'id'       => 'sprei-floral-kuning',
                            'name'     => 'Sprei Floral Kuning Custom',
                            'subtitle' => 'Dibuat khusus sesuai ukuran kasur',
                            'category' => 'Sprei',
                            'status'   => 'Pre-Order',
                            'image'    => $spreiImage,
                            'tags'     => ['Floral', 'Custom'],
                        ],
                    ];
                @endphp

                <div class="catalog-slider" id="catalogSlider">
                    @foreach ($catalogItems as $prod)
                        @php
                            $cat    = $prod['category'];
                            $imgUrl = asset($prod['image']);
                        @endphp
                        <article class="product-card catalog-item"
                            data-id="{{ $prod['id'] }}"
                            data-name="{{ $prod['name'] }}"
                            data-price="0"
                            data-category="{{ $cat }}"
                            data-base-img="{{ $imgUrl }}">
                            <div class="product-card__media">
                                <span class="product-status-badge is-po">{{ $prod['status'] }}</span>

                                <button type="button" class="product-card__fav" data-fav-id="{{ $prod['id'] }}"
                                    onclick="toggleFavorite(this, '{{ $prod['id'] }}')"
                                    aria-label="Simpan {{ $prod['name'] }} ke favorit">
                                    <x-icon name="heart" :size="18" :stroke="1.7" />
                                </button>

                                <img src="{{ $imgUrl }}" alt="{{ $prod['name'] }}" class="product-card__img" loading="lazy"
                                    title="Klik untuk memesan" onerror="this.onerror=null; this.src='{{ $imgUrl }}';">
                            </div>

                            <!-- Isi bawah gambar seragam dengan Rekomendasi untukmu -->
                            <div class="outfit-meta product-card__body">
                                <h3 onclick="openOrderModal('{{ addslashes($prod['name']) }}', 0, '{{ $imgUrl }}')" style="cursor: pointer;">
                                    {{ $prod['name'] }}
                                </h3>
                                @if (!empty($prod['subtitle']))
                                    <p class="outfit-subtitle">{{ $prod['subtitle'] }}</p>
                                @endif

                                @if (!empty($prod['tags']) && is_array($prod['tags']))
                                    <div class="outfit-tags">
                                        @foreach ($prod['tags'] as $tag)
                                            <span class="tag">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <button type="button" class="btn btn--dark btn--order"
                                    onclick="openOrderModal('{{ addslashes($prod['name']) }}', 0, '{{ $imgUrl }}')">
                                    Pesan via WA
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.custom-request')
        @include('partials.palette')
    </main>

    @include('partials.footer')

    <!-- Modal Daftar Favorit -->
    <div class="order-modal" id="favModal" aria-hidden="true">
        <div class="order-modal__backdrop" onclick="closeFavoritesModal()"></div>
        <div class="order-modal__box" role="dialog" aria-modal="true" aria-labelledby="favModalTitle">
            <button type="button" class="order-modal__close" onclick="closeFavoritesModal()"
                aria-label="Tutup">&times;</button>
            <p class="eyebrow" style="margin-bottom:4px;">Tersimpan</p>
            <h3 id="favModalTitle" style="margin-bottom:16px;">Produk Favorit Anda</h3>
            <div class="fav-list" id="favListContainer"></div>
        </div>
    </div>

    <!-- Modal Formulir Pemesanan WhatsApp (Tanpa Harga & Tanpa Alamat) -->
    <div class="order-modal" id="orderModal" aria-hidden="true">
        <div class="order-modal__backdrop" onclick="closeOrderModal()"></div>
        <div class="order-modal__box" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
            <button type="button" class="order-modal__close" onclick="closeOrderModal()" aria-label="Tutup">&times;</button>

            <div class="order-modal__product">
                <img id="modalProductImg" src="" alt="Produk">
                <div>
                    <p class="eyebrow" style="margin-bottom:4px;">Formulir Pemesanan (Pre-Order)</p>
                    <h3 id="orderModalTitle">Nama Produk</h3>
                </div>
            </div>

            <form id="waOrderForm" class="order-form" onsubmit="sendOrderToWA(event)">
                <div class="order-form__row">
                    <label>
                        <span class="label-with-action">
                            Ukuran / Varian
                            <button type="button" class="size-guide-toggle" onclick="toggleSizeGuide()">Panduan Ukuran</button>
                        </span>
                        <select id="orderSize" required>
                            <option value="S">S</option>
                            <option value="M" selected>M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="Ukuran Kustom">Ukuran Kustom</option>
                            <option value="Sprei Single (120x200)">Sprei Single (120×200)</option>
                            <option value="Sprei Queen (160x200)">Sprei Queen (160×200)</option>
                            <option value="Sprei King (180x200)">Sprei King (180×200)</option>
                        </select>
                    </label>
                    <label>Jumlah
                        <input type="number" id="orderQty" min="1" value="1" required>
                    </label>
                </div>

                <!-- Tabel Panduan Ukuran -->
                <div class="size-guide-panel" id="sizeGuidePanel" hidden>
                    <table class="size-table">
                        <thead>
                            <tr>
                                <th>Ukuran</th>
                                <th>Lingkar Dada</th>
                                <th>Panjang Baju</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>S</td>
                                <td>92 cm</td>
                                <td>65–110 cm</td>
                            </tr>
                            <tr>
                                <td>M</td>
                                <td>98 cm</td>
                                <td>67–115 cm</td>
                            </tr>
                            <tr>
                                <td>L</td>
                                <td>104 cm</td>
                                <td>70–120 cm</td>
                            </tr>
                            <tr>
                                <td>XL</td>
                                <td>110 cm</td>
                                <td>72–125 cm</td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="size-note"><strong>Sprei:</strong> Tinggi standar 20–25 cm (bisa minta tinggi khusus di catatan).</p>
                </div>

                <label>Nama Lengkap
                    <input type="text" id="orderName" placeholder="Contoh: Nadia Putri" required>
                </label>

                <label>No. WhatsApp Aktif
                    <input type="tel" id="orderPhone" placeholder="Contoh: 081234567890" required>
                </label>

                <label>Catatan Tambahan (Opsional)
                    <input type="text" id="orderNote" placeholder="Contoh: Minta panjang lengan / tinggi kasur">
                </label>

                <p class="order-eta-note">
                    Semua produk dibuat secara Pre-Order (estimasi 3–7 hari kerja).
                </p>

                <button type="submit" class="btn btn--gold btn--block">
                    <x-icon name="wa" :size="20" :stroke="1.8" /> Kirim Pesanan ke WhatsApp
                </button>
            </form>
        </div>
    </div>
@endsection