<section class="suggestions" id="looks">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">
                Suggestions for you
                <x-icon name="heart" :size="20" :stroke="1.8" class="gold" />
            </h2>
            <a href="#looks" class="pill-link">View all</a>
        </div>

        <div class="look-grid" id="lookGrid" data-url="{{ route('suggestions') }}" aria-live="polite">
            @include('partials.outfit-cards', ['outfits' => $outfits])
        </div>
    </div>
</section>
