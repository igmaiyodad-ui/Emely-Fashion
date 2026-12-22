<section class="suggestions-section" id="suggestions">
    <div class="section-header">
        <h2 class="section-title">
            Rekomendasi untukmu <x-icon name="heart" :size="22" :stroke="1.6" class="gold" />
        </h2>
    </div>

    @include('partials.outfit-cards', ['outfits' => $outfits ?? []])
</section>