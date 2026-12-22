@extends('layouts.app')

@section('title', 'Emely Fashion – Choose your look, live your day')

@section('content')
    @include('partials.navbar')

    <main>
        @include('partials.hero')
        @include('partials.weather')
        @include('partials.suggestions', ['outfits' => $outfits ?? []])
        @include('partials.shop-categories')
        @include('partials.promo-banners')

        <!-- Katalog Produk Tambahan (Bisa Dipesan ke WA) -->
        <section class="catalog-section" id="catalog">
            <div class="container">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Koleksi Siap Pesan</p>
                        <h2 class="section-title">Pilihan Produk Lainnya</h2>
                    </div>
                </div>

                <div class="outfit-grid">
                    @foreach (config('emely.catalog', [
                        ['name' => 'Celana Panjang Plaid Merah', 'category' => 'Bottoms', 'image' => 'images/Celana Panjang.jpeg', 'price' => 145000],
                        ['name' => 'Celana Pendek Etnik Kuning', 'category' => 'Bottoms', 'image' => 'images/Celana Pendek.jpeg', 'price' => 89000],
                        ['name' => 'Dress Midi Kuning Abstrak', 'category' => 'Dresses', 'image' => 'images/Pakaian (2).jpeg', 'price' => 185000],
                        ['name' => 'Dress Hitam Floral Pastel', 'category' => 'Dresses', 'image' => 'images/Pakaian (5).jpeg', 'price' => 175000],
                    ]) as $prod)
                        @php
                            $rawPrice = is_numeric($prod['price']) ? (int) $prod['price'] : (int) preg_replace('/\D/', '', $prod['price']);
                        @endphp
                        <article class="outfit-card">
                            <div class="outfit-image-wrapper">
                                <span class="temp-badge">{{ $prod['category'] ?? 'Ready' }}</span>
                                <img src="{{ asset($prod['image']) }}" alt="{{ $prod['name'] }}" class="outfit-photo" loading="lazy">
                            </div>
                            <div class="outfit-meta">
                                <h3>{{ $prod['name'] }}</h3>
                                <p class="outfit-price">Rp {{ number_format($rawPrice, 0, ',', '.') }}</p>
                                <button
                                    type="button"
                                    class="btn btn--dark btn--sm btn--order"
                                    onclick="openOrderModal('{{ addslashes($prod['name']) }}', {{ $rawPrice }}, '{{ asset($prod['image']) }}')"
                                >
                                    Pesan via WA
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.palette')
        @include('partials.benefits')
        @include('partials.cta')
    </main>

    @include('partials.footer')

    <!-- Modal Form Pembelian WhatsApp -->
    <div class="order-modal" id="orderModal" aria-hidden="true">
        <div class="order-modal__backdrop" onclick="closeOrderModal()"></div>
        <div class="order-modal__box" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
            <button type="button" class="order-modal__close" onclick="closeOrderModal()" aria-label="Tutup">&times;</button>

            <div class="order-modal__product">
                <img id="modalProductImg" src="" alt="Produk">
                <div>
                    <p class="eyebrow" style="margin-bottom:4px;">Form Pemesanan</p>
                    <h3 id="orderModalTitle">Nama Produk</h3>
                    <p class="outfit-price" id="modalProductPrice">Rp 0</p>
                </div>
            </div>

            <form id="waOrderForm" class="order-form" onsubmit="sendOrderToWA(event)">
                <div class="order-form__row">
                    <label>Ukuran
                        <select id="orderSize" required>
                            <option value="S">S</option>
                            <option value="M" selected>M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="Custom Ukuran">Custom Ukuran</option>
                        </select>
                    </label>
                    <label>Jumlah (Qty)
                        <input type="number" id="orderQty" min="1" value="1" oninput="updateOrderTotal()" required>
                    </label>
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
                    <input type="text" id="orderNote" placeholder="Contoh: Request panjang lengan / bungkus kado">
                </label>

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
        let selectedProduct = { name: '', price: 0 };

        function formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }

        function openOrderModal(name, price, imgSrc) {
            selectedProduct = { name, price };
            document.getElementById('orderModalTitle').textContent = name;
            document.getElementById('modalProductPrice').textContent = formatRupiah(price);
            document.getElementById('modalProductImg').src = imgSrc;
            document.getElementById('orderQty').value = 1;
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
                'Halo *Emely Fashion*, saya ingin memesan:',
                '',
                `• *Produk:* ${selectedProduct.name}`,
                `• *Ukuran:* ${size}`,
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
                'Mohon info ketersediaan & ongkirnya. Terima kasih!'
            ].filter(Boolean).join('\n');

            const url = `https://wa.me/${EMELY_WA_NUMBER}?text=${encodeURIComponent(message)}`;
            window.open(url, '_blank', 'noopener');
            closeOrderModal();
        }
    </script>
@endsection