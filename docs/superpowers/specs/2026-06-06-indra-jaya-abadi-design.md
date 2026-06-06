# PT Indra Jaya Abadi — Website Design Spec

**Date:** 2026-06-06  
**Status:** Approved

---

## 1. Overview

Rebuild website PT Indra Jaya Abadi — perusahaan kontraktor sipil & konstruksi berbasis Serang, Banten — dengan desain modern, animasi smooth, bilingual (ID/EN), dan CMS admin panel untuk update konten mandiri.

---

## 2. Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13 (PHP 8.3) |
| Templating | Blade templates |
| CSS | Tailwind CSS v4 (sudah ada) |
| Build tool | Vite (sudah ada) |
| Scroll | Lenis (smooth scroll) |
| Animasi | GSAP + ScrollTrigger |
| Admin CMS | Filament PHP |
| Email | Laravel Mail + Resend SMTP |
| Bilingual | Laravel Localization (`lang/id`, `lang/en`) |
| Hosting | Domainesia Shared Hosting (PHP) |

---

## 3. Site Structure

```
/                    Landing page (Hero, About, Services, Projects preview, Legalitas, Contact)
/projects            Grid semua proyek + filter kategori
/projects/{slug}     Detail proyek (foto, deskripsi, timeline, klien)
/gallery             Grid foto + lightbox
/equipment           Daftar alat berat
/admin               Filament CMS admin panel (protected)
```

---

## 4. Color System

| Token | Hex | Digunakan di |
|---|---|---|
| `navy-dark` | `#0F1E35` | Hero, footer, navbar scroll |
| `navy` | `#1A2E4A` | Cards gelap, split section |
| `primary` | `#F59E0B` | CTA, aksen, highlight |
| `white` | `#FFFFFF` | Section background konten |
| `surface` | `#F1F5F9` | Section background alternating |
| `text` | `#1E293B` | Body text |
| `muted` | `#64748B` | Secondary text |

---

## 5. Typography

| Peran | Font | Weight |
|---|---|---|
| Heading (H1–H3) | Playfair Display | 700, 900 |
| Body / UI | Inter | 400, 500, 700 |

Load via Google Fonts. Playfair untuk headline besar, Inter untuk semua teks body, label, navigasi.

---

## 6. Navbar

- **Default state:** transparan, teks putih (di atas hero)
- **Scroll state:** `backdrop-filter: blur(16px)` + `background: rgba(15,30,53,0.85)` + border bawah tipis
- **Mobile:** hamburger menu, dropdown full width
- **Konten:** Logo | Layanan | Proyek | Galeri | Alat Berat | [Kontak CTA] | [ID/EN switcher]

---

## 7. Homepage Sections (urutan scroll)

1. **Hero** — full viewport, foto konstruksi background, headline Playfair, stats counter (angka real dikonfirmasi dari klien: tahun berdiri, jumlah proyek, dll)
2. **About** — visi misi, nilai PINTAR (6 kartu)
3. **Services** — 3 layanan (Pekerjaan Sipil, Konstruksi, Sewa Alat Berat), kartu dengan foto
4. **Projects Preview** — 3 featured projects, link ke `/projects`
5. **Legalitas & Sertifikasi** — badge kartu (Akta, SIUP, TDP, SBU), bisa klik detail
6. **Clients Bar** — logo klien (PLN, Krakatau Steel, Indonesia Power, PT LBE)
7. **Contact** — info kontak kiri + form kanan
8. **Footer** — navy gelap, links, copyright

---

## 8. Sub-Pages

### /projects
- Grid 3 kolom (2 mobile)
- Filter by kategori: Semua | Pekerjaan Sipil | Konstruksi | Alat Berat
- Setiap kartu: foto, judul, klien, tahun
- Animasi: filter dengan GSAP flip

### /projects/{slug}
- Hero foto full width
- Detail: klien, lokasi, periode, kategori
- Deskripsi panjang
- Gallery foto proyek

### /gallery
- Uniform grid 3 kolom (2 mobile)
- Lightbox saat klik foto
- Filter by kategori opsional

### /equipment
- Grid kartu alat berat
- Setiap kartu: foto, nama, tipe, spesifikasi ringkas

---

## 9. Database Models

