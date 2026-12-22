<section class="benefits" id="benefits">
    <div class="benefits__inner">
        @foreach (config('emely.benefits', [
            [
                'icon'  => 'hanger',
                'title' => 'Organize',
                'text'  => "Your wardrobe\nin one place",
            ],
            [
                'icon'  => 'sparkles',
                'title' => 'Get inspired',
                'text'  => "Daily look ideas\nfor any weather",
            ],
            [
                'icon'  => 'heart',
                'title' => 'Discover',
                'text'  => "Fresh styles\nmatched to you",
            ],
            [
                'icon'  => 'calendar',
                'title' => 'Plan',
                'text'  => "Mix and match\nyour outfits easily",
            ],
        ]) as $benefit)
            <div class="benefit">
                <x-icon :name="$benefit['icon'] ?? 'sparkles'" :size="52" :stroke="1.1" class="benefit__icon" />
                <div>
                    <h3>{{ $benefit['title'] ?? '' }}</h3>
                    <p>{!! nl2br(e($benefit['text'] ?? '')) !!}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>