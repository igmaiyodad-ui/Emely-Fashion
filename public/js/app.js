/* Emely Fashion – small vanilla JS helpers (no build step needed) */
(function () {
    'use strict';

    const $  = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    /* ---------- Mobile menu ---------- */
    const navbar = $('.navbar');
    const menuToggle = $('#menuToggle');
    if (menuToggle && navbar) {
        menuToggle.addEventListener('click', () => {
            const open = navbar.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(open));
        });
        $$('.nav__link').forEach((link) => link.addEventListener('click', () => {
            navbar.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
        }));
    }

    /* ---------- Temperature slider ---------- */
    const range = $('#tempRange');
    const value = $('#tempValue');
    const icons = $('#weatherIcons');
    let weather = 'sun';

    // Temperature -> weather icon (used until the visitor picks one manually)
    const weatherFor = (t) => (t >= 21 ? 'sun' : t >= 16 ? 'partly' : t >= 11 ? 'cloud' : t >= 6 ? 'rain' : 'snow');

    function selectWeather(key) {
        weather = key;
        $$('.weather-icon', icons).forEach((btn) => btn.classList.toggle('is-active', btn.dataset.weather === key));
    }

    function setTemp(next, auto = true) {
        if (!range) return;
        const min = Number(range.min), max = Number(range.max);
        const t = Math.max(min, Math.min(max, Number(next)));
        range.value = t;
        value.textContent = t;
        range.style.setProperty('--pct', ((t - min) / (max - min)) * 100 + '%');
        if (auto) selectWeather(weatherFor(t));
    }

    if (range) {
        setTemp(range.value, false);
        range.addEventListener('input', () => setTemp(range.value));
        $('#tempMinus').addEventListener('click', () => setTemp(Number(range.value) - 1));
        $('#tempPlus').addEventListener('click', () => setTemp(Number(range.value) + 1));
        $$('.weather-icon', icons).forEach((btn) => btn.addEventListener('click', () => selectWeather(btn.dataset.weather)));
    }

    /* ---------- Favorites (saved in the browser) ---------- */
    const FAV_KEY = 'emely:favorites';
    const readFavs = () => { try { return JSON.parse(localStorage.getItem(FAV_KEY)) || []; } catch (e) { return []; } };
    const writeFavs = (list) => { try { localStorage.setItem(FAV_KEY, JSON.stringify(list)); } catch (e) { /* storage unavailable */ } };

    function paintFavs() {
        const favs = readFavs();
        $$('.fav').forEach((btn) => {
            const on = favs.includes(btn.dataset.look);
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-pressed', String(on));
        });
    }

    document.addEventListener('click', (event) => {
        const btn = event.target.closest('.fav');
        if (!btn) return;
        const favs = readFavs();
        const idx = favs.indexOf(btn.dataset.look);
        idx === -1 ? favs.push(btn.dataset.look) : favs.splice(idx, 1);
        writeFavs(favs);
        paintFavs();
    });
    paintFavs();

    /* ---------- Look suggestions (calls the Laravel /suggestions route) ---------- */
    const grid = $('#lookGrid');
    const seeBtn = $('#seeSuggestions');

    async function loadSuggestions() {
        if (!grid || !range) return;
        const url = new URL(grid.dataset.url, window.location.origin);
        url.searchParams.set('temp', range.value);
        if (weather) url.searchParams.set('weather', weather);

        grid.classList.add('is-loading');
        try {
            const response = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Request failed: ' + response.status);
            grid.innerHTML = await response.text();
            paintFavs();
            grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (error) {
            console.error(error);
        } finally {
            grid.classList.remove('is-loading');
        }
    }
    if (seeBtn) seeBtn.addEventListener('click', loadSuggestions);

    /* ---------- Palette swatches: click to copy the color code ---------- */
    $$('.swatch').forEach((swatch) => swatch.addEventListener('click', async () => {
        const hex = swatch.dataset.hex;
        const original = swatch.title;
        try { await navigator.clipboard.writeText(hex); swatch.title = 'Copied ' + hex; } catch (e) { swatch.title = hex; }
        swatch.classList.add('is-copied');
        setTimeout(() => { swatch.classList.remove('is-copied'); swatch.title = original; }, 1400);
    }));
})();
