<section class="weather" id="custom-request">
    <div class="container">
        <div class="weather__card custom-card">
            <!-- Kiri: Judul & Keunggulan -->
            <div class="custom-card__intro">
                <p class="eyebrow" style="margin-bottom: 8px;">Made-to-Order</p>
                <h2 class="ask-title">
                    Request Model<br><span class="accent">Sesuai Seleramu</span>
                </h2>
                <p class="ask-note">
                    Bebas pilih model, motif kain, hingga ukuran custom (daster, tunik, blus, outer, &amp; sprei).
                </p>
            </div>

            <div class="weather__divider" aria-hidden="true"></div>

            <!-- Tengah: Pilihan Cepat & Form Singkat -->
            <form class="custom-card__form" onsubmit="sendQuickCustomWA(event)">
                <div class="custom-chips" role="group" aria-label="Pilih jenis pakaian">
                    <button type="button" class="custom-chip is-active" data-type="Daster">Daster</button>
                    <button type="button" class="custom-chip" data-type="Tunik / Blus">Tunik / Blus</button>
                    <button type="button" class="custom-chip" data-type="Dress">Dress</button>
                    <button type="button" class="custom-chip" data-type="Outer">Outer</button>
                    <button type="button" class="custom-chip" data-type="Celana">Celana</button>
                    <button type="button" class="custom-chip" data-type="Sprei Custom">Sprei</button>
                </div>

                <div class="custom-inputs">
                    <input type="text" id="customSizeInput" class="input-pill-field" placeholder="Ukuran (misal: LD 105 / PB 130 / 180x200)" required>
                    <input type="text" id="customNoteInput" class="input-pill-field" placeholder="Catatan model/kain (opsional)">
                </div>

                <button type="submit" class="btn btn--dark custom-card__btn">
                    <x-icon name="wa" :size="18" :stroke="1.8" /> Konsultasi via WhatsApp
                </button>
            </form>

            <div class="weather__divider" aria-hidden="true"></div>

            <!-- Kanan: Highlight Singkat -->
            <div class="custom-card__highlights">
                <div class="mini-stat">
                    <strong>100%</strong>
                    <span>Jahit Rapi<br>Custom Fit</span>
                </div>
                <div class="mini-stat">
                    <strong>Bebas</strong>
                    <span>Pilih Motif<br>&amp; Ukuran</span>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    let selectedCustomType = 'Daster';

    document.querySelectorAll('.custom-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('.custom-chip').forEach((c) => c.classList.remove('is-active'));
            chip.classList.add('is-active');
            selectedCustomType = chip.dataset.type;
        });
    });

    function sendQuickCustomWA(event) {
        event.preventDefault();
        const size = document.getElementById('customSizeInput').value.trim();
        const note = document.getElementById('customNoteInput').value.trim();
        const waNumber = "{{ config('emely.whatsapp', '6281234567890') }}";

        const message = [
            'Halo *Emely Fashion*, saya ingin *Custom Request*:',
            '',
            `• *Jenis:* ${selectedCustomType}`,
            `• *Ukuran:* ${size}`,
            note ? `• *Catatan Model/Kain:* ${note}` : null,
            '',
            'Boleh dibantu estimasi harga & ketersediaan kainnya? Terima kasih!'
        ].filter(Boolean).join('\n');

        window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`, '_blank', 'noopener');
    }
</script>