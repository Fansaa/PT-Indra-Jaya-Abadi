# Design — Pengalaman Kerja + Trucking

**Tanggal:** 2026-06-12
**Status:** Approved (design), siap masuk plan
**Konteks:** Permintaan dari PT Indra Jaya Abadi setelah website live.

## Ringkasan

Dua pekerjaan:

1. **Pengalaman Kerja** — fitur baru: model + CMS + halaman publik + seed 26 proyek.
2. **Trucking + rename** — edit statis di section Layanan: tambah 1 card "Trucking", ubah card "Alat Berat" → "Jenis Pekerjaan" (gambar cut & fill).

Halaman `/equipment` (daftar sewa alat) **dibuang**, slot navbar-nya dipakai untuk "Pengalaman".

## Klarifikasi penting (hasil brainstorming)

- "Jenis Pekerjaan" **bukan** model baru — sudah ada di halaman Tentang ("Lingkup Pekerjaan") dan section Layanan homepage (statis/hardcoded). Tidak diduplikat.
- "Trucking" **bukan** model/galeri terpisah — cuma 1 card tambahan di Jenis Pekerjaan.
- Cuma **Experience** yang jadi model CMS baru.

---

## Pekerjaan 1 — Pengalaman Kerja (CMS)

### Model `Experience`
Tabel `experiences`:

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| description_id | text | deskripsi pekerjaan (ID) |
| description_en | text nullable | deskripsi (EN) |
| contract_no | string nullable | No kontrak |
| period | string nullable | Periode (format bebas, mis. "16 Sep 2014 - 31 Des 2015") |
| owner | string nullable | Owner |
| client | string nullable | Client |
| contract_amount | unsignedBigInteger nullable | Nilai kontrak (rupiah, angka murni) |
| sort_order | integer default 0 | Urutan tampil |
| timestamps | | |

- `$fillable` eksplisit (konsisten dgn model lain, sesuai audit security).
- Pakai trait `HasLocalizedFields` untuk `description` (id/en) — konsisten dgn Project/Equipment.
- `LogsActivity` (useLogName 'experience') — konsisten.
- Nilai kontrak disimpan numeric, diformat di view (`Rp` + ribuan). Beberapa baris nilai sangat besar (mis. Rp146.410.000.000) → `unsignedBigInteger` cukup.

### Filament Resource `ExperienceResource`
- Form: deskripsi (id/en), contract_no, period, owner, client, contract_amount (numeric/money), sort_order.
- Table: kolom No urut (sort_order), description, period, client, contract_amount (format Rp).
- Reorderable by sort_order.
- Gate canViewAny/Create/Edit/Delete konsisten dgn resource lain.

### Halaman publik `/experience`
- Controller `ExperienceController@index` → `Experience::orderBy('sort_order')->get()`.
- View `resources/views/experience/index.blade.php`:
  - Pakai `<x-page-header>` (judul "Pengalaman", subtitle dari i18n).
  - **Desktop:** tabel — No, Deskripsi Pekerjaan, No Kontrak, Periode, Owner, Client, Nilai Kontrak.
  - **Mobile:** card per proyek (tabel lebar tidak responsive).
  - List only — TIDAK ada tombol download PDF.
- Route `Route::get('/experience', ...)` dengan rate/cache pattern sama spt route lain.
- i18n: key baru di `lang/id/messages.php` & `lang/en/messages.php` (`nav.experience`, `pages.experience_*`, header kolom).

### Seeder `ExperienceSeeder`
26 baris (urut sort_order 1-26) dari gambar "Daftar Pengalaman Proyek PT. Indra Jaya Abadi":

