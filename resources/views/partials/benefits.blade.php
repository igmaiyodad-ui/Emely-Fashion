<section class="benefits" id="benefits">
    <div class="benefits__inner">
        @foreach (config('emely.benefits') as $benefit)
            <div class="benefit">
                <x-icon :name="$benefit['icon']" :size="52" :stroke="1.1" class="benefit__icon" />
                <div>
                    <h3>{{ $benefit['title'] }}</h3>
                    <p>{!! nl2br(e($benefit['text'])) !!}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
