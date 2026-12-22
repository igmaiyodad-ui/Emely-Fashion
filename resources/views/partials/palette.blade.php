<section class="palette-promo" id="palette">
    <div class="container">
        <div class="palette-promo__grid">
            <!-- Kiri: Portofolio & Sertifikasi -->
            <div class="portfolio-card">
                <div class="portfolio-card__head">
                    <div>
                        <p class="eyebrow" style="margin-bottom: 6px;">Kredibilitas &amp; Karya</p>
                        <h2 class="palette-card__title">Portofolio &amp; Sertifikasi</h2>
                        <p class="muted" style="margin-top: 6px;">
                            Bukti kualitas jahitan rapi, pola presisi, dan kepercayaan pelanggan Emely Fashion.
                        </p>
                    </div>
                </div>

                <div class="portfolio-grid">
                    <!-- Item 1: Sertifikat -->
                    <article class="porto-item">
                        <div class="porto-item__badge">Sertifikat</div>
                        <div class="porto-item__icon">
                            <x-icon name="sparkle" :size="20" :stroke="1.6" />
                        </div>
                        <h3>Sertifikasi Tata Busana</h3>
                        <p>Terlatih dalam teknik pecah pola, jahit halus, dan finishing butik standar profesional.</p>
                    </article>

                    <!-- Item 2: Hasil Karya -->
                    <article class="porto-item">
                        <div class="porto-item__badge">Karya</div>
                        <div class="porto-item__icon">
                            <x-icon name="hanger" :size="20" :stroke="1.6" />
                        </div>
                        <h3>500+ Pakaian Custom</h3>
                        <p>Daster, tunik, blus, outer, hingga dress keluarga yang dijahit pas sesuai ukuran tubuh.</p>
                    </article>

                    <!-- Item 3: Sprei -->
                    <article class="porto-item">
                        <div class="porto-item__badge">Home Living</div>
                        <div class="porto-item__icon">
                            <x-icon name="heart" :size="20" :stroke="1.6" />
                        </div>
                        <h3>Sprei &amp; Bed Sheet Custom</h3>
                        <p>Ukuran kasur bebas request (120–200 cm) dengan karet keliling kuat dan bahan adem.</p>
                    </article>

                    <!-- Item 4: Kualitas -->
                    <article class="porto-item">
                        <div class="porto-item__badge">Kualitas</div>
                        <div class="porto-item__icon">
                            <x-icon name="check" :size="20" :stroke="1.8" />
                        </div>
                        <h3>Kontrol Kualitas Ketat</h3>
                        <p>Setiap pesanan dicek kerapian jahitan dan kesesuaian motif sebelum dikirim ke pelanggan.</p>
                    </article>
                </div>
            </div>

            <!-- Kanan: Highlight Karya Unggulan -->
            <div class="promo-card portfolio-highlight">
                <div class="promo-card__text">
                    <p class="eyebrow" style="margin-bottom: 4px;">Highlight Karya</p>
                    <h2 class="promo-card__title">Dijahit dengan teliti, pas di badan</h2>
                    <p class="promo-card__copy">
                        Punya foto model impian atau kain sendiri? Kami bantu wujudkan menjadi pakaian yang nyaman dipakai sehari-hari maupun acara spesial.
                    </p>
                    <a href="#catalog" class="btn btn--dark btn--sm">
                        Lihat Katalog
                    </a>
                </div>
                <div class="promo-card__art">
                    <img
                        src="{{ asset('images/Pakaian (4).jpeg') }}"
                        alt="Outer batik panjang karya Emely Fashion"
                        loading="lazy"
                    >
                </div>
            </div>
        </div>
    </div>
</section>