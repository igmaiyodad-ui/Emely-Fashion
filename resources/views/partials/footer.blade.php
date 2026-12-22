<footer class="footer" id="contact">
    <div class="footer__inner">

        <div class="footer__top">
            <div>
                <h2 class="footer__headline">Made for your style,<br>sewn with love.</h2>
                <p class="footer__sub">Custom daster, shirts, and bed sheets made to your taste.</p>
            </div>
            <a href="https://wa.me/{{ config('emely.whatsapp', '6281234567890') }}" class="btn btn--gold btn--lg" target="_blank" rel="noopener">
                <x-icon name="wa" :size="22" :stroke="1.7" /> Order via WhatsApp
            </a>
        </div>

        <hr class="footer__rule">

        <div class="footer__cols">
            <div class="footer__brand">
                <span class="footer__logo">{{ config('emely.brand.name', 'Emely Fashion') }}</span>
                <p>{{ config('emely.brand.tagline', 'Curated looks matched to your day & weather.') }} Handmade pieces sewn with chosen fabrics, made to fit your taste and your day.</p>
                <div class="social">
                    <a href="https://instagram.com/{{ config('emely.instagram', 'duniaemely') }}" target="_blank" rel="noopener" aria-label="Instagram"><x-icon name="insta" :size="20" :stroke="1.5" /></a>
                    <a href="https://wa.me/{{ config('emely.whatsapp', '6281234567890') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><x-icon name="wa" :size="20" :stroke="1.5" /></a>
                    @if (config('emely.email'))
                        <a href="mailto:{{ config('emely.email') }}" aria-label="Email"><x-icon name="mail" :size="20" :stroke="1.5" /></a>
                    @endif
                </div>
            </div>

            <div class="footer__col">
                <h4>Shop</h4>
                <ul>
                    @foreach (config('emely.footer.shop', ['Blouses', 'Dresses', 'Tunics', 'Outerwear', 'Bottoms', 'Bed Sheets']) as $label)
                        <li><a href="#shop">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer__col">
                <h4>Help</h4>
                <ul>
                    @foreach (config('emely.footer.help', ['How to Order', 'Size Guide', 'Custom Request', 'Shipping Info']) as $label)
                        <li><a href="https://wa.me/{{ config('emely.whatsapp', '6281234567890') }}" target="_blank" rel="noopener">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer__col">
                <h4>Contact</h4>
                <ul class="contact-list">
                    <li><x-icon name="pin" :size="18" :stroke="1.6" /> {{ config('emely.city', 'Indonesia') }}</li>
                    <li><x-icon name="phone" :size="18" :stroke="1.6" /> {{ config('emely.phone', '+62 812-3456-7890') }}</li>
                    <li><x-icon name="insta" :size="18" :stroke="1.6" /> {{ '@'.config('emely.instagram', 'duniaemely') }}</li>
                </ul>
            </div>
        </div>

        <hr class="footer__rule">

        <div class="footer__bottom">
            <span>© {{ date('Y') }} {{ config('emely.brand.name', 'Emely Fashion') }}. All rights reserved.</span>
            <span class="footer__links"><a href="#top">Privacy Policy</a><a href="#top">Terms of Service</a></span>
        </div>
    </div>
</footer>