1. ESP | BPCC-YNWD-JW-2014-008 | 16 Sep 2014 - 31 Des 2015 | PT. Lestari Banten Energi | BUT. BPCC | 9.205.307.200
2. MPH Welding | BPCC-YNWD-LJ-2014-011 | 15 Nov 2014 - 31 Mei 2015 | PT. Lestari Banten Energi | BUT. BPCC | 1.080.000.000
3. CWP | BPCC-YNWD-JW-2015-011 | 25 Apr 2015 - 31 Agu 2015 | PT. Lestari Banten Energi | BUT. BPCC | 1.520.000.000
4. Chemical Demineralized Water Tank | BPCC-YNWD-JW-2015-020 | 20 Nov 2015 - 31 Jan 2016 | PT. Lestari Banten Energi | BUT. BPCC | 1.821.084.595
5. Oil Tank 2000 M3 x 2, Fire & Life Water Tank | BPCC-YNWD-JW-2015-013 | 30 Agu 2015 - 30 Nov 2015 | PT. Lestari Banten Energi | BUT. BPCC | 2.596.006.772
6. HSM #2 Project | 49/JO/DU-KE/2751/III/2017 | 20 Jan 2017 - 20 Apr 2017 | PT. Krakatau Steel | PT. Krakatau Engineering | 3.133.059.750
7. HSM #2 Project | 36/SPK/PM-KE/2751/I/2017 | 01 Mar 2017 - 31 Mar 2017 | PT. Krakatau Steel | PT. Krakatau Engineering | 2.061.207.000
8. Jasa Pembongkaran Bangunan Dan Pembersihan Komplek Perumahan Suralaya 2x1000 MW | 002.MK/SPK/VI/2017 | 07 Jun 2017 - 07 Agu 2017 | Indonesia Power | PT. Mutiara Kahal | 2.500.000.000
9. Pekerjaan Cut And Fill (Pemotongan Dan Perataan Lahan) Suralaya 2x1000 MW | 011-PML/KONT-SL.A/VIII/2017 | 26 Agu 2017 - 28 Jul 2018 | Indonesia Power | JO PML - BSDA | 146.410.000.000
10. Pengalihan Jalan Pembangkit PLTU Suralaya 2x1000 MW | 009-PML/KONT/-SL.A/VII/2017 | 25 Jul 2017 - 25 Nov 2017 | Indonesia Power | Poros Maritim Logistic | 28.000.000.000
11. Pekerjaan Pembuatan Tanggul PLTU Suralaya 2x1000 MW | KDVO/SPP/XI/2018 | 14 Nop 2018 - 23 Des 2018 | Indonesia Power | PT. Istaka Karya (Persero) | 6.121.280.000
12. Pekerjaan Pemberaian Batu Keras PLTU Suralaya 2x1000 MW | IPSLRY/DHN-IJA/VI/2019 | 20 Jun 2019 - 03 Des 2019 | Indonesia Power | PT. Dahana (Persero) | 1.349.000.000
13. Pekerjaan Cut To Dispose - MNC Lido City | 001/KSO STC-NRC/SPPJ/VI/2019 | 17 Jun 2019 - 17 Jul 2019 | MNC | KSO STC - NRC | 1.020.000.000
14. Pekerjaan Tol Cisumdawu Fase 2 | TP.02.01/CSDW-2/2063/IX/2019 | 04 Sep 2019 - 03 Des 2019 | PUPR | JO MCC-WIKA-NINDYA-WASKITA | 5.060.000.000
15. PT. Boskalis International Indonesia | (kosong) | Sep 2019 - Des 2019 | LOTTE CHEMICAL TITAN | PT. BOSKALIS INTERNATIONAL INDONESIA | 8.701.837.160
16. Food Court | No. 4200000659 | 14 Apr 2021 - 14 Agu 2021 | Indonesia Power | PT. Indo Raya Tenaga | 3.995.000.000
17. Temporary Jetty Trucking PLTU Pelabuhan Ratu | 020/1.PJ/061/KP/2021 | 12 Mei 2021 - 13 Jun 2021 | Indonesia Power | PT. Artha Daya Coalindo | 2.530.000.000
18. Ash Handling Facilities | (kosong) | 29 Nop 2021 - 31 Okt 2022 | Indonesia Power | PT. Hans Jaya Utama | 65.000.000.000
19. Cutting Hill VCM & PVC Expansion Project | No. MS-22-1959 | 4 Jul 2022 - 4 Maret 2023 | PT. Sulfindo Adi Usaha | PT. Sulfindo Adi Usaha | 59.000.000.000
20. Paket Pekerjaan Infrastruktur Sisi Darat | PL.101/1/3/UPBU-UOL-2022 | 18 Jul 2022 | Kemenhub Dirjen HUBLA | Kemenhub Dirjen HUBLA | 78.411.045.000
21. Reklamasi | No. 164 | 21 Okt 2022 - 20 Apr 2023 | PT. Prima Anugerah Mulya | PT. Sayap Mas Utama | 36.500.000.000
22. Pembongkaran Bangunan Nelayan | No. 165 | 21 Okt 2022 - 20 Apr 2023 | PT. Prima Anugerah Mulya | PT. Sayap Mas Utama | 5.000.000.000
23. Pengurugan | No. 166 | 21 Okt 2022 - 20 Apr 2023 | PT. Prima Anugerah Mulya | PT. Sayap Mas Utama | 13.800.000.000
24. Pekerjaan Timbunan Tubuh Bendungan | 059/SPS/PP-MR-BN/322307/XII/2023 | 19 Des 2023 - 30 Mei 2024 | PP MARFRI BANGUNNUSA KSO | PP MARFRI BANGUNNUSA KSO | 28.293.900.000
25. Pekerjaan Timbunan Tanah | (JO)/SERPAN3/X/2023 | 6 Nov 2023 - 15 Mar 2023 | SRBGC-WIKA-ADHI (JO) | SRBGC-WIKA-ADHI (JO) | 14.285.700.000
26. Land Clearing | 006/HPI-PROC/II/24 | 21 Feb 2024 - 21 Mar 2024 | PT. Hidrogen Peroxida Indonesia | PT. Hidrogen Peroxida Indonesia | 2.131.200.000

