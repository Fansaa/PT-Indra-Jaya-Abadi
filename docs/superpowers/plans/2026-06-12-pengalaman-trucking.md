# Pengalaman Kerja + Trucking Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Tambah fitur "Daftar Pengalaman Kerja" (CMS-managed, 26 proyek seed) dan tambah card "Trucking" + rename "Alat Berat"→"Jenis Pekerjaan" di section Layanan; buang halaman/model Equipment (sewa alat).

**Architecture:** Model `Experience` baru (mirror pola `Equipment`/`Project`: HasLocalizedFields, LogsActivity, $fillable eksplisit) dengan Filament Resource + halaman publik `/experience`. Equipment dihapus total dan slot navbar-nya diganti "Pengalaman". Section Layanan homepage diedit statis (blade + i18n).

**Tech Stack:** Laravel 12, PHP 8.4, Filament 4, Pest (sqlite :memory:), Blade + Tailwind v4, Spatie ActivityLog.

**Spec:** `docs/superpowers/specs/2026-06-12-pengalaman-trucking-design.md`

**Test runner:** `php artisan test` (Pest, sqlite memory via phpunit.xml). Filter: `php artisan test --filter=<name>`.

**Commit identity:** Fathan Sanum only (`--author="Fathan Sanum <fathanfsanum@gmail.com>"`), no AI attribution.

---

## File Structure

**Create:**
- `database/migrations/2026_06_12_000001_create_experiences_table.php` — schema experiences
- `app/Models/Experience.php` — model
- `database/seeders/ExperienceSeeder.php` — 26 baris seed
- `app/Http/Controllers/ExperienceController.php` — index publik
- `resources/views/experience/index.blade.php` — tampilan tabel/card
- `app/Filament/Resources/Experiences/ExperienceResource.php`
- `app/Filament/Resources/Experiences/Schemas/ExperienceForm.php`
- `app/Filament/Resources/Experiences/Tables/ExperienceTable.php`
- `app/Filament/Resources/Experiences/Pages/{ListExperiences,CreateExperience,EditExperience}.php`
- `database/migrations/2026_06_12_000002_drop_equipment_table.php` — drop tabel equipment
- `tests/Feature/ExperienceTest.php`

**Modify:**
- `routes/web.php` — hapus route equipment, tambah route experience
- `database/seeders/DatabaseSeeder.php` — ganti EquipmentSeeder → ExperienceSeeder
- `resources/views/partials/navbar.blade.php` — link "equipment" → "experience" (desktop + mobile)
- `app/Filament/Widgets/StatsWidget.php` — stat Equipment → Experience
- `resources/views/partials/home/services.blade.php` — rename card + tambah Trucking
- `lang/id/messages.php` & `lang/en/messages.php` — key nav/experience/services baru
- `tests/Feature/PagesTest.php` & `tests/Feature/ContentModelsTest.php` — hapus assertion Equipment

**Delete:**
- `app/Models/Equipment.php`, `app/Observers/EquipmentObserver.php`, `app/Http/Controllers/EquipmentController.php`
- `resources/views/equipment/index.blade.php`
- `app/Filament/Resources/Equipment/` (seluruh folder)
- `database/seeders/EquipmentSeeder.php`

---

## Task 1: Experience model + migration

**Files:**
- Create: `database/migrations/2026_06_12_000001_create_experiences_table.php`
- Create: `app/Models/Experience.php`
- Test: `tests/Feature/ExperienceTest.php`

- [ ] **Step 1: Write the failing test**

Create `tests/Feature/ExperienceTest.php`:

```php
<?php
use App\Models\Experience;
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('creates an experience with localized description', function () {
    $e = Experience::create([
        'description_id' => 'Pekerjaan Cut And Fill',
        'description_en' => 'Cut and Fill Work',
        'contract_no' => '011-PML/KONT-SL.A/VIII/2017',
        'period' => '26 Agu 2017 - 28 Jul 2018',
        'owner' => 'Indonesia Power',
        'client' => 'JO PML - BSDA',
        'contract_amount' => 146410000000,
        'sort_order' => 9,
    ]);
    app()->setLocale('en');
    expect($e->localized('description'))->toBe('Cut and Fill Work');
    expect($e->contract_amount)->toBe(146410000000);
});

it('falls back to description_id when en empty', function () {
    $e = Experience::create(['description_id' => 'Reklamasi', 'sort_order' => 21]);
    app()->setLocale('en');
    expect($e->localized('description'))->toBe('Reklamasi');
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=ExperienceTest`
Expected: FAIL — `Class "App\Models\Experience" not found`.

