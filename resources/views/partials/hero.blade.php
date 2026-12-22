<section class="hero" id="home">
    <div class="hero__inner">
        <div class="hero__content">
            <h1 class="hero__title">
                Choose <span class="accent">your look,</span><br>
                live <span class="accent">your day!</span>
            </h1>
            <p class="hero__text">
                Enter the temperature and discover<br>
                perfect look suggestions for you<br>
                to shine on any occasion.
            </p>
            <a href="#weather" class="btn btn--dark btn--lg">
                <x-icon name="hanger" :size="24" /> Get started
            </a>
        </div>
    </div>

    <div class="hero__art">
        @if (config('emely.hero_image'))
            <img src="{{ asset('images/'.config('emely.hero_image')) }}" alt="Clothes rack with a curated wardrobe">
        @else
            @include('partials.hero-illustration')
        @endif
    </div>
</section>
