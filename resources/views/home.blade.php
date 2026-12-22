@extends('layouts.app')

@section('title', 'Emely Fashion – Custom Fashion & Sprei Pre-Order')

@section('content')
    @include('partials.navbar')

    <main>
        @include('partials.hero')
        {{-- Ganti ke @include('partials.custom-request') jika file partials/weather.blade.php sudah di-rename --}}
        @include('partials.custom-request')
        @include('partials.suggestions', ['outfits' => $outfits ?? []])
        @include('partials.shop-categories')
        @include('partials.promo-banners')

        <!-- Katalog Produk (Seluruh Produk Pre-Order / Made-to-Order) -->
        <section class="catalog-section" id="catalog">
            <div class="container">
                <div class="new-arrivals-head">
                    <div class="new-arrivals-left">
                        <h2 class="new-arrivals-title">Pilihan Produk Lainnya</h2>

                        <!-- Tab Filter Berdasarkan Jenis Produk -->
                        <div class="new-arrivals-tabs" id="catalogFilters" role="tablist" aria-label="Filter kategori produk">
                            <button type="button" class="tab-link is-active" data-filter="all">Semua</button>
                            <button type="button" class="tab-link" data-filter="Atasan">Atasan</button>
                            <button type="button" class="tab-link" data-filter="Dress">Dress</button>
                            <button type="button" class="tab-link" data-filter="Celana">Celana</button>
                            <button type="button" class="tab-link" data-filter="Sprei">Sprei</button>
                        </div>
                    </div>

                    <div class="new-arrivals-right">
                        <a href="#custom-request" class="view-all-link">Custom Order &rarr;</a>
                        <div class="catalog-nav">
                            <button type="button" id="catalogPrevBtn" class="round-btn catalog-arrow" onclick="scrollCatalog(-1)" aria-label="Geser ke kiri">&lsaquo;</button>
                            <button type="button" id="catalogNextBtn" class="round-btn catalog-arrow" onclick="scrollCatalog(1)" aria-label="Geser ke kanan">&rsaquo;</button>
                        </div>
                    </div>
                </div>

                @php
                    // Deteksi otomatis file gambar Sprei yang ada di public/images/
                    $spreiCandidates = ['images/Sprei.jpeg', 'images/sprei.jpeg', 'images/Sprei.jpg', 'images/sprei.jpg', 'images/Sprei.png', 'images/sprei.png'];
                    $spreiImage = 'images/Sprei.jpeg';
                    foreach ($spreiCandidates as $cand) {
                        if (file_exists(public_path($cand))) {
                            $spreiImage = $cand;
                            break;
                        }
                    }

                    // Seluruh produk sistem Pre-Order (Made-to-Order)
                    $catalogItems = [
                        [
                            'id'       => 'celana-panjang-plaid',
                            'name'     => 'Celana Panjang Plaid Merah',
                            'category' => 'Celana',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Celana Panjang.jpeg',
                            'price'    => 145000,
                            'swatches' => [
                                ['label' => 'Merah Plaid',   'hex' => '#E63946', 'image' => 'images/Celana Panjang.jpeg'],
                                ['label' => 'Biru Elektrik', 'hex' => '#1D4ED8', 'image' => 'images/Celana Panjang-biru.jpg'],
                                ['label' => 'Emerald',       'hex' => '#10B981', 'image' => 'images/Celana Panjang-emerald.jpg'],
                                ['label' => 'Ungu Cerah',    'hex' => '#8B5CF6', 'image' => 'images/Celana Panjang-ungu.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'celana-pendek-etnik',
                            'name'     => 'Celana Pendek Etnik Kuning',
                            'category' => 'Celana',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Celana Pendek.jpeg',
                            'price'    => 89000,
                            'swatches' => [
                                ['label' => 'Kuning Cerah', 'hex' => '#FACC15', 'image' => 'images/Celana Pendek.jpeg'],
                                ['label' => 'Turquoise',    'hex' => '#06B6D4', 'image' => 'images/Celana Pendek-turquoise.jpg'],
                                ['label' => 'Coral Pink',   'hex' => '#F43F5E', 'image' => 'images/Celana Pendek-coral.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'dress-midi-abstrak',
                            'name'     => 'Dress Midi Kuning Abstrak',
                            'category' => 'Dress',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (2).jpeg',
                            'price'    => 185000,
                            'swatches' => [
                                ['label' => 'Kuning Cerah', 'hex' => '#EAB308', 'image' => 'images/Pakaian (2).jpeg'],
                                ['label' => 'Pink Fuchsia', 'hex' => '#EC4899', 'image' => 'images/Pakaian (2)-pink.jpg'],
                                ['label' => 'Biru Langit',  'hex' => '#0EA5E9', 'image' => 'images/Pakaian (2)-biru.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'dress-hitam-floral',
                            'name'     => 'Dress Hitam Floral Pastel',
                            'category' => 'Dress',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (5).jpeg',
                            'price'    => 175000,
                            'swatches' => [
                                ['label' => 'Hitam Floral', 'hex' => '#1F1B1D', 'image' => 'images/Pakaian (5).jpeg'],
                                ['label' => 'Merah Coral',  'hex' => '#F97316', 'image' => 'images/Pakaian (5)-coral.jpg'],
                                ['label' => 'Biru Royal',   'hex' => '#3B82F6', 'image' => 'images/Pakaian (5)-biru.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'blus-garis-pastel',
                            'name'     => 'Blus Garis Pink Pastel',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (1).jpeg',
                            'price'    => 155000,
                            'swatches' => [
                                ['label' => 'Pink Pastel', 'hex' => '#F472B6', 'image' => 'images/Pakaian (1).jpeg'],
                                ['label' => 'Mint Segar',  'hex' => '#34D399', 'image' => 'images/Pakaian (1)-mint.jpg'],
                                ['label' => 'Lavender',    'hex' => '#A78BFA', 'image' => 'images/Pakaian (1)-lavender.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'tunik-biru-daun',
                            'name'     => 'Tunik Biru Motif Daun',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (3).jpeg',
                            'price'    => 165000,
                            'swatches' => [
                                ['label' => 'Biru Langit', 'hex' => '#38BDF8', 'image' => 'images/Pakaian (3).jpeg'],
                                ['label' => 'Peach Cerah', 'hex' => '#FB923C', 'image' => 'images/Pakaian (3)-peach.jpg'],
                                ['label' => 'Pink Rose',   'hex' => '#F43F5E', 'image' => 'images/Pakaian (3)-pink.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'outer-batik-parang',
                            'name'     => 'Outer Panjang Batik Parang',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (4).jpeg',
                            'price'    => 210000,
                            'swatches' => [
                                ['label' => 'Hitam Krem', 'hex' => '#2F2C2A', 'image' => 'images/Pakaian (4).jpeg'],
                                ['label' => 'Emas Cerah', 'hex' => '#F59E0B', 'image' => 'images/Pakaian (4)-emas.jpg'],
                                ['label' => 'Teal Cerah', 'hex' => '#14B8A6', 'image' => 'images/Pakaian (4)-teal.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'tunik-brokat-zamrud',
                            'name'     => 'Tunik Brokat Hijau Zamrud',
                            'category' => 'Atasan',
                            'status'   => 'Pre-Order',
                            'image'    => 'images/Pakaian (6).jpeg',
                            'price'    => 225000,
                            'swatches' => [
                                ['label' => 'Hijau Zamrud',  'hex' => '#10B981', 'image' => 'images/Pakaian (6).jpeg'],
                                ['label' => 'Merah Ruby',    'hex' => '#E11D48', 'image' => 'images/Pakaian (6)-maroon.jpg'],
                                ['label' => 'Biru Sapphire', 'hex' => '#2563EB', 'image' => 'images/Pakaian (6)-biru.jpg'],
                            ],
                        ],
                        [
                            'id'       => 'sprei-floral-kuning',
                            'name'     => 'Sprei Floral Kuning Custom',
                            'category' => 'Sprei',
                            'status'   => 'Pre-Order',
                            'image'    => $spreiImage,
                            'price'    => 195000,
                            'swatches' => [
                                ['label' => 'Kuning Floral', 'hex' => '#FACC15', 'image' => $spreiImage],
                                ['label' => 'Mint Cerah',    'hex' => '#2DD4BF', 'image' => 'images/Sprei-mint.jpg'],
                                ['label' => 'Coral Cerah',   'hex' => '#FB7185', 'image' => 'images/Sprei-coral.jpg'],
                                ['label' => 'Sky Blue',      'hex' => '#38BDF8', 'image' => 'images/Sprei-biru.jpg'],
                            ],
                        ],
                    ];
                @endphp

                <div class="catalog-slider" id="catalogSlider">
                    @foreach ($catalogItems as $prod)
                        @php
                            $rawPrice = (int) $prod['price'];
                            $cat      = $prod['category'];
                            $imgUrl   = asset($prod['image']);
                            $firstSw  = $prod['swatches'][0];
                        @endphp
                        <article
                            class="product-card catalog-item"
                            data-id="{{ $prod['id'] }}"
                            data-name="{{ $prod['name'] }}"
                            data-price="{{ $rawPrice }}"
                            data-category="{{ $cat }}"
                            data-selected-color="{{ $firstSw['label'] }}"
                            data-base-img="{{ $imgUrl }}"
                        >
                            <div class="product-card__media">
                                <span class="product-status-badge is-po">Pre-Order</span>

                                <button
                                    type="button"
                                    class="product-card__fav"
                                    data-fav-id="{{ $prod['id'] }}"
                                    onclick="toggleFavorite(this, '{{ $prod['id'] }}')"
                                    aria-label="Simpan {{ $prod['name'] }} ke favorit"
                                >
                                    <x-icon name="heart" :size="18" :stroke="1.7" />
                                </button>

                                <img
                                    src="{{ $imgUrl }}"
                                    alt="{{ $prod['name'] }}"
                                    class="product-card__img"
                                    loading="lazy"
                                    onclick="openOrderModal('{{ addslashes($prod['name']) }} (' + this.closest('.product-card').dataset.selectedColor + ')', {{ $rawPrice }}, this.src)"
                                    title="Klik untuk memesan"
                                    onerror="this.onerror=null; this.src='{{ $imgUrl }}';"
                                >
                            </div>

                            <div class="product-card__body">
                                <h3
                                    class="product-card__title"
                                    onclick="openOrderModal('{{ addslashes($prod['name']) }} (' + this.closest('.product-card').dataset.selectedColor + ')', {{ $rawPrice }}, this.closest('.product-card').querySelector('.product-card__img').src)"
                                >
                                    {{ $prod['name'] }}
                                </h3>
                                <p class="product-card__price">Rp {{ number_format($rawPrice, 0, ',', '.') }}</p>

                                <p class="product-color-label">
                                    Warna: <strong class="selected-color-name">{{ $firstSw['label'] }}</strong>
                                </p>

                                <div class="product-swatches" role="group" aria-label="Pilih warna {{ $prod['name'] }}">
                                    @foreach ($prod['swatches'] as $idx => $sw)
                                        <button
                                            type="button"
                                            class="swatch-dot {{ $idx === 0 ? 'is-active' : '' }}"
                                            style="--dot-color: {{ $sw['hex'] }};"
                                            title="{{ $sw['label'] }}"
                                            aria-label="Warna {{ $sw['label'] }}"
                                            data-img="{{ asset($sw['image']) }}"
                                            onclick="changeGarmentImage(this, '{{ $sw['label'] }}')"
                                        ></button>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section Alur Pemesanan Pre-Order (4 Langkah) -->
        <section class="steps-section" id="cara-pesan">
            <div class="container">
                <div class="steps-head">
                    <p class="eyebrow">Cara Pemesanan</p>
                    <h2 class="shop__title">4 Langkah Mudah Sistem Pre-Order</h2>
                </div>

                <div class="steps-grid">
                    <div class="step-card">
                        <span class="step-num">01</span>
                        <h3>Pilih Model &amp; Warna</h3>
                        <p>Tentukan produk dari katalog atau kirim referensi model custom keinginan Anda.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-num">02</span>
                        <h3>Isi Form &amp; Chat WA</h3>
                        <p>Pilih ukuran (S–XL, Custom, atau ukuran kasur sprei) lalu kirim detail ke WhatsApp kami.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-num">03</span>
                        <h3>DP &amp; Proses Jahit</h3>
                        <p>Pesanan masuk antrean produksi setelah konfirmasi DP. Estimasi pengerjaan 3–7 hari kerja.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-num">04</span>
                        <h3>Pelunasan &amp; Kirim</h3>
                        <p>Kami kirimkan foto hasil jadi sebelum paket dikirim ke alamat Anda di seluruh Indonesia.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Testimoni Pelanggan -->
        <section class="testimonials-section" id="testimonials">
            <div class="container">
                <div class="testimonials-head">
                    <div>
                        <p class="eyebrow">Cerita Pelanggan</p>
                        <h2 class="shop__title">Dipercaya untuk Momen Terbaik Anda</h2>
                    </div>
                    <a href="https://wa.me/{{ config('emely.whatsapp', '6281234567890') }}?text={{ urlencode('Halo Emely Fashion, saya ingin konsultasi pesanan custom.') }}" target="_blank" rel="noopener" class="view-all-link">
                        Konsultasi Sekarang &rarr;
                    </a>
                </div>

                <div class="testimonials-grid">
                    <article class="testi-card">
                        <div class="testi-stars" aria-label="5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <p class="testi-quote">“Jahitannya super rapi, jatuhnya pas banget di badan sesuai ukuran yang saya request. Warna aslinya juga kalem dan mewah.”</p>
                        <div class="testi-author">
                            <span class="testi-avatar">NP</span>
                            <div>
                                <strong>Nadia Putri</strong>
                                <span>Tunik Brokat Custom</span>
                            </div>
                        </div>
                    </article>

                    <article class="testi-card">
                        <div class="testi-stars" aria-label="5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <p class="testi-quote">“Pesan sprei custom ukuran kasur tinggi 30 cm, hasilnya pas dan tidak mudah lepas. Bahannya adem dipakai tidur semalaman.”</p>
                        <div class="testi-author">
                            <span class="testi-avatar">SR</span>
                            <div>
                                <strong>Siti Rahma</strong>
                                <span>Sprei Floral Custom (King)</span>
                            </div>
                        </div>
                    </article>

                    <article class="testi-card">
                        <div class="testi-stars" aria-label="5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <p class="testi-quote">“Adminnya ramah banget bantu pilihin warna yang cocok. Proses pengerjaan cepat dan packing aman sampai tujuan.”</p>
                        <div class="testi-author">
                            <span class="testi-avatar">DA</span>
                            <div>
                                <strong>Dina Amelia</strong>
                                <span>Dress Midi &amp; Blus Pastel</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        @include('partials.palette')

        <!-- Section FAQ Singkat (Accordion) -->
        <section class="faq-section" id="faq">
            <div class="container">
                <div class="faq-wrap">
                    <div class="faq-intro">
                        <p class="eyebrow">Tanya Jawab</p>
                        <h2 class="shop__title">Pertanyaan yang Sering Diajukan</h2>
                        <p class="muted" style="margin-top:10px;">Masih ragu atau ingin konsultasi ukuran? Langsung chat admin via WhatsApp.</p>
                    </div>

                    <div class="faq-list">
                        <details class="faq-item" open>
                            <summary>Apakah semua produk Ready Stock atau Pre-Order?</summary>
                            <p>Seluruh produk Emely Fashion dibuat dengan sistem <strong>Pre-Order (Made-to-Order)</strong> agar ukuran, panjang, dan warna bisa disesuaikan dengan keinginan Anda.</p>
                        </details>
                        <details class="faq-item">
                            <summary>Berapa lama estimasi pengerjaannya?</summary>
                            <p>Rata-rata pengerjaan memakan waktu <strong>3–7 hari kerja</strong> tergantung tingkat kerumitan model dan antrean produksi.</p>
                        </details>
                        <details class="faq-item">
                            <summary>Apakah bisa request ukuran sendiri atau tinggi kasur sprei?</summary>
                            <p>Sangat bisa. Cukup pilih opsi <strong>Custom Ukuran</strong> di form pemesanan dan tuliskan detail ukuran badan atau tinggi kasur di kolom catatan.</p>
                        </details>
                        <details class="faq-item">
                            <summary>Bagaimana sistem pembayarannya?</summary>
                            <p>Setelah detail pesanan dikonfirmasi di WhatsApp, Anda dapat melakukan pembayaran DP atau lunas sesuai kesepakatan, dan kami kirimkan foto hasil jadi sebelum pengiriman.</p>
                        </details>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.benefits')
    </main>

    @include('partials.footer')

    <!-- Tombol Aksi Melayang: Daftar Favorit + WhatsApp -->
    <div class="floating-actions">
        <button type="button" class="fav-float" onclick="openFavoritesModal()" aria-label="Lihat daftar favorit" title="Produk Favorit">
            <x-icon name="heart" :size="20" :stroke="1.9" />
            <span class="fav-float__count" id="favCountBadge">0</span>
        </button>

        <a
            href="https://wa.me/{{ config('emely.whatsapp', '6281234567890') }}?text={{ urlencode('Halo Emely Fashion, saya ingin tanya produk / custom order.') }}"
            target="_blank"
            rel="noopener"
            class="wa-float-inline"
            aria-label="Chat WhatsApp Emely Fashion"
            title="Chat WhatsApp"
        >
            <x-icon name="wa" :size="22" :stroke="1.9" />
            <span class="wa-float__text">Chat WA</span>
        </a>
    </div>

    <!-- Modal Daftar Favorit -->
    <div class="order-modal" id="favModal" aria-hidden="true">
        <div class="order-modal__backdrop" onclick="closeFavoritesModal()"></div>
        <div class="order-modal__box" role="dialog" aria-modal="true" aria-labelledby="favModalTitle">
            <button type="button" class="order-modal__close" onclick="closeFavoritesModal()" aria-label="Tutup">&times;</button>
            <p class="eyebrow" style="margin-bottom:4px;">Tersimpan</p>
            <h3 id="favModalTitle" style="margin-bottom:16px;">Produk Favorit Anda</h3>
            <div class="fav-list" id="favListContainer"></div>
        </div>
    </div>

    <!-- Modal Form Pembelian WhatsApp -->
    <div class="order-modal" id="orderModal" aria-hidden="true">
        <div class="order-modal__backdrop" onclick="closeOrderModal()"></div>
        <div class="order-modal__box" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
            <button type="button" class="order-modal__close" onclick="closeOrderModal()" aria-label="Tutup">&times;</button>

            <div class="order-modal__product">
                <img id="modalProductImg" src="" alt="Produk">
                <div>
                    <p class="eyebrow" style="margin-bottom:4px;">Form Pemesanan (Pre-Order)</p>
                    <h3 id="orderModalTitle">Nama Produk</h3>
                    <p class="outfit-price" id="modalProductPrice">Rp 0</p>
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
                            <option value="Custom Ukuran">Custom Ukuran</option>
                            <option value="Sprei Single (120x200)">Sprei Single (120×200)</option>
                            <option value="Sprei Queen (160x200)">Sprei Queen (160×200)</option>
                            <option value="Sprei King (180x200)">Sprei King (180×200)</option>
                        </select>
                    </label>
                    <label>Jumlah (Qty)
                        <input type="number" id="orderQty" min="1" value="1" oninput="updateOrderTotal()" required>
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
                            <tr><td>S</td><td>92 cm</td><td>65–110 cm</td></tr>
                            <tr><td>M</td><td>98 cm</td><td>67–115 cm</td></tr>
                            <tr><td>L</td><td>104 cm</td><td>70–120 cm</td></tr>
                            <tr><td>XL</td><td>110 cm</td><td>72–125 cm</td></tr>
                        </tbody>
                    </table>
                    <p class="size-note"><strong>Sprei:</strong> Tinggi standar 20–25 cm (bisa request tinggi khusus di catatan).</p>
                </div>

                <label>Nama Lengkap
                    <input type="text" id="orderName" placeholder="Contoh: Nadia Putri" required>
                </label>

                <label>No. WhatsApp Aktif
                    <input type="tel" id="orderPhone" placeholder="Contoh: 081234567890" required>
                </label>

                <label>Alamat Pengiriman
                    <textarea id="orderAddress" rows="2" placeholder="Jalan, Kelurahan, Kecamatan, Kota" required></textarea>
                </label>

                <label>Catatan Tambahan (Opsional)
                    <input type="text" id="orderNote" placeholder="Contoh: Request panjang lengan / tinggi kasur">
                </label>

                <p class="order-eta-note">
                    Semua produk dibuat secara Pre-Order (estimasi 3–7 hari kerja) &bull; Kirim ke seluruh Indonesia.
                </p>

                <div class="order-total">
                    <span>Estimasi Total</span>
                    <strong id="orderTotalText">Rp 0</strong>
                </div>

                <button type="submit" class="btn btn--gold btn--block">
                    <x-icon name="wa" :size="20" :stroke="1.8" /> Kirim Pesanan ke WhatsApp
                </button>
            </form>
        </div>
    </div>

    <script>
        const EMELY_WA_NUMBER = "{{ config('emely.whatsapp', '6281234567890') }}";
        const FAV_STORAGE_KEY = 'emely_fashion_favorites';
        let selectedProduct = { name: '', price: 0 };

        function formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }

        // 1. Ganti gambar produk dengan crossfade + update label warna
        function changeGarmentImage(btn, colorLabel) {
            const card = btn.closest('.product-card');
            if (!card) return;

            card.querySelectorAll('.swatch-dot').forEach((d) => d.classList.remove('is-active'));
            btn.classList.add('is-active');
            card.dataset.selectedColor = colorLabel;

            const colorTextEl = card.querySelector('.selected-color-name');
            if (colorTextEl) colorTextEl.textContent = colorLabel;

            const imgEl   = card.querySelector('.product-card__img');
            const baseSrc = card.dataset.baseImg;
            const newSrc  = btn.dataset.img;

            if (!imgEl || !newSrc || imgEl.src === newSrc) return;

            imgEl.classList.add('is-swapping');
            setTimeout(() => {
                const loader = new Image();
                loader.onload = () => {
                    imgEl.src = newSrc;
                    imgEl.classList.remove('is-swapping');
                };
                loader.onerror = () => {
                    imgEl.src = baseSrc;
                    imgEl.classList.remove('is-swapping');
                };
                loader.src = newSrc;
            }, 150);
        }

        // 2. Favorit (localStorage) + Modal Daftar Favorit
        function getFavorites() {
            try {
                return JSON.parse(localStorage.getItem(FAV_STORAGE_KEY) || '[]');
            } catch {
                return [];
            }
        }

        function updateFavBadge() {
            const badge = document.getElementById('favCountBadge');
            if (badge) badge.textContent = getFavorites().length;
        }

        function toggleFavorite(btn, prodId) {
            let favs = getFavorites();
            if (favs.includes(prodId)) {
                favs = favs.filter((id) => id !== prodId);
                btn.classList.remove('is-active');
            } else {
                favs.push(prodId);
                btn.classList.add('is-active');
            }
            localStorage.setItem(FAV_STORAGE_KEY, JSON.stringify(favs));
            updateFavBadge();
        }

        function restoreFavorites() {
            const favs = getFavorites();
            document.querySelectorAll('.product-card__fav[data-fav-id]').forEach((btn) => {
                btn.classList.toggle('is-active', favs.includes(btn.dataset.favId));
            });
            updateFavBadge();
        }

        function openFavoritesModal() {
            const favs = getFavorites();
            const container = document.getElementById('favListContainer');
            if (!container) return;

            if (!favs.length) {
                container.innerHTML = '<p class="muted" style="text-align:center; padding:18px 0;">Belum ada produk favorit. Klik ikon hati pada katalog untuk menyimpannya.</p>';
            } else {
                const itemsHtml = favs.map((id) => {
                    const card = document.querySelector(`.product-card[data-id="${id}"]`);
                    if (!card) return '';
                    const name  = card.dataset.name || 'Produk';
                    const price = parseInt(card.dataset.price || '0', 10);
                    const color = card.dataset.selectedColor || '';
                    const img   = card.querySelector('.product-card__img')?.src || card.dataset.baseImg;
                    const escaped = name.replace(/'/g, "\\'");
                    return `
                        <div class="fav-item">
                            <img src="${img}" alt="${name}">
                            <div class="fav-item__info">
                                <strong>${name}</strong>
                                <span>${formatRupiah(price)} &bull; ${color}</span>
                            </div>
                            <button type="button" class="btn btn--dark btn--sm" onclick="closeFavoritesModal(); openOrderModal('${escaped} (${color})', ${price}, '${img}')">Pesan</button>
                        </div>
                    `;
                }).join('');
                container.innerHTML = itemsHtml || '<p class="muted" style="text-align:center; padding:18px 0;">Daftar favorit kosong.</p>';
            }

            document.getElementById('favModal').classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeFavoritesModal() {
            document.getElementById('favModal').classList.remove('is-open');
            document.body.style.overflow = '';
        }

        // 3. Panduan Ukuran
        function toggleSizeGuide() {
            const panel = document.getElementById('sizeGuidePanel');
            if (panel) panel.hidden = !panel.hidden;
        }

        // 4. Modal Order WhatsApp
        function openOrderModal(name, price, imgSrc) {
            selectedProduct = { name, price };
            document.getElementById('orderModalTitle').textContent = name;
            document.getElementById('modalProductPrice').textContent = formatRupiah(price);
            document.getElementById('modalProductImg').src = imgSrc;
            document.getElementById('orderQty').value = 1;

            const sizeGuide = document.getElementById('sizeGuidePanel');
            if (sizeGuide) sizeGuide.hidden = true;

            const sizeSelect = document.getElementById('orderSize');
            sizeSelect.value = name.toLowerCase().includes('sprei') ? 'Sprei Queen (160x200)' : 'M';

            updateOrderTotal();
            document.getElementById('orderModal').classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeOrderModal() {
            document.getElementById('orderModal').classList.remove('is-open');
            document.body.style.overflow = '';
        }

        function updateOrderTotal() {
            const qty = Math.max(1, parseInt(document.getElementById('orderQty').value || '1', 10));
            document.getElementById('orderTotalText').textContent = formatRupiah(selectedProduct.price * qty);
        }

        function sendOrderToWA(event) {
            event.preventDefault();
            const size    = document.getElementById('orderSize').value;
            const qty     = Math.max(1, parseInt(document.getElementById('orderQty').value || '1', 10));
            const name    = document.getElementById('orderName').value.trim();
            const phone   = document.getElementById('orderPhone').value.trim();
            const address = document.getElementById('orderAddress').value.trim();
            const note    = document.getElementById('orderNote').value.trim();
            const total   = formatRupiah(selectedProduct.price * qty);

            const message = [
                'Halo *Emely Fashion*, saya ingin memesan (Pre-Order):',
                '',
                `• *Produk:* ${selectedProduct.name}`,
                `• *Ukuran/Varian:* ${size}`,
                `• *Jumlah:* ${qty} pcs`,
                `• *Harga Satuan:* ${formatRupiah(selectedProduct.price)}`,
                `• *Estimasi Total:* ${total}`,
                '',
                '*Data Penerima:*',
                `• *Nama:* ${name}`,
                `• *No. WA:* ${phone}`,
                `• *Alamat:* ${address}`,
                note ? `• *Catatan:* ${note}` : null,
                '',
                'Mohon info estimasi pengerjaan & ongkirnya. Terima kasih!'
            ].filter(Boolean).join('\n');

            window.open(`https://wa.me/${EMELY_WA_NUMBER}?text=${encodeURIComponent(message)}`, '_blank', 'noopener');
            closeOrderModal();
        }

        // 5. Filter Kategori Katalog
        function filterCatalogBy(filterValue) {
            document.querySelectorAll('#catalogFilters .tab-link').forEach((b) => {
                b.classList.toggle('is-active', b.dataset.filter.toLowerCase() === filterValue.toLowerCase());
            });

            document.querySelectorAll('#catalogSlider .catalog-item').forEach((card) => {
                const match = filterValue === 'all' || card.dataset.category.toLowerCase() === filterValue.toLowerCase();
                if (match) {
                    card.style.display = 'flex';
                    requestAnimationFrame(() => card.classList.remove('is-hidden'));
                } else {
                    card.classList.add('is-hidden');
                    setTimeout(() => {
                        if (card.classList.contains('is-hidden')) card.style.display = 'none';
                    }, 260);
                }
            });

            const slider = document.getElementById('catalogSlider');
            if (slider) {
                slider.scrollTo({ left: 0, behavior: 'smooth' });
                setTimeout(updateCatalogArrows, 320);
            }
        }

        document.querySelectorAll('#catalogFilters .tab-link').forEach((btn) => {
            btn.addEventListener('click', () => filterCatalogBy(btn.dataset.filter));
        });

        // 6. Tombol Geser Kiri / Kanan + auto disabled
        function updateCatalogArrows() {
            const slider  = document.getElementById('catalogSlider');
            const prevBtn = document.getElementById('catalogPrevBtn');
            const nextBtn = document.getElementById('catalogNextBtn');
            if (!slider || !prevBtn || !nextBtn) return;

            const maxScroll = Math.max(0, slider.scrollWidth - slider.clientWidth - 4);
            prevBtn.disabled = slider.scrollLeft <= 4;
            nextBtn.disabled = slider.scrollLeft >= maxScroll;
        }

        function scrollCatalog(direction) {
            const slider = document.getElementById('catalogSlider');
            if (!slider) return;
            slider.scrollBy({ left: direction * slider.clientWidth * 0.75, behavior: 'smooth' });
        }

        const sliderEl = document.getElementById('catalogSlider');
        if (sliderEl) sliderEl.addEventListener('scroll', updateCatalogArrows, { passive: true });

        // 7. Scroll Reveal halus
        const revealTargets = document.querySelectorAll('main > section');
        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

            revealTargets.forEach((sec, idx) => {
                if (idx === 0) sec.classList.add('is-visible');
                else {
                    sec.classList.add('reveal');
                    revealObserver.observe(sec);
                }
            });
        }

        // 8. Scroll Spy Navbar & Smooth Scroll klik link
        const navLinks = document.querySelectorAll('.nav__link');
        const navbarEl = document.getElementById('navbar');
        const trackedSections = ['home', 'custom-request', 'catalog', 'cara-pesan', 'testimonials', 'faq']
            .map((id) => document.getElementById(id))
            .filter(Boolean);

        function setActiveNav(id) {
            navLinks.forEach((link) => {
                link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
            });
        }

        function updateNavbarOnScroll() {
            const scrollY = window.scrollY;
            if (navbarEl) navbarEl.classList.toggle('is-scrolled', scrollY > 40);

            let currentId = 'home';
            trackedSections.forEach((sec) => {
                if (scrollY >= sec.offsetTop - 150) currentId = sec.id;
            });
            setActiveNav(currentId);
        }

        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        window.addEventListener('resize', updateCatalogArrows);
        window.addEventListener('load', () => {
            restoreFavorites();
            updateCatalogArrows();
            if (window.location.hash) setActiveNav(window.location.hash.replace('#', ''));
            else updateNavbarOnScroll();
        });

        navLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href && href.startsWith('#')) {
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        history.pushState(null, '', href);
                        setActiveNav(href.replace('#', ''));
                    }
                }
                if (navbarEl) navbarEl.classList.remove('is-open');
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeOrderModal();
                closeFavoritesModal();
            }
        });

        const menuBtn = document.querySelector('.menu-toggle');
        if (menuBtn && navbarEl) {
            menuBtn.addEventListener('click', () => navbarEl.classList.toggle('is-open'));
        }
    </script>
@endsection