- [ ] **Step 3: Create the migration**

Create `database/migrations/2026_06_12_000001_create_experiences_table.php`:

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('experiences', function (Blueprint $t) {
            $t->id();
            $t->text('description_id');
            $t->text('description_en')->nullable();
            $t->string('contract_no')->nullable();
            $t->string('period')->nullable();
            $t->string('owner')->nullable();
            $t->string('client')->nullable();
            $t->unsignedBigInteger('contract_amount')->nullable();
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('experiences'); }
};
```

- [ ] **Step 4: Create the model**

Create `app/Models/Experience.php`:

```php
<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class Experience extends Model {
    use HasLocalizedFields, LogsActivity;

    protected $fillable = ['description_id', 'description_en', 'contract_no',
        'period', 'owner', 'client', 'contract_amount', 'sort_order'];
    protected $casts = ['contract_amount' => 'integer', 'sort_order' => 'integer'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['id', 'created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('experience');
    }

    public function scopeOrdered($q) { return $q->orderBy('sort_order'); }
}
```

- [ ] **Step 5: Run test to verify it passes**

Run: `php artisan test --filter=ExperienceTest`
Expected: PASS (2 passed).

- [ ] **Step 6: Commit**

```bash
git add database/migrations/2026_06_12_000001_create_experiences_table.php app/Models/Experience.php tests/Feature/ExperienceTest.php
git commit -m "feat: add Experience model and migration" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Task 2: ExperienceSeeder (26 rows)

**Files:**
- Create: `database/seeders/ExperienceSeeder.php`
- Test: `tests/Feature/ExperienceTest.php` (append)

- [ ] **Step 1: Add failing test**

Append to `tests/Feature/ExperienceTest.php`:

```php
it('seeds 26 experiences in order', function () {
    (new \Database\Seeders\ExperienceSeeder())->run();
    expect(Experience::count())->toBe(26);
    expect(Experience::ordered()->first()->description_id)->toBe('ESP');
    expect(Experience::ordered()->get()->last()->description_id)->toBe('Land Clearing');
    expect(Experience::where('sort_order', 9)->first()->contract_amount)->toBe(146410000000);
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter="seeds 26 experiences"`
Expected: FAIL — `Class "Database\Seeders\ExperienceSeeder" not found`.

- [ ] **Step 3: Create the seeder**

Create `database/seeders/ExperienceSeeder.php`:

```php
<?php
namespace Database\Seeders;
use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['ESP', 'BPCC-YNWD-JW-2014-008', '16 Sep 2014 - 31 Des 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 9205307200],
            ['MPH Welding', 'BPCC-YNWD-LJ-2014-011', '15 Nov 2014 - 31 Mei 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 1080000000],
            ['CWP', 'BPCC-YNWD-JW-2015-011', '25 Apr 2015 - 31 Agu 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 1520000000],
            ['Chemical Demineralized Water Tank', 'BPCC-YNWD-JW-2015-020', '20 Nov 2015 - 31 Jan 2016', 'PT. Lestari Banten Energi', 'BUT. BPCC', 1821084595],
            ['Oil Tank 2000 M3 x 2, Fire & Life Water Tank', 'BPCC-YNWD-JW-2015-013', '30 Agu 2015 - 30 Nov 2015', 'PT. Lestari Banten Energi', 'BUT. BPCC', 2596006772],
            ['HSM #2 Project', '49/JO/DU-KE/2751/III/2017', '20 Jan 2017 - 20 Apr 2017', 'PT. Krakatau Steel', 'PT. Krakatau Engineering', 3133059750],
            ['HSM #2 Project', '36/SPK/PM-KE/2751/I/2017', '01 Mar 2017 - 31 Mar 2017', 'PT. Krakatau Steel', 'PT. Krakatau Engineering', 2061207000],
            ['Jasa Pembongkaran Bangunan Dan Pembersihan Komplek Perumahan Suralaya 2x1000 MW', '002.MK/SPK/VI/2017', '07 Jun 2017 - 07 Agu 2017', 'Indonesia Power', 'PT. Mutiara Kahal', 2500000000],
            ['Pekerjaan Cut And Fill (Pemotongan Dan Perataan Lahan) Suralaya 2x1000 MW', '011-PML/KONT-SL.A/VIII/2017', '26 Agu 2017 - 28 Jul 2018', 'Indonesia Power', 'JO PML - BSDA', 146410000000],
            ['Pengalihan Jalan Pembangkit PLTU Suralaya 2x1000 MW', '009-PML/KONT/-SL.A/VII/2017', '25 Jul 2017 - 25 Nov 2017', 'Indonesia Power', 'Poros Maritim Logistic', 28000000000],
            ['Pekerjaan Pembuatan Tanggul PLTU Suralaya 2x1000 MW', 'KDVO/SPP/XI/2018', '14 Nop 2018 - 23 Des 2018', 'Indonesia Power', 'PT. Istaka Karya (Persero)', 6121280000],
            ['Pekerjaan Pemberaian Batu Keras PLTU Suralaya 2x1000 MW', 'IPSLRY/DHN-IJA/VI/2019', '20 Jun 2019 - 03 Des 2019', 'Indonesia Power', 'PT. Dahana (Persero)', 1349000000],
            ['Pekerjaan Cut To Dispose - MNC Lido City', '001/KSO STC-NRC/SPPJ/VI/2019', '17 Jun 2019 - 17 Jul 2019', 'MNC', 'KSO STC - NRC', 1020000000],
            ['Pekerjaan Tol Cisumdawu Fase 2', 'TP.02.01/CSDW-2/2063/IX/2019', '04 Sep 2019 - 03 Des 2019', 'PUPR', 'JO MCC-WIKA-NINDYA-WASKITA', 5060000000],
            ['PT. Boskalis International Indonesia', null, 'Sep 2019 - Des 2019', 'LOTTE CHEMICAL TITAN', 'PT. BOSKALIS INTERNATIONAL INDONESIA', 8701837160],
            ['Food Court', 'No. 4200000659', '14 Apr 2021 - 14 Agu 2021', 'Indonesia Power', 'PT. Indo Raya Tenaga', 3995000000],
            ['Temporary Jetty Trucking PLTU Pelabuhan Ratu', '020/1.PJ/061/KP/2021', '12 Mei 2021 - 13 Jun 2021', 'Indonesia Power', 'PT. Artha Daya Coalindo', 2530000000],
            ['Ash Handling Facilities', null, '29 Nop 2021 - 31 Okt 2022', 'Indonesia Power', 'PT. Hans Jaya Utama', 65000000000],
            ['Cutting Hill VCM & PVC Expansion Project', 'No. MS-22-1959', '4 Jul 2022 - 4 Maret 2023', 'PT. Sulfindo Adi Usaha', 'PT. Sulfindo Adi Usaha', 59000000000],
            ['Paket Pekerjaan Infrastruktur Sisi Darat', 'PL.101/1/3/UPBU-UOL-2022', '18 Jul 2022', 'Kemenhub Dirjen HUBLA', 'Kemenhub Dirjen HUBLA', 78411045000],
            ['Reklamasi', 'No. 164', '21 Okt 2022 - 20 Apr 2023', 'PT. Prima Anugerah Mulya', 'PT. Sayap Mas Utama', 36500000000],
            ['Pembongkaran Bangunan Nelayan', 'No. 165', '21 Okt 2022 - 20 Apr 2023', 'PT. Prima Anugerah Mulya', 'PT. Sayap Mas Utama', 5000000000],
            ['Pengurugan', 'No. 166', '21 Okt 2022 - 20 Apr 2023', 'PT. Prima Anugerah Mulya', 'PT. Sayap Mas Utama', 13800000000],
            ['Pekerjaan Timbunan Tubuh Bendungan', '059/SPS/PP-MR-BN/322307/XII/2023', '19 Des 2023 - 30 Mei 2024', 'PP MARFRI BANGUNNUSA KSO', 'PP MARFRI BANGUNNUSA KSO', 28293900000],
            ['Pekerjaan Timbunan Tanah', '(JO)/SERPAN3/X/2023', '6 Nov 2023 - 15 Mar 2023', 'SRBGC-WIKA-ADHI (JO)', 'SRBGC-WIKA-ADHI (JO)', 14285700000],
            ['Land Clearing', '006/HPI-PROC/II/24', '21 Feb 2024 - 21 Mar 2024', 'PT. Hidrogen Peroxida Indonesia', 'PT. Hidrogen Peroxida Indonesia', 2131200000],
        ];

        foreach ($rows as $i => [$desc, $contractNo, $period, $owner, $client, $amount]) {
            Experience::create([
                'description_id' => $desc,
                'description_en' => null,
                'contract_no' => $contractNo,
                'period' => $period,
                'owner' => $owner,
                'client' => $client,
                'contract_amount' => $amount,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=ExperienceTest`
Expected: PASS (all green).

- [ ] **Step 5: Commit**

```bash
git add database/seeders/ExperienceSeeder.php tests/Feature/ExperienceTest.php
git commit -m "feat: seed 26 work experiences" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Task 3: i18n keys for experience + services

**Files:**
- Modify: `lang/id/messages.php`
- Modify: `lang/en/messages.php`

- [ ] **Step 1: Add ID keys**

In `lang/id/messages.php`, in the `'nav'` array, replace `'equipment' => 'Alat Berat'` with `'experience' => 'Pengalaman'`. (Keep other nav keys.)

In `services_data` array, replace `'equipment_title'`/`'equipment_desc'` with both the renamed "Jenis Pekerjaan" and new "Trucking" keys (keep existing civil/construction keys):

```php
        'work_title' => 'Jenis Pekerjaan',
        'work_desc' => 'Cut & fill, land clearing, reklamasi, pengurugan, dan pekerjaan tanah lainnya.',
        'trucking_title' => 'Trucking',
        'trucking_desc' => 'Armada dump truck untuk pengangkutan tanah, pasir, batu, dan material konstruksi.',
```

In the `'pages'` array (where `equipment_subtitle`/`equipment_empty` live), add:

```php
        'experience_subtitle' => 'Daftar pengalaman proyek PT Indra Jaya Abadi.',
        'experience_empty' => 'Data pengalaman belum tersedia.',
```

Add a new `'experience'` block (table headers) near other section arrays:

```php
    'experience' => [
        'no' => 'No',
        'description' => 'Deskripsi Pekerjaan',
        'contract_no' => 'No Kontrak',
        'period' => 'Periode',
        'owner' => 'Owner',
        'client' => 'Client',
        'amount' => 'Nilai Kontrak',
        'title' => 'Pengalaman Kerja',
    ],
```

- [ ] **Step 2: Add EN keys**

In `lang/en/messages.php`, mirror the same structure with English values:
- nav: `'experience' => 'Experience'`
- services_data: `'work_title' => 'Type of Work'`, `'work_desc' => 'Cut & fill, land clearing, reclamation, backfilling, and other earthworks.'`, `'trucking_title' => 'Trucking'`, `'trucking_desc' => 'Dump truck fleet for hauling soil, sand, stone, and construction materials.'`
- pages: `'experience_subtitle' => 'List of project experience of PT Indra Jaya Abadi.'`, `'experience_empty' => 'No experience data available yet.'`
- experience block: `'no' => 'No'`, `'description' => 'Work Description'`, `'contract_no' => 'Contract No'`, `'period' => 'Period'`, `'owner' => 'Owner'`, `'client' => 'Client'`, `'amount' => 'Contract Amount'`, `'title' => 'Work Experience'`

> NOTE: Do NOT remove the `'equipment'` keys yet — `services.blade.php` & navbar still reference them until Tasks 5–6. They are removed when their last usage is gone. (Leaving them temporarily is harmless.)

- [ ] **Step 3: Verify lang files parse**

Run: `php -l lang/id/messages.php && php -l lang/en/messages.php`
Expected: `No syntax errors detected` for both.

- [ ] **Step 4: Commit**

```bash
git add lang/id/messages.php lang/en/messages.php
git commit -m "i18n: add experience + jenis pekerjaan/trucking keys" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Task 4: ExperienceController + route + public view

**Files:**
- Create: `app/Http/Controllers/ExperienceController.php`
- Create: `resources/views/experience/index.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/ExperienceTest.php` (append)

- [ ] **Step 1: Add failing feature test**

Append to `tests/Feature/ExperienceTest.php`:

```php
use function Pest\Laravel\get;

it('renders the experience page with seeded data', function () {
    (new \Database\Seeders\ExperienceSeeder())->run();
    get('/experience')
        ->assertOk()
        ->assertSee('Land Clearing')
        ->assertSee('JO PML - BSDA');
});

it('shows empty state when no experiences', function () {
    get('/experience')->assertOk();
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter="renders the experience page"`
Expected: FAIL — 404 Not Found (route belum ada).

- [ ] **Step 3: Create the controller**

Create `app/Http/Controllers/ExperienceController.php`:

```php
<?php
namespace App\Http\Controllers;
use App\Models\Experience;

class ExperienceController extends Controller {
    public function index() {
        $experiences = Experience::ordered()->get();
        return view('experience.index', compact('experiences'));
    }
}
```

- [ ] **Step 4: Add the route**

In `routes/web.php`: remove the equipment `use` import and route line, add experience. Replace:

```php
use App\Http\Controllers\EquipmentController;
```
with:
```php
use App\Http\Controllers\ExperienceController;
```

Replace:
```php
Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
```
with:
```php
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience.index');
```

- [ ] **Step 5: Create the view**

Create `resources/views/experience/index.blade.php`:

```blade
@extends('layouts.app')
@section('title', __('messages.experience.title').' — '.setting('company_name'))
@section('meta', __('messages.pages.experience_subtitle'))
@section('content')
<x-page-header title="{{ __('messages.experience.title') }}" subtitle="{{ __('messages.pages.experience_subtitle') }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        @if($experiences->isNotEmpty())
            {{-- Desktop table --}}
            <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200 shadow-sm">
                <table class="w-full text-sm text-left">
                    <thead class="bg-navy-dark text-white">
                        <tr>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.no') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.description') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.contract_no') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.period') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.owner') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.client') }}</th>
                            <th class="px-4 py-3 font-bold text-right">{{ __('messages.experience.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($experiences as $i => $e)
                            <tr class="border-t border-slate-100 {{ $i % 2 ? 'bg-surface' : 'bg-white' }}">
                                <td class="px-4 py-3 text-muted">{{ $e->sort_order }}</td>
                                <td class="px-4 py-3 text-ink font-medium">{{ $e->localized('description') }}</td>
                                <td class="px-4 py-3 text-muted">{{ $e->contract_no ?: '-' }}</td>
                                <td class="px-4 py-3 text-muted whitespace-nowrap">{{ $e->period ?: '-' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $e->owner ?: '-' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $e->client ?: '-' }}</td>
                                <td class="px-4 py-3 text-ink font-semibold text-right whitespace-nowrap">
                                    {{ $e->contract_amount ? 'Rp '.number_format($e->contract_amount, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Mobile cards --}}
            <div class="md:hidden space-y-4">
                @foreach($experiences as $e)
                    <div class="reveal rounded-xl border border-slate-200 shadow-sm p-5 bg-white">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <span class="text-primary font-black text-sm">#{{ $e->sort_order }}</span>
                            <span class="text-ink font-semibold text-sm text-right">
                                {{ $e->contract_amount ? 'Rp '.number_format($e->contract_amount, 0, ',', '.') : '-' }}
                            </span>
                        </div>
                        <h3 class="text-ink font-bold mb-3 leading-snug">{{ $e->localized('description') }}</h3>
                        <dl class="space-y-1 text-xs text-muted">
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.contract_no') }}</dt><dd>{{ $e->contract_no ?: '-' }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.period') }}</dt><dd>{{ $e->period ?: '-' }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.owner') }}</dt><dd>{{ $e->owner ?: '-' }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.client') }}</dt><dd>{{ $e->client ?: '-' }}</dd></div>
                        </dl>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-20">{{ __('messages.pages.experience_empty') }}</p>
        @endif
    </div>
</section>
@endsection
```

- [ ] **Step 6: Run test to verify it passes**

Run: `php artisan test --filter=ExperienceTest`
Expected: PASS (all green).

- [ ] **Step 7: Commit**

```bash
git add app/Http/Controllers/ExperienceController.php resources/views/experience/index.blade.php routes/web.php tests/Feature/ExperienceTest.php
git commit -m "feat: add public experience page and route" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Task 5: Navbar — replace Equipment link with Experience

**Files:**
- Modify: `resources/views/partials/navbar.blade.php`
- Test: `tests/Feature/ExperienceTest.php` (append)

- [ ] **Step 1: Add failing test**

Append to `tests/Feature/ExperienceTest.php`:

```php
it('navbar shows experience link not equipment', function () {
    get('/')
        ->assertOk()
        ->assertSee('/experience')
        ->assertDontSee('/equipment');
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter="navbar shows experience"`
Expected: FAIL — sees `/equipment` still present.

- [ ] **Step 3: Update navbar (desktop + mobile)**

In `resources/views/partials/navbar.blade.php`, replace the desktop link:

```blade
            <a href="{{ url('/equipment') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.equipment') }}</a>
```
with:
```blade
            <a href="{{ url('/experience') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.experience') }}</a>
```

And the mobile link:

```blade
        <a href="{{ url('/equipment') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.equipment') }}</a>
```
with:
```blade
        <a href="{{ url('/experience') }}" class="block text-white/85 py-2 hover:text-primary">{{ __('messages.nav.experience') }}</a>
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter="navbar shows experience"`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add resources/views/partials/navbar.blade.php tests/Feature/ExperienceTest.php
git commit -m "feat: swap navbar Equipment link for Experience" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Task 6: Filament ExperienceResource

**Files:**
- Create: `app/Filament/Resources/Experiences/ExperienceResource.php`
- Create: `app/Filament/Resources/Experiences/Schemas/ExperienceForm.php`
- Create: `app/Filament/Resources/Experiences/Tables/ExperienceTable.php`
- Create: `app/Filament/Resources/Experiences/Pages/ListExperiences.php`
- Create: `app/Filament/Resources/Experiences/Pages/CreateExperience.php`
- Create: `app/Filament/Resources/Experiences/Pages/EditExperience.php`

> Pattern mirrors the existing (to-be-deleted) Equipment resource. No automated test (Filament admin); verify manually after Task 7.

- [ ] **Step 1: Create the form schema**

Create `app/Filament/Resources/Experiences/Schemas/ExperienceForm.php`:

```php
<?php
namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('description_id')->label('Deskripsi Pekerjaan (ID)')->rows(2)->required(),
                Textarea::make('description_en')->label('Work Description (EN)')->rows(2),
                TextInput::make('contract_no')->label('No Kontrak'),
                TextInput::make('period')->label('Periode')->placeholder('16 Sep 2014 - 31 Des 2015'),
                TextInput::make('owner')->label('Owner'),
                TextInput::make('client')->label('Client'),
                TextInput::make('contract_amount')->label('Nilai Kontrak (Rp)')->numeric()->prefix('Rp'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0)->required(),
            ]);
    }
}
```

- [ ] **Step 2: Create the table**

Create `app/Filament/Resources/Experiences/Tables/ExperienceTable.php`:

```php
<?php
namespace App\Filament\Resources\Experiences\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExperienceTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('sort_order')->label('No')->sortable(),
                TextColumn::make('description_id')->label('Deskripsi')->searchable()->limit(50),
                TextColumn::make('period')->label('Periode'),
                TextColumn::make('client')->label('Client')->searchable(),
                TextColumn::make('contract_amount')->label('Nilai')
                    ->formatStateUsing(fn ($state) => $state ? 'Rp '.number_format($state, 0, ',', '.') : '-')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
