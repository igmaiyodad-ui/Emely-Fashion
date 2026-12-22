/* ==========================================================================
   Emely Fashion – Landing Page Interactivity
   - Navbar mobile toggle & smooth scroll + scroll-spy (#home, #catalog, #custom-request, #palette)
   - Catalog category filter + slider controls
   - Favorites persistence (localStorage) + modal list (tanpa harga)
   - WhatsApp order modal & size guide toggle (tanpa harga & tanpa alamat)
   ========================================================================== */

(() => {
    'use strict';

    const WA_PHONE = window.EMELY_WA_PHONE || '6281234567890';
    const FAV_KEY = 'emely_favorites_v1';

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    /* ----------------------------------------------------------------------
       1. Navbar Toggle & Scroll-Spy
       ---------------------------------------------------------------------- */
    const navbar = $('#navbar');
    const menuToggle = $('#menuToggle');
    const navLinks = $$('.nav__link');
    const trackedSections = ['home', 'catalog', 'cara-pesan', 'custom-request', 'palette', 'faq']
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    if (menuToggle && navbar) {
        menuToggle.addEventListener('click', () => {
            const isOpen = navbar.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    function setActiveNav(id) {
        const mapped = (id === 'shop' || id === 'cara-pesan') ? 'catalog' : id;
        navLinks.forEach((link) => {
            const href = link.getAttribute('href') || '';
            link.classList.toggle('is-active', href === `#${id}` || href === `#${mapped}`);
        });
    }

    function updateNavbarOnScroll() {
        const scrollY = window.scrollY;
        if (navbar) navbar.classList.toggle('is-scrolled', scrollY > 36);

        if (scrollY < 120) {
            setActiveNav('home');
            return;
        }

        const triggerLine = 170;
        let currentId = 'home';

        trackedSections.forEach((sec) => {
            const rect = sec.getBoundingClientRect();
            if (rect.top <= triggerLine) currentId = sec.id;
        });

        setActiveNav(currentId);
    }

    navLinks.forEach((link) => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href') || '';
            if (!href.startsWith('#')) return;

            const targetId = href.slice(1);
            const target = targetId === 'home'
                ? (document.getElementById('home') || document.body)
                : document.getElementById(targetId);

            if (!target) return;

            e.preventDefault();
            if (targetId === 'home' && !document.getElementById('home')) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            history.replaceState(null, '', href);
            setActiveNav(targetId);

            if (navbar) {
                navbar.classList.remove('is-open');
                menuToggle?.setAttribute('aria-expanded', 'false');
            }
        });
    });

    /* ----------------------------------------------------------------------
       2. Catalog Slider & Category Filter
       ---------------------------------------------------------------------- */
    function updateCatalogArrows() {
        const slider = $('#catalogSlider');
        const prevBtn = $('#catalogPrevBtn');
        const nextBtn = $('#catalogNextBtn');
        if (!slider || !prevBtn || !nextBtn) return;

        const maxScroll = Math.max(0, slider.scrollWidth - slider.clientWidth);
        prevBtn.disabled = slider.scrollLeft <= 4;
        nextBtn.disabled = maxScroll <= 4 || slider.scrollLeft >= maxScroll - 4;
    }

    function scrollCatalog(direction) {
        const slider = $('#catalogSlider');
        if (!slider) return;
        const step = Math.max(300, slider.clientWidth * 0.85);
        slider.scrollBy({ left: direction * step, behavior: 'smooth' });
        setTimeout(updateCatalogArrows, 360);
    }

    function filterCatalogBy(category, activeBtn = null) {
        const slider = $('#catalogSlider');
        const items = $$('.catalog-item');
        const tabs = $$('#catalogFilters .tab-link');

        if (activeBtn) {
            tabs.forEach((btn) => btn.classList.toggle('is-active', btn === activeBtn));
        } else {
            let matched = false;
            tabs.forEach((btn) => {
                const isMatch =
                    (category === 'all' && btn.dataset.filter === 'all' && btn.textContent.trim().toLowerCase() === 'semua') ||
                    (!matched && category !== 'all' && btn.dataset.filter === category);
                if (isMatch) matched = true;
                btn.classList.toggle('is-active', isMatch);
            });
        }

        items.forEach((card) => {
            const cardCat = (card.dataset.category || '').toLowerCase();
            const show = category === 'all' || cardCat === String(category).toLowerCase();
            card.classList.toggle('is-hidden', !show);
            card.style.display = show ? '' : 'none';
        });

        if (slider) {
            slider.scrollTo({ left: 0, behavior: 'smooth' });
            setTimeout(updateCatalogArrows, 320);
        }
    }

    function bindCatalogTabs() {
        $$('#catalogFilters .tab-link').forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter || 'all';
                filterCatalogBy(filter, btn);
            });
        });

        const slider = $('#catalogSlider');
        if (slider) {
            slider.addEventListener('scroll', updateCatalogArrows, { passive: true });
        }
    }

    function bindCategoryClicks() {
        $$('.cat-strip .cat-chip').forEach((chip) => {
            chip.addEventListener('click', () => {
                $$('.cat-strip .cat-chip').forEach((c) => c.classList.remove('is-selected'));
                chip.classList.add('is-selected');
            });
        });
    }

    /* ----------------------------------------------------------------------
       3. Favorites (localStorage + Modal)
       ---------------------------------------------------------------------- */
    function readFavorites() {
        try {
            const raw = localStorage.getItem(FAV_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    }

    function writeFavorites(ids) {
        try {
            localStorage.setItem(FAV_KEY, JSON.stringify(ids));
        } catch {
            // Abaikan error storage quota/private mode
        }
    }

    function getProductInfoById(id) {
        const card = $(`.product-card[data-id="${CSS.escape(id)}"]`);
        if (!card) return null;
        return {
            id,
            name: card.dataset.name || 'Produk Emely Fashion',
            image: $('.product-card__img', card)?.src || card.dataset.baseImg || '',
        };
    }

    function paintFavs() {
        const favIds = readFavorites();
        const badge = $('#favCountBadge');
        if (badge) badge.textContent = String(favIds.length);

        $$('.product-card__fav').forEach((btn) => {
            const id = btn.dataset.favId;
            btn.classList.toggle('is-active', favIds.includes(id));
        });
    }

    function toggleFavorite(btn, id) {
        const current = readFavorites();
        const exists = current.includes(id);
        const next = exists ? current.filter((item) => item !== id) : [...current, id];
        writeFavorites(next);
        paintFavs();

        if (btn) {
            btn.classList.toggle('is-active', !exists);
        }
    }

    function renderFavoritesModal() {
        const container = $('#favListContainer');
        if (!container) return;

        const favIds = readFavorites();
        if (!favIds.length) {
            container.innerHTML = '<p class="muted">Belum ada produk favorit tersimpan. Klik ikon hati pada katalog.</p>';
            return;
        }

        container.innerHTML = favIds
            .map((id) => {
                const info = getProductInfoById(id) || {
                    id,
                    name: id,
                    image: '',
                };
                const safeName = info.name.replace(/'/g, "\\'");
                return `
                    <div class="fav-item">
                        <img src="${info.image}" alt="${info.name}">
                        <div class="fav-item__info">
                            <strong>${info.name}</strong>
                            <span class="muted">Pre-Order</span>
                        </div>
                        <button type="button" class="btn btn--dark btn--order" style="width:auto;padding:8px 14px;"
                            onclick="closeFavoritesModal(); openOrderModal('${safeName}', 0, '${info.image}')">
                            Pesan
                        </button>
                    </div>
                `;
            })
            .join('');
    }

    function openFavoritesModal() {
        const modal = $('#favModal');
        if (!modal) return;
        renderFavoritesModal();
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeFavoritesModal() {
        const modal = $('#favModal');
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    /* ----------------------------------------------------------------------
       4. Order Modal & WhatsApp Checkout (Tanpa Harga & Tanpa Alamat)
       ---------------------------------------------------------------------- */
    let activeOrderProduct = 'Produk Emely Fashion';

    function toggleSizeGuide() {
        const panel = $('#sizeGuidePanel');
        if (panel) panel.hidden = !panel.hidden;
    }

    function openOrderModal(productName, _price, imageSrc) {
        const modal = $('#orderModal');
        if (!modal) return;

        activeOrderProduct = productName || 'Produk Emely Fashion';

        const titleEl = $('#orderModalTitle');
        const imgEl = $('#modalProductImg');
        const qtyEl = $('#orderQty');

        if (titleEl) titleEl.textContent = activeOrderProduct;
        if (imgEl && imageSrc) imgEl.src = imageSrc;
        if (qtyEl) qtyEl.value = '1';

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeOrderModal() {
        const modal = $('#orderModal');
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    function sendOrderToWA(event) {
        event.preventDefault();

        const size = $('#orderSize')?.value || 'M';
        const qty = Math.max(1, Number($('#orderQty')?.value || 1));
        const name = ($('#orderName')?.value || '').trim();
        const phone = ($('#orderPhone')?.value || '').trim();
        const note = ($('#orderNote')?.value || '').trim();

        const lines = [
            'Halo Emely Fashion, saya ingin melakukan pemesanan (Pre-Order):',
            `- Produk: ${activeOrderProduct}`,
            `- Ukuran/Varian: ${size}`,
            `- Jumlah: ${qty}`,
            `- Nama: ${name}`,
            `- No. WA: ${phone}`,
        ];
        if (note) lines.push(`- Catatan: ${note}`);

        const url = `https://wa.me/${WA_PHONE}?text=${encodeURIComponent(lines.join('\n'))}`;
        window.open(url, '_blank', 'noopener');
    }

    /* ----------------------------------------------------------------------
       5. Global Listeners & Exports
       ---------------------------------------------------------------------- */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeOrderModal();
            closeFavoritesModal();
        }
    });

    window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
    window.addEventListener('resize', updateCatalogArrows);

    window.addEventListener('DOMContentLoaded', () => {
        bindCatalogTabs();
        bindCategoryClicks();
        paintFavs();
        updateCatalogArrows();
    });

    window.addEventListener('load', () => {
        paintFavs();
        updateCatalogArrows();
        if (window.location.hash === '#home' && !document.getElementById('home')) {
            window.scrollTo({ top: 0, behavior: 'instant' });
            setActiveNav('home');
        } else if (window.location.hash) {
            setActiveNav(window.location.hash.replace('#', ''));
        } else {
            updateNavbarOnScroll();
        }
    });

    window.toggleFavorite      = toggleFavorite;
    window.openFavoritesModal  = openFavoritesModal;
    window.closeFavoritesModal = closeFavoritesModal;
    window.toggleSizeGuide     = toggleSizeGuide;
    window.openOrderModal      = openOrderModal;
    window.closeOrderModal     = closeOrderModal;
    window.sendOrderToWA       = sendOrderToWA;
    window.scrollCatalog       = scrollCatalog;
    window.filterCatalogBy     = filterCatalogBy;
})();