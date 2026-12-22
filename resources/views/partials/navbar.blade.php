<header class="navbar" id="top">
    <div class="navbar__inner">
        <a href="{{ url('/') }}" class="brand" aria-label="{{ config('emely.brand.name', 'Emely Fashion') }}">
            <span class="brand__row">
                <span class="brand__name">{{ config('emely.brand.name', 'Emely Fashion') }}</span>
                <x-icon name="heart" :size="22" :stroke="1.8" class="brand__heart" />
            </span>
            <span class="brand__tag">{{ config('emely.brand.tagline', 'Curated looks matched to your day & weather.') }}</span>
        </a>

        <nav class="nav" id="nav" aria-label="Main navigation">
            @foreach (config('emely.nav', [
                ['label' => 'Home', 'href' => '#top'],
                ['label' => 'Suggestions', 'href' => '#suggestions'],
                ['label' => 'Shop', 'href' => '#shop'],
                ['label' => 'Palette', 'href' => '#palette'],
            ]) as $i => $item)
                <a href="{{ $item['href'] }}" class="nav__link {{ $i === 0 ? 'is-active' : '' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="navbar__right">
            <button type="button" class="icon-btn" aria-label="Notifications">
                <x-icon name="bell" :size="28" :stroke="1.5" />
            </button>
            <span class="avatar" aria-hidden="true"></span>
            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>