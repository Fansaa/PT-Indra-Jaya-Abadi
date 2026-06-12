# Catatan Deploy & Maintenance — Rumahweb

Dokumen ini mencatat masalah yang ditemukan saat deploy pertama (2026-06-09)
dan solusinya, supaya deploy/update berikutnya lebih lancar.

---

## Masalah yang Ditemukan & Solusinya

### 1. PHP versi tidak cocok
**Error:** `composer dependencies require php >= 8.4.1, you are running 8.3.x`
**Solusi:** cPanel → Select PHP Version → pilih PHP 8.4
**Catatan:** Cek versi PHP dulu sebelum upload apapun.

---

### 2. `composer` tidak ditemukan di SSH
**Error:** `composer: command not found`
**Solusi:** Download composer langsung di server:
```bash
curl -sS https://getcomposer.org/installer | php
php composer.phar install --no-dev --optimize-autoloader
```
Atau upload folder `vendor/` dari lokal via FTP.

---

### 3. `laravel/pail` error saat `php artisan`
**Error:** `Class "Laravel\Pail\PailServiceProvider" not found`
**Sebab:** `laravel/pail` adalah dev package, tidak ikut `--no-dev`, tapi auto-discovery masih load.
**Solusi:** Sudah di-fix di `composer.json` — `dont-discover: ["laravel/pail"]`
Lalu jalankan:
```bash
php composer.phar dump-autoload --no-dev
```

---

### 4. Document Root tidak bisa diubah
**Sebab:** Rumahweb shared hosting — Document Root terkunci di `/public_html`.
**Solusi:** Copy isi `public/` ke `public_html/`:
```bash
cp -r ~/public_html/indra-jaya-abadi-web/public/. ~/public_html/
```
Edit `~/public_html/index.php` — ubah path `../` menjadi `indra-jaya-abadi-web/`:
```php
require __DIR__.'/indra-jaya-abadi-web/vendor/autoload.php';
$app = require_once __DIR__.'/indra-jaya-abadi-web/bootstrap/app.php';
```
**Catatan:** Setiap update `public/` (CSS/JS build baru), harus copy ulang ke `public_html/`.

---

### 5. `storage:link` tidak membuat symlink
**Sebab:** Shared hosting kadang block `artisan storage:link`.
**Solusi:** Buat symlink manual:
```bash
rm -rf ~/public_html/indra-jaya-abadi-web/public/storage
ln -s ~/public_html/indra-jaya-abadi-web/storage/app/public ~/public_html/indra-jaya-abadi-web/public/storage
```

---

### 6. Gambar upload dari admin tidak muncul
**Sebab 1:** `APP_URL=http://localhost` di `.env` → URL gambar salah.
**Solusi:** Set `APP_URL=https://indrajayaabadi.co.id` lalu `php artisan config:cache`.

**Sebab 2:** Upload masuk ke `indra-jaya-abadi-web/public/images/` tapi web server baca dari `public_html/images/`.
**Solusi:** Buat symlink:
```bash
rm -rf ~/public_html/images
ln -s ~/public_html/indra-jaya-abadi-web/public/images ~/public_html/images
```

---

### 7. Import SQL gagal — tabel sudah ada
**Error:** `#1050 - Table already exists`
**Sebab:** `php artisan migrate --seed` sudah buat tabel duluan.
**Solusi:** cPanel phpMyAdmin → pilih database → tab Operations → Drop all tables → import ulang `.sql`.

---

## Prosedur Update Kode (setelah deploy pertama)

Setiap kali ada update kode dari lokal ke server:

### A. Update file PHP/Blade/Config
```bash
# Upload file yang berubah via FTP ke indra-jaya-abadi-web/
# Lalu di SSH:
cd ~/public_html/indra-jaya-abadi-web
php artisan config:cache
php artisan route:cache
php artisan view:clear
php artisan view:cache
```

### B. Update CSS/JS (setelah `npm run build`)
```bash
# Lokal dulu:
npm run build

# Upload public/build/ via FTP ke:
# indra-jaya-abadi-web/public/build/
# DAN copy ke public_html/build/ (karena document root di public_html):
```
Di SSH:
```bash
cp -r ~/public_html/indra-jaya-abadi-web/public/build/. ~/public_html/build/
```

### C. Update database (migration baru)
```bash
cd ~/public_html/indra-jaya-abadi-web
php artisan migrate --force
```

