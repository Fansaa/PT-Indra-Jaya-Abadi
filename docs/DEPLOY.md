# Deploy Guide — Domainesia Shared Hosting

## 1. Persiapan Lokal

Build assets sebelum upload:

```bash
npm run build
```

Folder `public/build/` harus ada sebelum upload.

---

## 2. Upload Files

Upload seluruh project ke server via FileManager cPanel atau FTP.

**Document Root** harus diarahkan ke folder `/public`:
- Di cPanel → **Domains** → pilih domain → ubah Document Root ke `indra-jaya-abadi-web/public`
- Atau gunakan subdomain/addon domain dengan root `public_html/indra-jaya-abadi-web/public`

---

## 3. Buat Database MySQL di cPanel

1. cPanel → **MySQL Databases**
2. Buat database baru, misal: `username_indrajaya`
3. Buat user MySQL, assign ke database, beri **All Privileges**
4. Catat: `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

---

## 4. Konfigurasi `.env`

Edit `.env` di server (jangan commit ke git):

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://indrajayaabadi.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=username_indrajaya
DB_USERNAME=username_dbuser
DB_PASSWORD=your_db_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=your_resend_api_key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@indrajayaabadi.com"
MAIL_FROM_NAME="PT Indra Jaya Abadi"

RESEND_API_KEY=re_xxxxxxxxxxxxxxxxx
```

---

## 5. Install PHP Dependencies

Via SSH atau Terminal cPanel:

```bash
composer install --no-dev --optimize-autoloader
```

Jika tidak ada SSH, upload `vendor/` yang sudah di-install lokal (tidak direkomendasikan).

---

## 6. Migrasi & Seed Database

```bash
php artisan migrate --seed --force
```

`--force` wajib di production environment.

---

## 7. Storage Link

```bash
php artisan storage:link
```

Jika symlink tidak bisa dibuat di shared hosting, upload isi `storage/app/public/` langsung ke `public/storage/`.

---

## 8. Optimize Cache

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 9. Ganti Password Admin Filament

Setelah deploy, buat admin user baru:

```bash
php artisan make:filament-user
```

Atau reset via Tinker:

```bash
php artisan tinker
> \App\Models\User::where('email', 'admin@indrajayaabadi.com')->first()->update(['password' => bcrypt('password_baru_kuat')]);
```

**PENTING:** Default password `password` dari Task 1 HARUS diganti sebelum go-live.

---

## 10. Checklist Go-Live

- [ ] `APP_DEBUG=false` di `.env`
- [ ] Admin password sudah diganti
- [ ] `RESEND_API_KEY` valid — test kirim form kontak
- [ ] `php artisan config:cache` & `route:cache` sudah dijalankan
- [ ] `public/build/` ter-upload (hasil `npm run build` lokal)
- [ ] Storage link aktif — coba upload foto di `/admin`
- [ ] Cek halaman `/admin` bisa login
- [ ] Cek form kontak di homepage kirim email
- [ ] Cek language switch ID ↔ EN

---

## PHP Extensions yang Dibutuhkan

Domainesia harus aktifkan di cPanel → **PHP Selector** atau `php.ini`:

- `ext-intl` (Filament)
- `ext-zip` (Filament)
- `ext-pdo_mysql`
- `ext-mbstring`
- `ext-openssl`

---

## Catatan Versi

- PHP minimum: **8.2** (direkomendasikan 8.3+)
- Node/npm hanya dibutuhkan lokal untuk `npm run build`
- Upload `public/build/` hasil build, bukan source `resources/js/`
