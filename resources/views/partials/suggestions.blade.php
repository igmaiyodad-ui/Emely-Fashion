<section class="suggestions" id="suggestions">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">
                Suggestions for you <x-icon name="heart" :size="22" :stroke="1.6" class="gold" />
            </h2>
            <a href="#catalog" class="pill-link">Lihat Semua</a>
        </div>

        @include('partials.outfit-cards', ['outfits' => $outfits ?? []])
    </div>
</section>