---

## Symlink yang Harus Ada (cek setelah deploy)

```bash
# 1. Storage link
ls -la ~/public_html/indra-jaya-abadi-web/public/storage
# Harus: -> .../storage/app/public

# 2. Images link di public_html
ls -la ~/public_html/images
# Harus: -> .../indra-jaya-abadi-web/public/images
```

Kalau hilang, buat ulang dengan perintah di poin 5 dan 6 di atas.

---

## Lokasi File Penting di Server

```
~/public_html/
├── index.php              ← entry point (sudah diedit pathnya)
├── .htaccess              ← dari public/ project
├── build/                 ← hasil npm run build
├── images/                ← symlink ke indra-jaya-abadi-web/public/images
├── storage/               ← symlink ke storage/app/public
└── indra-jaya-abadi-web/
    ├── .env               ← konfigurasi production (jangan di-commit)
    ├── public/
    │   ├── images/        ← foto upload dari admin
    │   └── storage/       ← symlink ke storage/app/public
    └── storage/
        └── app/public/    ← upload via Filament (equipment, gallery, projects)
```

---

## Checklist Setelah Update

- [ ] File PHP/Blade ter-upload
- [ ] `php artisan optimize:clear` (WAJIB — bukan cuma view:clear; route cache lama bikin route baru 404)
- [ ] Kalau ada file yang DIHAPUS (mis. resource lama): hapus manual di server — upload/extract zip TIDAK menghapus file lama
- [ ] Kalau ada perubahan CSS/JS: `npm run build` lokal + upload `public/build/` + `cp -r public/build/* ../build/`
- [ ] Kalau ada migration baru: `php artisan migrate --force` (+ `db:seed --class=XxxSeeder --force` bila perlu)
- [ ] Cek website masih jalan: `https://indrajayaabadi.co.id`
- [ ] Cek admin masih bisa login: `https://indrajayaabadi.co.id/admin`

---

## Masalah Deploy Update Kedua (2026-06-12)

### 7. Path app root sebenarnya
**Fakta:** Root Laravel di server = `~/public_html/indra-jaya-abadi-web` (BUKAN `~/indra-jaya-abadi-web`).
Served docroot = `~/public_html/`. Build dilayani dari `~/public_html/build/` (copy manual, bukan symlink).
`~/public_html/images` = symlink ke `~/public_html/indra-jaya-abadi-web/public/images/`.

### 8. ZIP dari Windows rusak di Linux
**Masalah:** `Compress-Archive` (PowerShell) bikin separator backslash `\` → di Linux jadi nama file literal, folder tidak terbentuk.
**Solusi:** Bikin zip pakai PHP `ZipArchive` (forward-slash) atau `zip` di git-bash. Verifikasi: `unzip -l file.zip` harus tampak `app/...` bukan `app\...`.

### 9. Route baru 404 setelah deploy
**Sebab:** route cache lama (`route:cache` dari deploy awal).
**Solusi:** `php artisan optimize:clear` (clear route+config+view+cache sekaligus).

### 10. Admin 500 setelah hapus fitur
**Sebab:** File Filament Resource lama (mis. EquipmentResource) masih ada padahal tabelnya sudah di-drop → query tabel yang tidak ada.
**Solusi:** Hapus manual semua file fitur yang dibuang (Model, Controller, Observer, Resource, Seeder, View) lalu `optimize:clear`.

### 11. Kolom angka besar `unsigned` ditolak (Out of range)
**Error:** `SQLSTATE[22003] Out of range value for column 'contract_amount'` untuk nilai mis. `2596006772`, padahal kolom `bigint unsigned`.
**Sebab:** Nilai di rentang 2³¹–2³² di-bind PDO sebagai signed int 32-bit → jadi negatif → ditolak kolom unsigned. Nilai di atas 2³² (mis. 146410000000) malah aman.
**Solusi:** Simpan sebagai string — cast model `'contract_amount' => 'string'` + `(string)$amount` di seeder.

### 12. GA4 & Search Console
**Setup:** `.env` server tambah `GOOGLE_ANALYTICS_ID` + `GOOGLE_SITE_VERIFICATION`, lalu `config:clear`.
Verifikasi live: `curl -s https://indrajayaabadi.co.id | grep -E "google-site-verification|G-"`.
Lalu Verify di Search Console + submit `sitemap.xml`.
