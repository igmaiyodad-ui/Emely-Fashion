<section class="weather" id="weather">
    <div class="container">
        <div class="weather__card">

            <div class="weather__ask">
                <p class="ask-title">
                    What's the<br>
                    <span class="accent">temperature</span><br>
                    today? <x-icon name="sun" :size="24" :stroke="1.5" class="ask-sun" />
                </p>
                <p class="ask-note">
                    The more accurate the information,<br>
                    the better the suggestions!
                </p>
            </div>

            <div class="weather__divider" aria-hidden="true"></div>

            <div class="weather__temp">
                <div class="temp-display" aria-live="polite">
                    <span id="tempValue">22</span><span class="temp-unit">°C</span>
                </div>

                <div class="temp-slider">
                    <button type="button" class="round-btn" id="tempMinus" aria-label="Lower temperature">
                        <x-icon name="minus" :size="22" :stroke="1.8" />
                    </button>
                    <input type="range" id="tempRange" min="0" max="40" step="1" value="22" aria-label="Temperature in Celsius">
                    <button type="button" class="round-btn" id="tempPlus" aria-label="Raise temperature">
                        <x-icon name="plus" :size="22" :stroke="1.8" />
                    </button>
                </div>

                <div class="weather-icons" id="weatherIcons">
                    @foreach (['sun' => 'Sunny', 'partly' => 'Partly cloudy', 'cloud' => 'Cloudy', 'rain' => 'Rainy', 'snow' => 'Snowy'] as $key => $label)
                        <button type="button" class="weather-icon {{ $key === 'sun' ? 'is-active' : '' }}" data-weather="{{ $key }}" aria-label="{{ $label }}" title="{{ $label }}">
                            <x-icon :name="$key" :size="30" :stroke="1.4" />
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="weather__divider" aria-hidden="true"></div>

            <div class="weather__where">
                <label for="location" class="label">Where are you?</label>
                <div class="input-pill">
                    <input id="location" type="text" placeholder="e.g., New York, NY" autocomplete="off">
                    <x-icon name="pin" :size="22" />
                </div>
                <button type="button" class="btn btn--dark btn--block" id="seeSuggestions">
                    <span>See look suggestions</span>
                    <x-icon name="sparkle" :size="18" :stroke="1.8" />
                </button>
            </div>

        </div>
    </div>
</section>
