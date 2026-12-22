<header class="navbar" id="navbar">
    <div class="navbar__inner">
        <a href="#home" class="brand">
            <div class="brand__row">
                <span class="brand__name">Emely Fashion</span>
                <x-icon name="heart" :size="18" :stroke="1.6" class="brand__heart" />
            </div>
            <span class="brand__tag">Busana Custom &amp; Sprei Pre-Order</span>
        </a>

        <nav class="nav" aria-label="Navigasi utama">
            <a href="#home" class="nav__link is-active">Beranda</a>
            <a href="#catalog" class="nav__link">Koleksi</a>
            <a href="#custom-request" class="nav__link">Pesan Kustom</a>
            <a href="#palette" class="nav__link">Portofolio</a>
        </nav>

        <div class="navbar__right">
            <button type="button" class="nav-fav-btn" onclick="openFavoritesModal()" aria-label="Lihat daftar favorit"
                title="Produk Favorit">
                <x-icon name="heart" :size="18" :stroke="1.8" />
                <span class="nav-fav-btn__count" id="favCountBadge">0</span>
            </button>

            <a
                href="https://wa.me/{{ config('emely.whatsapp', '6281234567890') }}?text={{ urlencode('Halo Emely Fashion, saya ingin konsultasi pesanan kustom.') }}"
                target="_blank"
                rel="noopener"
                class="btn btn--dark btn--nav"
            >
                <x-icon name="wa" :size="17" :stroke="1.8" />
                <span>Chat WA</span>
            </a>

            <button type="button" id="menuToggle" class="menu-toggle" aria-label="Buka menu navigasi" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>