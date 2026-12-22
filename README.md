# Emely Fashion – Laravel Landing Page

Landing page **Emely Fashion** (Fashion & Home) yang dibuat mengikuti desain Figma:
palet ivory, charcoal, dan emas antik, font Cormorant Garamond + DM Sans + Great Vibes,
dengan footer gelap beraksen emas.

## Kebutuhan
- PHP 8.2 atau lebih baru (ekstensi umum Laravel: mbstring, openssl, tokenizer, xml, ctype, json)
- Composer 2
- Tidak perlu database dan tidak perlu Node/npm (CSS & JS sudah siap pakai di `public/`)

## Cara menjalankan
```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan serve
```
Buka http://localhost:8000

## Fitur
- Slider suhu (tombol − / +) dan pilihan ikon cuaca yang saling terhubung.
- Tombol **See look suggestions** memanggil route Laravel `GET /suggestions?temp=..&weather=..`
  yang mengurutkan outfit berdasarkan kedekatan suhu, lalu mengganti kartu tanpa reload halaman.
- Tombol hati pada kartu outfit (disimpan di browser lewat localStorage).
- Klik warna di kartu palet untuk menyalin kode hex.
- Responsif (desktop, tablet, ponsel) dengan menu hamburger.
- Footer: tombol **Order via WhatsApp**, tautan Instagram, kontak.

## Mengganti konten
Semua teks, outfit, palet, dan menu ada di **`config/emely.php`**.
Nomor WhatsApp, telepon, Instagram, kota, dan email diatur di **`.env`**
(`WHATSAPP_NUMBER`, `CONTACT_PHONE`, `INSTAGRAM_HANDLE`, `CONTACT_CITY`, `CONTACT_EMAIL`).

### Memasang foto asli
Secara bawaan halaman memakai ilustrasi vektor dari desain. Untuk memakai foto:
1. Taruh file foto di `public/images/` (misalnya `hero.jpg`).
2. Di `config/emely.php` isi `'hero_image' => 'hero.jpg'` (atau `'promo_image'`).
3. Untuk kartu outfit, tambahkan kunci `'image' => 'look-1.jpg'` pada outfit yang dimaksud.

## Struktur penting
```
app/Http/Controllers/HomeController.php   logika saran outfit
config/emely.php                          konten situs
resources/views/home.blade.php            halaman utama
resources/views/partials/*                navbar, hero, cuaca, outfit, palet, footer, dst.
resources/views/components/icon.blade.php komponen ikon <x-icon name="heart" />
public/css/style.css                      seluruh gaya
public/js/app.js                          interaksi (slider, saran outfit, favorit)
routes/web.php                            route "/" dan "/suggestions"
```

## Catatan
Folder `vendor/` tidak disertakan; dibuat otomatis oleh `composer install`.
Font dimuat dari Google Fonts (butuh internet); jika offline, browser memakai font cadangan.
