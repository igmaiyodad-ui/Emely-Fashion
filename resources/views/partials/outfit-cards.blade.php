<section class="suggestions-section" id="suggestions">
    <div class="section-header">
        <h2>Suggestions for you <span class="sparkle">✦</span></h2>
        <a href="#catalog" class="view-all">View all</a>
    </div>

    <div class="outfit-grid">
        @foreach(config('emely.suggestions') as $item)
            <article class="outfit-card">
                <div class="outfit-image-wrapper">
                    <span class="temp-badge">{{ $item['temp'] }}</span>
                    <img 
                        src="{{ asset($item['image']) }}" 
                        alt="{{ $item['alt'] }}" 
                        class="outfit-photo"
                        loading="lazy"
                    >
                </div>
                <div class="outfit-meta">
                    <h3>{{ $item['title'] }}</h3>
                    <div class="outfit-tags">
                        @foreach($item['tags'] as $tag)
                            <span class="tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>