Catatan data:
- contract_amount disimpan angka murni tanpa titik (mis. 9205307200).
- Baris 15 & 18 contract_no kosong → null.
- description_en bisa dikosongkan dulu (fallback ke description_id via HasLocalizedFields).

### Buang Equipment (sewa alat)
- Hapus: `EquipmentController`, route `/equipment`, view `equipment/index.blade.php`, `app/Filament/Resources/Equipment/`, `app/Models/Equipment.php`, `app/Observers/EquipmentObserver.php`.
- Migration baru `drop_equipment_table` (jangan edit migration lama).
- Cek & bersihkan referensi `Equipment` lain (mis. di seeder/factory, nav, getImageUrl fallback). Fallback gambar di tempat lain yang refer `images/alat-berat.jpg` tetap aman (file masih ada).

---

## Pekerjaan 2 — Trucking + rename (statis)

### `partials/home/services.blade.php`
- Card "Alat Berat" (`alat-berat.jpg`, key `equipment_title`/`equipment_desc`) → ubah jadi **"Jenis Pekerjaan"**:
  - Gambar → `cut-and-fill.jpg` (placeholder; diganti foto asli nanti).
  - Teks pakai key i18n baru (`services_data.work_title`, `work_desc`).
- **Tambah card "Trucking"** (jadi 4 card):
  - Gambar → `trucking.jpg` (placeholder).
  - Key i18n baru (`services_data.trucking_title`, `trucking_desc`).
  - Grid `md:grid-cols-3` → sesuaikan agar 4 card rapi (mis. `md:grid-cols-2 lg:grid-cols-4` atau biarkan 3+1 wrap — pilih saat implementasi, jaga estetika).

### `about.blade.php` — "Lingkup Pekerjaan"
- Kategori "Alat Berat" sudah punya item `scope_trucking`. Tambah/penonjolan "Trucking" sebagai bidang bila perlu agar konsisten dgn homepage. (Opsional, low priority — putuskan saat implementasi; jangan over-edit.)

### Gambar
- `cut-and-fill.jpg` & `trucking.jpg`: pakai placeholder (boleh sementara copy dari gambar existing yang relevan, mis. dokumentasi cut&fill) → diganti foto asli oleh pihak perusahaan belakangan.

---

## Testing
- Feature test: `/experience` render, menampilkan data seed, urut sort_order.
- Feature test: route `/equipment` lama → 404 (sudah dihapus).
- Feature test: navbar memuat link "Pengalaman", tidak ada "Equipment".
- Filament: smoke test ExperienceResource (list/create) bila ada pola test Filament existing.
- i18n: pastikan key baru ada di id & en (tidak ada `messages.*` bocor ke UI).

## Out of scope (YAGNI)
- Tidak ada model Service / Trucking / Armada baru.
- Tidak ada tombol/generate PDF.
- Tidak ada galeri foto truk terpisah.
- Foto asli cut&fill/truk di-upload terpisah oleh pihak perusahaan (bukan bagian dev ini).