```php
// projects
id, title_id, title_en, slug, client, category, 
description_id, description_en, location, 
start_date, end_date, featured(bool), images(json), timestamps

// equipment  
id, name_id, name_en, type, description_id, description_en,
specs(json), image, available(bool), timestamps

// gallery_photos
id, title, caption, category, image, order, timestamps

// contacts (inbox)
id, name, email, phone, subject, message, read_at, timestamps

// certifications
id, name, number, issued_by, issued_date, file(pdf, nullable), 
logo_image, timestamps

// settings (key-value)
id, key, value, timestamps
// Keys: company_name, address, phone, email, 
//       whatsapp, instagram, facebook, maps_embed
```

---

## 10. Filament CMS Resources

| Resource | Kemampuan |
|---|---|
| Projects | CRUD, upload multi-foto, set featured, bilingual fields |
| Equipment | CRUD, upload foto, toggle available |
| Gallery | Upload foto, drag reorder, kategorisasi |
| Contacts | Inbox read/unread, tidak bisa edit (readonly) |
| Certifications | CRUD, upload logo + PDF opsional |
| Settings | Form edit info perusahaan & sosmed |

---

## 11. Bilingual (ID/EN)

- **Teks statis** (navbar, footer, label, tombol): `resources/lang/id/*.php` + `resources/lang/en/*.php`, diakses via `__('key')`
- **Konten dinamis** (judul proyek, deskripsi): kolom terpisah `*_id` + `*_en` di database
- **Language switcher**: simpan pilihan di `session('locale')`, middleware set `App::setLocale()`
- **URL**: tidak berubah (`/projects` untuk keduanya), hanya konten yang berganti

---

## 12. Animation System

| Elemen | Animasi | Library |
|---|---|---|
| Navbar | Transparan → blur navy saat scroll | GSAP ScrollTrigger |
| Hero headline | Fade in + slide up stagger per kata | GSAP |
| Hero foto | Parallax scale 1.05 → 1 | GSAP ScrollTrigger |
| Stats counter | Count up saat masuk viewport | GSAP |
| Section cards | Fade in + slide up stagger saat scroll | GSAP ScrollTrigger |
| Split section | Slide dari kiri dan kanan | GSAP ScrollTrigger |
| Projects filter | Animate in/out saat ganti kategori | GSAP Flip |
| Gallery lightbox | Scale + opacity open/close | GSAP |
| Hover tombol | Scale 1.02 + shadow | CSS transition |
| Global scroll | Smooth inertia | Lenis |
| Page load | Fade overlay hilang | GSAP |

---

## 13. Contact Form

- Fields: Nama, Email, Nomor HP (opsional), Subjek, Pesan
- Validasi: Laravel Form Request
- Submit: AJAX (fetch API), tidak reload halaman
- Backend: `ContactController@store` → simpan ke DB + kirim email via Resend SMTP
- Email notif masuk ke: `indrajayaabadi@yahoo.co.id`
- Response: toast notifikasi sukses/gagal

---

## 14. Deploy (Domainesia Shared Hosting)

```
1. Upload semua file Laravel ke public_html (atau subdomain folder)
2. Set document root ke /public
3. Buat MySQL database di cPanel
4. Upload .env dengan DB credentials + Resend API key
5. SSH: composer install --no-dev
6. SSH: php artisan migrate
7. SSH: php artisan storage:link
8. SSH: php artisan config:cache && php artisan route:cache
```

Update konten: login `/admin` → edit → langsung live (tidak perlu rebuild).

---

## 15. Assets

- Foto proyek, alat berat, galeri: sudah ada (upload via Filament)
- Logo perusahaan: sudah ada
- Font: Google Fonts CDN (Playfair Display + Inter)
- Icons: Heroicons (sudah bundled dengan Filament) atau Lucide

---

## 16. Real Content Data

### Company Info
- **Nama:** PT Indra Jaya Abadi
- **Tagline:** Civil Work Specialist & Rental Heavy Equipment
- **Berdiri:** 2006, Akta No. 93, 14 Agustus 2006
- **Alamat:** Jl. Salira Indah No. 46 Pulo Ampel, Serang – Banten
- **Telp:** (0254) 5750120
- **Email:** indrajayaabadi@yahoo.co.id
- **Website:** indrajayaabadi.com
- **Anak perusahaan:** PT Waringin Jaya Abadi, PT Jagat Baratama