```

- [ ] **Step 3: Create the resource**

Create `app/Filament/Resources/Experiences/ExperienceResource.php`:

```php
<?php
namespace App\Filament\Resources\Experiences;

use App\Filament\Resources\Experiences\Pages\CreateExperience;
use App\Filament\Resources\Experiences\Pages\EditExperience;
use App\Filament\Resources\Experiences\Pages\ListExperiences;
use App\Filament\Resources\Experiences\Schemas\ExperienceForm;
use App\Filament\Resources\Experiences\Tables\ExperienceTable;
use App\Models\Experience;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $modelLabel = 'Pengalaman';
    protected static ?string $pluralModelLabel = 'Pengalaman';

    public static function form(Schema $schema): Schema
    {
        return ExperienceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExperienceTable::configure($table);
    }

    public static function canViewAny(): bool
    {
        return Filament::auth()->user()?->isAdmin() ?? false;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExperiences::route('/'),
            'create' => CreateExperience::route('/create'),
            'edit' => EditExperience::route('/{record}/edit'),
        ];
    }
}
```

- [ ] **Step 4: Create the three page classes**

Create `app/Filament/Resources/Experiences/Pages/ListExperiences.php`:

```php
<?php
namespace App\Filament\Resources\Experiences\Pages;

use App\Filament\Resources\Experiences\ExperienceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExperiences extends ListRecords
{
    protected static string $resource = ExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
```

Create `app/Filament/Resources/Experiences/Pages/CreateExperience.php`:

```php
<?php
namespace App\Filament\Resources\Experiences\Pages;

use App\Filament\Resources\Experiences\ExperienceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateExperience extends CreateRecord
{
    protected static string $resource = ExperienceResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
```

Create `app/Filament/Resources/Experiences/Pages/EditExperience.php`:

```php
<?php
namespace App\Filament\Resources\Experiences\Pages;

use App\Filament\Resources\Experiences\ExperienceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExperience extends EditRecord
{
    protected static string $resource = ExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
```

- [ ] **Step 5: Verify it boots**

Run: `php artisan about` (boots app/Filament discovery without error).
Expected: no fatal error. (If `Heroicon::OutlinedBriefcase` is invalid, substitute `Heroicon::OutlinedClipboardDocumentList`.)

- [ ] **Step 6: Commit**

```bash
git add app/Filament/Resources/Experiences/
git commit -m "feat: add Filament ExperienceResource (CMS)" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Task 7: Remove Equipment entirely + drop table

**Files:**
- Create: `database/migrations/2026_06_12_000002_drop_equipment_table.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `app/Filament/Widgets/StatsWidget.php`
- Modify: `tests/Feature/PagesTest.php`
- Modify: `tests/Feature/ContentModelsTest.php`
- Delete: `app/Models/Equipment.php`, `app/Observers/EquipmentObserver.php`, `app/Http/Controllers/EquipmentController.php`, `resources/views/equipment/index.blade.php`, `app/Filament/Resources/Equipment/` (folder), `database/seeders/EquipmentSeeder.php`

- [ ] **Step 1: Update the tests first (they reference Equipment)**

In `tests/Feature/PagesTest.php`: change the import line `use App\Models\{Project, Equipment, GalleryPhoto};` to `use App\Models\{Project, GalleryPhoto};`. Replace the `renders gallery and equipment` test with:

```php
it('renders gallery and returns 404 for removed equipment route', function () {
    GalleryPhoto::create(['title' => 'G1', 'image' => 'g.jpg']);
    get('/gallery')->assertOk();
    get('/equipment')->assertNotFound();
});
```

In `tests/Feature/ContentModelsTest.php`: change `use App\Models\{Equipment, GalleryPhoto, Certification, Contact};` to `use App\Models\{GalleryPhoto, Certification, Contact};` and delete the `creates equipment with localized name` test block entirely.

- [ ] **Step 2: Create the drop migration**

Create `database/migrations/2026_06_12_000002_drop_equipment_table.php`:

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::dropIfExists('equipment'); }
    public function down(): void {
        Schema::create('equipment', function ($t) {
            $t->id();
            $t->string('name_id');
            $t->string('name_en')->nullable();
            $t->string('type')->nullable();
            $t->text('description_id')->nullable();
            $t->text('description_en')->nullable();
            $t->json('specs')->nullable();
            $t->string('image')->nullable();
            $t->boolean('available')->default(true);
            $t->timestamps();
        });
    }
};
```

- [ ] **Step 3: Update DatabaseSeeder**

In `database/seeders/DatabaseSeeder.php`, replace `EquipmentSeeder::class,` with `ExperienceSeeder::class,` in the `$this->call([...])` array.

- [ ] **Step 4: Update StatsWidget**

In `app/Filament/Widgets/StatsWidget.php`: replace `use App\Models\Equipment;` with `use App\Models\Experience;`, and replace:

```php
            Stat::make('Alat Berat', Equipment::count())
```
with:
```php
            Stat::make('Pengalaman', Experience::count())
```

(Keep the rest of that Stat chain — icon/description/color — unchanged.)

- [ ] **Step 5: Delete Equipment files**

```bash
git rm app/Models/Equipment.php app/Observers/EquipmentObserver.php app/Http/Controllers/EquipmentController.php database/seeders/EquipmentSeeder.php resources/views/equipment/index.blade.php
git rm -r app/Filament/Resources/Equipment
```

- [ ] **Step 6: Check for stray Equipment references**

Run: `grep -rn "Equipment" app/ database/ tests/ resources/ routes/`
Expected: only `ActivityLogResource.php` string-literals (`'equipment' => 'warning'` / `'equipment' => 'Equipment'`) remain — these are log-name display mappings for historical activity-log rows and are harmless to keep. No `use App\Models\Equipment`, no controller/route references. If any other live reference remains, remove it.

- [ ] **Step 7: Run full test suite**

Run: `php artisan test`
Expected: all pass (no Equipment errors, experience tests green).

- [ ] **Step 8: Commit**

```bash
git add -A
git commit -m "refactor: remove Equipment (sewa alat), replaced by Experience" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Task 8: Homepage services — rename + Trucking card + placeholder images

**Files:**
- Modify: `resources/views/partials/home/services.blade.php`
- Create (copy): `public/images/cut-and-fill.jpg`, `public/images/trucking.jpg`
- Test: `tests/Feature/ExperienceTest.php` (append)

- [ ] **Step 1: Add failing test**

Append to `tests/Feature/ExperienceTest.php`:

```php
it('home shows jenis pekerjaan and trucking cards', function () {
    get('/')
        ->assertOk()
        ->assertSee('Jenis Pekerjaan')
        ->assertSee('Trucking');
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter="home shows jenis pekerjaan"`
Expected: FAIL — does not see "Jenis Pekerjaan"/"Trucking".

- [ ] **Step 3: Create placeholder images**

Copy existing images as placeholders (replaced with real photos later by the company):

```bash
cp public/images/alat-berat.jpg public/images/cut-and-fill.jpg
cp public/images/alat-berat.jpg public/images/trucking.jpg
```

- [ ] **Step 4: Edit the services partial**

In `resources/views/partials/home/services.blade.php`, replace the `@foreach([...])` array (the three service entries) with four entries — rename the equipment entry to "work" and add "trucking". Replace:

```php
            @foreach([
                ['title' => __('messages.services_data.civil_title'), 'img' => 'sipil1.jpg', 'desc' => __('messages.services_data.civil_desc')],
                ['title' => __('messages.services_data.construction_title'), 'img' => 'konstruksi.jpg', 'desc' => __('messages.services_data.construction_desc')],
                ['title' => __('messages.services_data.equipment_title'), 'img' => 'alat-berat.jpg', 'desc' => __('messages.services_data.equipment_desc')],
            ] as $svc)
```
with:
```php
            @foreach([
                ['title' => __('messages.services_data.civil_title'), 'img' => 'sipil1.jpg', 'desc' => __('messages.services_data.civil_desc')],
                ['title' => __('messages.services_data.construction_title'), 'img' => 'konstruksi.jpg', 'desc' => __('messages.services_data.construction_desc')],
                ['title' => __('messages.services_data.work_title'), 'img' => 'cut-and-fill.jpg', 'desc' => __('messages.services_data.work_desc')],
                ['title' => __('messages.services_data.trucking_title'), 'img' => 'trucking.jpg', 'desc' => __('messages.services_data.trucking_desc')],
            ] as $svc)
```

Also change the grid wrapper so 4 cards lay out cleanly. Replace:

```blade
        <div class="grid md:grid-cols-3 gap-8">
```
with:
```blade
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
```

- [ ] **Step 5: Run test to verify it passes**

Run: `php artisan test --filter="home shows jenis pekerjaan"`
Expected: PASS.

- [ ] **Step 6: Remove now-unused equipment i18n keys**

Now that nothing references them, remove from BOTH `lang/id/messages.php` and `lang/en/messages.php`: the `services_data.equipment_title`, `services_data.equipment_desc`, and the `pages.equipment_subtitle` / `pages.equipment_empty` keys. Leave `nav.equipment` removal already done in Task 3. Leave the `scope_titles.equipment` / about-page `equipment` label keys (still used by `about.blade.php` "Lingkup Pekerjaan").

Run: `grep -rn "equipment_title\|equipment_desc\|equipment_subtitle\|equipment_empty" resources/ lang/`
Expected: no matches.

- [ ] **Step 7: Run full suite**

Run: `php artisan test`
Expected: all pass.

- [ ] **Step 8: Commit**

```bash
git add resources/views/partials/home/services.blade.php public/images/cut-and-fill.jpg public/images/trucking.jpg lang/id/messages.php lang/en/messages.php tests/Feature/ExperienceTest.php
git commit -m "feat: rename Alat Berat to Jenis Pekerjaan and add Trucking card" --author="Fathan Sanum <fathanfsanum@gmail.com>"
```

---

## Final verification

- [ ] Run full suite: `php artisan test` → all green.
- [ ] Build assets if Tailwind classes changed: `npm run build` (new grid/table classes must be in the compiled CSS).
- [ ] Manual smoke (local `php artisan serve`): visit `/experience` (table desktop + cards mobile), `/` (4 service cards incl. Jenis Pekerjaan + Trucking), `/equipment` → 404, admin panel → Pengalaman resource list/create/edit.

## Deploy notes (manual, server)

- Upload changed files + run `php artisan migrate` (creates experiences, drops equipment), `php artisan db:seed --class=ExperienceSeeder` (only if seeding production), `php artisan config:clear`, `php artisan view:clear`.
- Upload `public/build/` after `npm run build`, then `cp` to `public_html/build/` per existing deploy quirk.
- Replace placeholder `cut-and-fill.jpg` / `trucking.jpg` with real photos when provided.
