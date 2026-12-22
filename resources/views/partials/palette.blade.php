@php
    $portfolioItems = [
        ['badge' => 'Sertifikat', 'icon' => 'sparkle',
         'title' => 'Sertifikasi Tata Busana',
         'text' => 'Terlatih dalam teknik pecah pola, jahit halus, dan finishing butik standar profesional.'],
        ['badge' => 'Karya', 'icon' => 'hanger',
         'title' => '500+ Pakaian Custom',
         'text' => 'Daster, tunik, blus, outer, hingga dress keluarga yang dijahit pas sesuai ukuran tubuh.'],
        ['badge' => 'Home Living', 'icon' => 'heart',
         'title' => 'Sprei & Bed Sheet Custom',
         'text' => 'Ukuran kasur bebas request (120–200 cm) dengan karet keliling kuat dan bahan adem.'],
        ['badge' => 'Kualitas', 'icon' => 'check',
         'title' => 'Kontrol Kualitas Ketat',
         'text' => 'Setiap pesanan dicek kerapian jahitan dan kesesuaian motif sebelum dikirim ke pelanggan.'],
    ];
@endphp

<section class="palette-promo" id="palette" aria-labelledby="portfolio-title">
    <div class="container">
        <div class="palette-promo__grid">
            {{-- Kiri: Portofolio & Sertifikasi --}}
            <div class="portfolio-card">
                <header class="portfolio-card__head">
                    <div>
                        <p class="eyebrow" style="margin-bottom: 6px;">Kredibilitas &amp; Karya</p>
                        <h2 class="palette-card__title" id="portfolio-title">Portofolio &amp; Sertifikasi</h2>
                        <p class="muted" style="margin-top: 6px;">
                            Bukti kualitas jahitan rapi, pola presisi, dan kepercayaan pelanggan Emely Fashion.
                        </p>
                    </div>
                </header>

                <div class="portfolio-grid">
                    @foreach ($portfolioItems as $item)
                        <article class="porto-item">
                            <div class="porto-item__badge">{{ $item['badge'] }}</div>
                            <div class="porto-item__icon" aria-hidden="true">
                                @if ($item['icon'] === 'check')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                @else
                                    <x-icon :name="$item['icon']" :size="20" :stroke="1.6" />
                                @endif
                            </div>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Kanan: Highlight Karya Unggulan --}}
            <div class="promo-card portfolio-highlight">
                <div class="promo-card__text">
                    <p class="eyebrow" style="margin-bottom: 4px;">Highlight Karya</p>
                    <h2 class="promo-card__title">Dijahit dengan teliti, pas di badan</h2>
                    <p class="promo-card__copy">
                        Punya foto model impian atau kain sendiri? Kami bantu wujudkan menjadi pakaian yang nyaman dipakai sehari-hari maupun acara spesial.
                    </p>
                    <a href="#catalog" class="btn btn--dark btn--sm">Lihat Katalog</a>
                </div>
                <div class="promo-card__art">
                    <img
                        src="{{ asset('images/' . rawurlencode('Pakaian (4).jpeg')) }}"
                        alt="Outer batik panjang karya Emely Fashion"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
            </div>
        </div>
    </div>
</section>