### Hero Stats (angka real)
- **20+ Tahun** Pengalaman (2006–2026)
- **16+ Proyek** Tercatat
- **5+ Klien** Besar
- **6 Bidang** Layanan

### Visi & Misi
- **Visi:** Menjadi perusahaan yang memegang teguh amanat sebagai landasan perkembangan ke arah yang lebih baik.
- **Misi:** Mewujudkan konsep profesional dan sumber daya yang mendukung untuk memberi kepuasan yang maksimal serta tepat waktu dalam setiap pekerjaan yang sedang ditangani.

### Culture PINTAR
- P – Profesional
- I – Integrity
- N – Nimble
- T – Target of work
- A – Awesome
- R – Relationship

### Scope of Services (lengkap)
**Civil Work:** Fondasi/Piling Bore Pile, Structure Concrete, Dike/Tank Foundation, Retaining Wall, Paving, Road & Pavement, Graveling, Sanitasi & Drainase, U/G Facilities  
**Construction:** Erection of Equipment, Piping Installation, Thermal Insulation, Painting & Sand Blasting  
**Heavy Equipment:** Excavator, Breaker, Loader, Trucking, Forklift  
**Maintenance:** Repair & Maintenance of Paint Equipment, Retubing Heat Exchanger  
**Building:** Pondasi, Wall & Proof, Interior & Exterior, Architectural, Modifikasi/Renovasi, Demolishing, Rancang Bangun  
**General Facilities:** Landscape, Public Facilities, Site Preparation, Embankment, Road, Plant Area Maintenance  

### Civil Struktur Foundation
Cut and Fill, Bench Slope Excavation, Shore Protection, Reclamation

### Corporation Partners
- PT Lestari Banten Energi
- But. Beijing Power Electrical Company
- The Second Construction Engineering Bireu
- China Harbor Indonesia
- But. CCCC China Harbor Consultant

### Projects Data
| Klien | Pekerjaan | Periode |
|---|---|---|
| PLTU Banten 2×660MW | Pembuatan Drainage | 02 Jul 2016 – 30 Ags 2016 |
| PLTU Banten 2×660MW | Pembuatan Pump House | 08 Ags 2014 – 31 Jul 2015 |
| PLTU Banten 2×660MW | CWP Welding Long Sim | 12 Nov 2014 – 12 Jan 2015 |
| PLTU Banten 2×660MW | Electrostatic Precipitator (ESP) | 02 Nov 2015 – 30 Ags 2016 |
| PLTU Banten 2×660MW | MPH Welding | 15 Nov 2014 – 31 Jun 2015 |
| PLTU Banten 2×660MW | Condenser | 03 Mar 2014 – 30 Jun 2015 |
| PLTU Banten 2×660MW | CWP Joint | 02 Okt 2015 – 30 Nov 2015 |
| PLTU Banten 2×660MW | Stator Turbin | 01 Nov 2015 – 28 Feb 2017 |
| PLTU Banten 2×660MW | Water Treatment Plant | – |
| PLTU Banten 2×660MW | Water Tank 3000 M3 × 2 | – |
| PLTU Banten 2×660MW | CWP Install | – |
| PLTU Banten 2×660MW | Labour Supply | 01 Sep 2014 – 30 Nov 2016 |
| PLTU Banten 2×660MW | Life Water Tank + 2000 M3 Oil Tank | 05 Sep 2015 – 30 Nov 2015 |
| PT Lestari Banten Energi | Coal Fired Power Plant Project | 22 Feb 2013 – 22 Mei 2013 |
| Indonesia Power | Jasa Pembongkaran + Pembersihan PLTU Suralaya | 07 Jun 2017 – 07 Ags 2017 |
| Indonesia Power | Cut and Fill Suralaya 2×1000MW | 26 Ags 2017 – 26 Jul 2018 |
| PT Krakatau Steel | Jo Soil Excavation Main Bay | – |

### Contact Section
- Tambah **Google Maps embed** (iframe lokasi kantor Jl. Salira Indah No. 46 Pulo Ampel, Serang)
- Form fields: Nama, Telp/HP, Email, Isi Pesan
