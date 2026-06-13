# PT Indra Jaya Abadi - Corporate Website

Website company profile dan CMS untuk **PT Indra Jaya Abadi**, perusahaan spesialis pekerjaan sipil (Civil Work Specialist) dan penyewaan alat berat (Rental Heavy Equipment) berbasis Serang, Banten.

## 🚀 Fitur Utama
- **Bilingual (ID/EN)**: Laravel Localization untuk dua bahasa
- **Modern UI/UX**: Tailwind CSS v4, GSAP ScrollTrigger + Lenis smooth scroll
- **Admin Panel (CMS)**: Filament PHP (CRUD Projects, Gallery, Experience, Sertifikasi)
- **Auto Image Optimization**: WebP conversion otomatis saat upload
- **Contact System**: Terintegrasi Laravel Mail + Resend SMTP
- **SEO Ready**: Dynamic metadata, sitemap, image lazy loading

## 💻 Tech Stack
- **Backend**: Laravel 13 (PHP 8.3)
- **Frontend**: Blade, Tailwind CSS v4, Vite
- **Animations**: GSAP, Lenis (Smooth Scroll)
- **Admin/CMS**: Filament PHP v4
- **Database**: MySQL
- **Hosting**: Domainesia Shared Hosting

## 🛠️ Setup Lokal

```bash
# Clone repository
git clone https://github.com/Fansaa/pt-indra-jaya-abadi.git
cd pt-indra-jaya-abadi

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate --seed

# Build & run
php artisan storage:link
npm run build
php artisan serve
```

Akses: `http://localhost:8000`

## 🔒 Admin Panel
Buka `http://localhost:8000/admin` untuk mengakses CMS (setelah seeding database).

## 📄 Lisensi
Proprietary - PT Indra Jaya Abadi
