<!-- Announcement Bar -->
<div class="topbar">
    <div class="topbar__inner">
        <span>&#10024; Made-to-Order &bull; Bebas request model, motif kain, dan ukuran custom</span>
        <a href="#custom-request" class="topbar__link">Konsultasi Gratis &rarr;</a>
    </div>
</div>

<!-- Main Header / Navbar -->
<header class="navbar" id="navbar">
    <div class="navbar__inner">
        <a href="#home" class="brand">
            <div class="brand__row">
                <span class="brand__name">Emely Fashion</span>
                <x-icon name="heart" :size="18" :stroke="1.6" class="brand__heart" />
            </div>
            <span class="brand__tag">Custom Fashion &amp; Sprei Made-to-Order</span>
        </a>

        <nav class="nav" aria-label="Navigasi utama">
            <a href="#home" class="nav__link is-active">Home</a>
            <a href="#custom-request" class="nav__link">Custom Request</a>
            <a href="#catalog" class="nav__link">Koleksi</a>
            <a href="#palette" class="nav__link">Portofolio</a>
        </nav>

        <div class="navbar__right">
            <a
                href="https://wa.me/{{ config('emely.whatsapp', '6281234567890') }}?text={{ urlencode('Halo Emely Fashion, saya ingin konsultasi pesanan custom.') }}"
                target="_blank"
                rel="noopener"
                class="btn btn--dark btn--nav"
            >
                <x-icon name="wa" :size="17" :stroke="1.8" />
                <span>Order via WA</span>
            </a>

            <button type="button" class="menu-toggle" aria-label="Buka menu navigasi">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>