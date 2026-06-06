# PT Indra Jaya Abadi Website Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a modern, bilingual (ID/EN), animated company-profile website for PT Indra Jaya Abadi on the existing Laravel 13 skeleton, with a Filament admin panel for self-service content management.

**Architecture:** Laravel 13 + Blade renders SEO-friendly server-side HTML. Tailwind v4 (already wired through Vite) handles styling. GSAP + ScrollTrigger + Lenis provide scroll animations and smooth scrolling, bundled by Vite. Filament PHP provides the `/admin` CMS. Dynamic content (projects, equipment, gallery, certifications, settings) lives in MySQL with bilingual `*_id`/`*_en` columns; static UI strings live in Laravel lang files. Contact form posts via AJAX to a controller that stores the message and emails it through Resend SMTP.

**Tech Stack:** Laravel 13, PHP 8.3, Blade, Tailwind CSS v4, Vite, GSAP, Lenis, Filament PHP, Laravel Mail (Resend SMTP), MySQL.

---

## File Structure

**Migrations / Models (`database/migrations/`, `app/Models/`)**
- `Project`, `Equipment`, `GalleryPhoto`, `Contact`, `Certification`, `Setting` — one model + migration each.

**Controllers (`app/Http/Controllers/`)**
- `HomeController` — landing page.
- `ProjectController` — index + show.
- `GalleryController` — index.
- `EquipmentController` — index.
- `ContactController` — store (AJAX).
- `LocaleController` — switch language.

**Support (`app/`)**
- `Http/Middleware/SetLocale.php` — applies `session('locale')`.
- `Http/Requests/StoreContactRequest.php` — contact validation.
- `Mail/ContactMessageMail.php` — mailable.
- `Helpers/SettingHelper.php` (+ `setting()` helper) — read settings with cache.
- `View/Composers/LayoutComposer.php` — shares settings/featured data with layout.

**Views (`resources/views/`)**
- `layouts/app.blade.php` — root layout (head, fonts, nav, footer, scripts).
- `partials/navbar.blade.php`, `partials/footer.blade.php`.
- `home.blade.php` + `partials/home/*.blade.php` (hero, about, services, projects-preview, legalitas, clients, contact).
- `projects/index.blade.php`, `projects/show.blade.php`.
- `gallery/index.blade.php`, `equipment/index.blade.php`.
- `components/project-card.blade.php`, `components/lang.blade.php` (bilingual field helper).

**Frontend assets (`resources/js/`, `resources/css/`)**
- `app.js` — imports Lenis + GSAP modules + site animations.
- `animations/` — `navbar.js`, `reveal.js`, `counter.js`, `hero.js`, `gallery-lightbox.js`, `projects-filter.js`.
- `css/app.css` — Tailwind + theme tokens + fonts.

**Lang (`lang/id/`, `lang/en/`)**
- `messages.php` — nav, buttons, section headings, form labels.

**Filament (`app/Filament/Resources/`)**
- One resource per model (Projects, Equipment, Gallery, Contacts, Certifications, Settings).

**Seeders (`database/seeders/`)**
- `ProjectSeeder`, `SettingSeeder`, `CertificationSeeder` — real content from spec §16.

---

## Conventions (read once before starting)

- **Tests:** Laravel uses Pest (`laravel/pao`/Pest installed). Test files in `tests/Feature/`. Run a single test: `php artisan test --filter=test_name`.
- **DB during tests:** uses `RefreshDatabase`. `.env.testing` or `phpunit.xml` should point at sqlite `:memory:` (Task 0 verifies).
- **Categories enum:** `civil`, `construction`, `equipment` (stored values). Labels resolved via lang files.
- **Bilingual accessor:** every bilingual model exposes `->title` / `->name` / `->description` returning the current-locale column via a `localized($field)` trait method.
- **Commit after every task.**

---

## Task 0: Verify environment & baseline

**Files:**
- Modify: `.env`
- Check: `phpunit.xml`

- [ ] **Step 1: Install PHP deps & confirm app boots**

Run:
```bash
composer install
php artisan key:generate
```
Expected: `APP_KEY` set, no errors.

- [ ] **Step 2: Configure MySQL in `.env`**

Set (use real local creds):
```
DB_CONNECTION=mysql
DB_DATABASE=indra_jaya_abadi
DB_USERNAME=root
DB_PASSWORD=
```
Create DB:
```bash
php artisan db:show || mysql -uroot -e "CREATE DATABASE IF NOT EXISTS indra_jaya_abadi"
```

- [ ] **Step 3: Confirm test DB is sqlite memory**

Open `phpunit.xml`, ensure these env lines are uncommented:
```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

- [ ] **Step 4: Run baseline tests**

Run: `php artisan test`
Expected: PASS (default ExampleTest).

- [ ] **Step 5: Commit**

```bash
git init && git add -A && git commit -m "chore: baseline laravel skeleton + db config"
```

---

## Task 1: Install frontend & admin dependencies

**Files:**
- Modify: `package.json`, `composer.json` (via installers)

- [ ] **Step 1: Add JS animation libs**

Run:
```bash
npm install gsap lenis
```
Expected: both appear in `package.json` dependencies.

- [ ] **Step 2: Install Filament**

Run:
```bash
composer require filament/filament:"^4.0"
php artisan filament:install --panels
```
Expected: `app/Providers/Filament/AdminPanelProvider.php` created.

- [ ] **Step 3: Create admin user**

Run:
```bash
php artisan make:filament-user
```
(enter name/email/password)

- [ ] **Step 4: Verify build + admin loads**

Run:
```bash
npm run build
php artisan serve
```
Visit `http://127.0.0.1:8000/admin` → login page renders.

- [ ] **Step 5: Commit**

```bash
git add -A && git commit -m "chore: add gsap, lenis, filament"
```

---

## Task 2: Settings model + helper (TDD)

**Files:**
- Create: `database/migrations/xxxx_create_settings_table.php`
- Create: `app/Models/Setting.php`
- Create: `app/Helpers/helpers.php`
- Modify: `composer.json` (autoload files)
- Test: `tests/Feature/SettingTest.php`

- [ ] **Step 1: Write failing test**

Create `tests/Feature/SettingTest.php`:
```php
<?php
use App\Models\Setting;
use function Pest\Laravel\artisan;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('returns setting value by key via helper', function () {
    Setting::create(['key' => 'phone', 'value' => '(0254) 5750120']);
    expect(setting('phone'))->toBe('(0254) 5750120');
});

it('returns default when key missing', function () {
    expect(setting('missing', 'fallback'))->toBe('fallback');
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=SettingTest`
Expected: FAIL (`setting()` undefined / no table).

- [ ] **Step 3: Create migration**

`database/migrations/2026_06_06_000001_create_settings_table.php`:
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('settings'); }
};
```

- [ ] **Step 4: Create model**

`app/Models/Setting.php`:
```php
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model {
    protected $fillable = ['key', 'value'];
}
```

- [ ] **Step 5: Create helper + register autoload**

`app/Helpers/helpers.php`:
```php
<?php
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string {
        $all = Cache::rememberForever('settings.all', fn () =>
            Setting::pluck('value', 'key')->toArray());
        return $all[$key] ?? $default;
    }
}
```
In `composer.json`, add to `autoload`:
```json
"files": ["app/Helpers/helpers.php"]
```
Run: `composer dump-autoload`

- [ ] **Step 6: Run test, verify pass**

Run: `php artisan test --filter=SettingTest`
Expected: PASS.

- [ ] **Step 7: Commit**

```bash
git add -A && git commit -m "feat: settings model + setting() helper"
```

---

## Task 3: Bilingual trait (TDD)

**Files:**
- Create: `app/Models/Concerns/HasLocalizedFields.php`
- Test: `tests/Feature/LocalizedFieldsTest.php`

- [ ] **Step 1: Write failing test**

`tests/Feature/LocalizedFieldsTest.php`:
```php
<?php
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasLocalizedFields;

class FakeLocalized extends Model {
    use HasLocalizedFields;
    protected $guarded = [];
    public $timestamps = false;
}

it('returns the column for the active locale', function () {
    app()->setLocale('en');
    $m = new FakeLocalized(['title_id' => 'Judul', 'title_en' => 'Title']);
    expect($m->localized('title'))->toBe('Title');

    app()->setLocale('id');
    expect($m->localized('title'))->toBe('Judul');
});

it('falls back to id when en empty', function () {
    app()->setLocale('en');
    $m = new FakeLocalized(['title_id' => 'Judul', 'title_en' => null]);
    expect($m->localized('title'))->toBe('Judul');
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=LocalizedFieldsTest`
Expected: FAIL (trait missing).

- [ ] **Step 3: Create trait**

`app/Models/Concerns/HasLocalizedFields.php`:
```php
<?php
namespace App\Models\Concerns;

trait HasLocalizedFields {
    public function localized(string $field): ?string {
        $locale = app()->getLocale();
        $value = $this->getAttribute("{$field}_{$locale}");
        return $value ?: $this->getAttribute("{$field}_id");
    }
}
```

- [ ] **Step 4: Run test, verify pass**

Run: `php artisan test --filter=LocalizedFieldsTest`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add -A && git commit -m "feat: HasLocalizedFields trait"
```

---

## Task 4: Locale switching (TDD)

**Files:**
- Create: `app/Http/Middleware/SetLocale.php`
- Create: `app/Http/Controllers/LocaleController.php`
- Modify: `bootstrap/app.php` (register middleware), `routes/web.php`
- Test: `tests/Feature/LocaleTest.php`

- [ ] **Step 1: Write failing test**

`tests/Feature/LocaleTest.php`:
```php
<?php
use function Pest\Laravel\get;
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('switches locale and stores in session', function () {
    get('/locale/en')->assertRedirect();
    expect(session('locale'))->toBe('en');
});

it('rejects unsupported locale', function () {
    get('/locale/fr')->assertRedirect();
    expect(session('locale'))->not->toBe('fr');
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=LocaleTest`
Expected: FAIL (route missing).

- [ ] **Step 3: Create controller**

`app/Http/Controllers/LocaleController.php`:
```php
<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LocaleController extends Controller {
    public function switch(string $locale, Request $request) {
        if (in_array($locale, ['id', 'en'])) {
            session(['locale' => $locale]);
        }
        return back();
    }
}
```

- [ ] **Step 4: Create middleware**

`app/Http/Middleware/SetLocale.php`:
```php
<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class SetLocale {
    public function handle(Request $request, Closure $next) {
        app()->setLocale(session('locale', 'id'));
        return $next($request);
    }
}
```

- [ ] **Step 5: Register middleware + route**

In `bootstrap/app.php`, inside `->withMiddleware(function (Middleware $middleware) {`:
```php
$middleware->web(append: [
    \App\Http\Middleware\SetLocale::class,
]);
```
In `routes/web.php`:
```php
use App\Http\Controllers\LocaleController;
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');
```

- [ ] **Step 6: Run test, verify pass**

Run: `php artisan test --filter=LocaleTest`
Expected: PASS.

- [ ] **Step 7: Commit**

```bash
git add -A && git commit -m "feat: locale switching middleware + route"
```

---

## Task 5: Project model + migration (TDD)

**Files:**
- Create: `database/migrations/xxxx_create_projects_table.php`
- Create: `app/Models/Project.php`
- Create: `database/factories/ProjectFactory.php`
- Test: `tests/Feature/ProjectModelTest.php`

- [ ] **Step 1: Write failing test**

`tests/Feature/ProjectModelTest.php`:
```php
<?php
use App\Models\Project;
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('creates a project and localizes title', function () {
    $p = Project::factory()->create([
        'title_id' => 'Drainage', 'title_en' => 'Drainage EN',
    ]);
    app()->setLocale('en');
    expect($p->localized('title'))->toBe('Drainage EN');
    expect($p->slug)->not->toBeEmpty();
});

it('scopes featured projects', function () {
    Project::factory()->create(['featured' => true]);
    Project::factory()->create(['featured' => false]);
    expect(Project::featured()->count())->toBe(1);
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=ProjectModelTest`
Expected: FAIL.

- [ ] **Step 3: Create migration**

`database/migrations/2026_06_06_000002_create_projects_table.php`:
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('title_id');
            $t->string('title_en')->nullable();
            $t->string('slug')->unique();
            $t->string('client')->nullable();
            $t->enum('category', ['civil', 'construction', 'equipment'])->default('civil');
            $t->text('description_id')->nullable();
            $t->text('description_en')->nullable();
            $t->string('location')->nullable();
            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();
            $t->boolean('featured')->default(false);
            $t->json('images')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('projects'); }
};
```

- [ ] **Step 4: Create model**

`app/Models/Project.php`:
```php
<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model {
    use HasFactory, HasLocalizedFields;
    protected $guarded = [];
    protected $casts = ['images' => 'array', 'featured' => 'boolean',
        'start_date' => 'date', 'end_date' => 'date'];

    protected static function booted(): void {
        static::saving(function (Project $p) {
            if (empty($p->slug)) $p->slug = Str::slug($p->title_id).'-'.Str::random(5);
        });
    }
    public function scopeFeatured($q) { return $q->where('featured', true); }
    public function getRouteKeyName(): string { return 'slug'; }
}
```

- [ ] **Step 5: Create factory**

`database/factories/ProjectFactory.php`:
```php
<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory {
    public function definition(): array {
        return [
            'title_id' => $this->faker->sentence(3),
            'title_en' => $this->faker->sentence(3),
            'client' => $this->faker->company(),
            'category' => 'civil',
            'description_id' => $this->faker->paragraph(),
            'location' => $this->faker->city(),
            'featured' => false,
            'images' => [],
        ];
    }
}
```

- [ ] **Step 6: Run test, verify pass**

Run: `php artisan test --filter=ProjectModelTest`
Expected: PASS.

- [ ] **Step 7: Commit**

```bash
git add -A && git commit -m "feat: Project model + migration + factory"
```

---

## Task 6: Equipment, GalleryPhoto, Certification, Contact models

> Same pattern as Task 5. Each: migration + model + (factory where tested).

**Files:**
- Create migrations + models for `Equipment`, `GalleryPhoto`, `Certification`, `Contact`.
- Test: `tests/Feature/ContentModelsTest.php`

- [ ] **Step 1: Write failing test**

`tests/Feature/ContentModelsTest.php`:
```php
<?php
use App\Models\{Equipment, GalleryPhoto, Certification, Contact};
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('creates equipment with localized name', function () {
    $e = Equipment::create(['name_id' => 'Ekskavator', 'name_en' => 'Excavator',
        'type' => 'Excavator', 'available' => true, 'specs' => ['cap' => '20T']]);
    app()->setLocale('en');
    expect($e->localized('name'))->toBe('Excavator');
    expect($e->specs['cap'])->toBe('20T');
});

it('orders gallery photos', function () {
    GalleryPhoto::create(['title' => 'B', 'image' => 'b.jpg', 'order' => 2]);
    GalleryPhoto::create(['title' => 'A', 'image' => 'a.jpg', 'order' => 1]);
    expect(GalleryPhoto::ordered()->first()->title)->toBe('A');
});

it('stores certification', function () {
    $c = Certification::create(['name' => 'SIUP', 'number' => '123', 'issued_by' => 'Pemda']);
    expect($c->name)->toBe('SIUP');
});

it('stores contact message', function () {
    $c = Contact::create(['name' => 'Budi', 'email' => 'b@x.com', 'message' => 'Hi']);
    expect($c->read_at)->toBeNull();
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=ContentModelsTest`
Expected: FAIL.

- [ ] **Step 3: Create migrations**

`2026_06_06_000003_create_equipment_table.php`:
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('equipment', function (Blueprint $t) {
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
    public function down(): void { Schema::dropIfExists('equipment'); }
};
```
`2026_06_06_000004_create_gallery_photos_table.php`:
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('gallery_photos', function (Blueprint $t) {
            $t->id();
            $t->string('title')->nullable();
            $t->string('caption')->nullable();
            $t->string('category')->nullable();
            $t->string('image');
            $t->integer('order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('gallery_photos'); }
};
```
`2026_06_06_000005_create_certifications_table.php`:
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('certifications', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('number')->nullable();
            $t->string('issued_by')->nullable();
            $t->date('issued_date')->nullable();
            $t->string('file')->nullable();
            $t->string('logo_image')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('certifications'); }
};
```
`2026_06_06_000006_create_contacts_table.php`:
```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('contacts', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('phone')->nullable();
            $t->string('subject')->nullable();
            $t->text('message');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('contacts'); }
};
```

- [ ] **Step 4: Create models**

`app/Models/Equipment.php`:
```php
<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model {
    use HasLocalizedFields;
    protected $table = 'equipment';
    protected $guarded = [];
    protected $casts = ['specs' => 'array', 'available' => 'boolean'];
}
```
`app/Models/GalleryPhoto.php`:
```php
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model {
    protected $guarded = [];
    public function scopeOrdered($q) { return $q->orderBy('order'); }
}
```
`app/Models/Certification.php`:
```php
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model {
    protected $guarded = [];
    protected $casts = ['issued_date' => 'date'];
}
```
`app/Models/Contact.php`:
```php
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model {
    protected $guarded = [];
    protected $casts = ['read_at' => 'datetime'];
}
```

- [ ] **Step 5: Run test, verify pass**

Run: `php artisan test --filter=ContentModelsTest`
Expected: PASS.

- [ ] **Step 6: Run all migrations against dev DB**

Run: `php artisan migrate`
Expected: all tables created.

- [ ] **Step 7: Commit**

```bash
git add -A && git commit -m "feat: equipment, gallery, certification, contact models"
```

---

## Task 7: Seed real content

**Files:**
- Create: `database/seeders/SettingSeeder.php`, `ProjectSeeder.php`, `CertificationSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`

- [ ] **Step 1: SettingSeeder (real company data from spec §16)**

`database/seeders/SettingSeeder.php`:
```php
<?php
namespace Database\Seeders;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder {
    public function run(): void {
        $data = [
            'company_name' => 'PT Indra Jaya Abadi',
            'tagline' => 'Civil Work Specialist & Rental Heavy Equipment',
            'address' => 'Jl. Salira Indah No. 46 Pulo Ampel, Serang – Banten',
            'phone' => '(0254) 5750120',
            'email' => 'indrajayaabadi@yahoo.co.id',
            'website' => 'indrajayaabadi.com',
            'maps_embed' => 'https://www.google.com/maps?q=Pulo+Ampel+Serang+Banten&output=embed',
            'stat_years' => '20', 'stat_projects' => '16',
            'stat_clients' => '5', 'stat_services' => '6',
        ];
        foreach ($data as $k => $v) Setting::updateOrCreate(['key' => $k], ['value' => $v]);
    }
}
```

- [ ] **Step 2: ProjectSeeder (17 real projects from spec §16 table)**

`database/seeders/ProjectSeeder.php`:
```php
<?php
namespace Database\Seeders;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder {
    public function run(): void {
        $rows = [
            ['PLTU Banten 2×660MW', 'Pembuatan Drainage', 'civil', '2016-07-02', '2016-08-30', true],
            ['PLTU Banten 2×660MW', 'Pembuatan Pump House', 'civil', '2014-08-08', '2015-07-31', false],
            ['PLTU Banten 2×660MW', 'CWP Welding Long Sim', 'construction', '2014-11-12', '2015-01-12', false],
            ['PLTU Banten 2×660MW', 'Electrostatic Precipitator (ESP)', 'construction', '2015-11-02', '2016-08-30', false],
            ['PLTU Banten 2×660MW', 'MPH Welding', 'construction', '2014-11-15', '2015-06-30', false],
            ['PLTU Banten 2×660MW', 'Condenser', 'construction', '2014-03-03', '2015-06-30', false],
            ['PLTU Banten 2×660MW', 'CWP Joint', 'construction', '2015-10-02', '2015-11-30', false],
            ['PLTU Banten 2×660MW', 'Stator Turbin', 'construction', '2015-11-01', '2017-02-28', true],
            ['PLTU Banten 2×660MW', 'Water Treatment Plant', 'construction', null, null, false],
            ['PLTU Banten 2×660MW', 'Water Tank 3000 M3 × 2', 'civil', null, null, false],
            ['PLTU Banten 2×660MW', 'CWP Install', 'construction', null, null, false],
            ['PLTU Banten 2×660MW', 'Labour Supply', 'civil', '2014-09-01', '2016-11-30', false],
            ['PLTU Banten 2×660MW', 'Life Water Tank + 2000 M3 Oil Tank', 'civil', '2015-09-05', '2015-11-30', false],
            ['PT Lestari Banten Energi', 'Coal Fired Power Plant Project', 'civil', '2013-02-22', '2013-05-22', true],
            ['Indonesia Power', 'Jasa Pembongkaran + Pembersihan PLTU Suralaya', 'civil', '2017-06-07', '2017-08-07', false],
            ['Indonesia Power', 'Cut and Fill Suralaya 2×1000MW', 'civil', '2017-08-26', '2018-07-26', false],
            ['PT Krakatau Steel', 'Jo Soil Excavation Main Bay', 'civil', null, null, false],
        ];
        foreach ($rows as [$client, $title, $cat, $start, $end, $featured]) {
            Project::create([
                'title_id' => $title, 'title_en' => $title,
                'client' => $client, 'category' => $cat,
                'location' => 'Banten, Indonesia',
                'start_date' => $start, 'end_date' => $end,
                'featured' => $featured, 'images' => [],
            ]);
        }
    }
}
```

- [ ] **Step 3: CertificationSeeder**

`database/seeders/CertificationSeeder.php`:
```php
<?php
namespace Database\Seeders;
use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder {
    public function run(): void {
        $rows = [
            ['Akta Pendirian', 'No. 93', 'Notaris', '2006-08-14'],
            ['SIUP', null, 'Pemerintah', null],
            ['TDP', null, 'Pemerintah', null],
            ['SBU', null, 'LPJK', null],
        ];
        foreach ($rows as [$name, $number, $by, $date]) {
            Certification::create(['name' => $name, 'number' => $number,
                'issued_by' => $by, 'issued_date' => $date]);
        }
    }
}
```

- [ ] **Step 4: Wire DatabaseSeeder**

In `database/seeders/DatabaseSeeder.php` `run()`:
```php
$this->call([SettingSeeder::class, ProjectSeeder::class, CertificationSeeder::class]);
```

- [ ] **Step 5: Seed + verify**

Run:
```bash
php artisan migrate:fresh --seed
php artisan tinker --execute="echo App\Models\Project::count().' projects, '.App\Models\Setting::count().' settings';"
```
Expected: `17 projects, 10 settings`.

- [ ] **Step 6: Commit**

```bash
git add -A && git commit -m "feat: seed real company content"
```

---

## Task 8: Lang files + Vite theme/assets

**Files:**
- Create: `lang/id/messages.php`, `lang/en/messages.php`
- Modify: `resources/css/app.css`
- Modify: `resources/js/app.js`

- [ ] **Step 1: Lang files**

`lang/id/messages.php`:
```php
<?php
return [
    'nav' => ['services' => 'Layanan', 'projects' => 'Proyek',
        'gallery' => 'Galeri', 'equipment' => 'Alat Berat', 'contact' => 'Kontak'],
    'hero' => ['cta_services' => 'Lihat Layanan', 'cta_contact' => 'Hubungi Kami'],
    'stats' => ['years' => 'Tahun Pengalaman', 'projects' => 'Proyek',
        'clients' => 'Klien Besar', 'services' => 'Bidang Layanan'],
    'sections' => ['about' => 'Tentang Kami', 'services' => 'Layanan Kami',
        'projects' => 'Proyek Unggulan', 'legality' => 'Legalitas & Sertifikasi',
        'clients' => 'Dipercaya Oleh', 'contact' => 'Hubungi Kami'],
    'form' => ['name' => 'Nama', 'phone' => 'Telp / HP', 'email' => 'Email',
        'message' => 'Isi Pesan Anda', 'submit' => 'Kirim Pesan',
        'success' => 'Pesan terkirim. Terima kasih!', 'error' => 'Gagal mengirim. Coba lagi.'],
    'cat' => ['all' => 'Semua', 'civil' => 'Pekerjaan Sipil',
        'construction' => 'Konstruksi', 'equipment' => 'Alat Berat'],
    'common' => ['read_more' => 'Selengkapnya', 'view_all' => 'Lihat Semua'],
];
```
`lang/en/messages.php`:
```php
<?php
return [
    'nav' => ['services' => 'Services', 'projects' => 'Projects',
        'gallery' => 'Gallery', 'equipment' => 'Equipment', 'contact' => 'Contact'],
    'hero' => ['cta_services' => 'Our Services', 'cta_contact' => 'Contact Us'],
    'stats' => ['years' => 'Years of Experience', 'projects' => 'Projects',
        'clients' => 'Major Clients', 'services' => 'Service Areas'],
    'sections' => ['about' => 'About Us', 'services' => 'Our Services',
        'projects' => 'Featured Projects', 'legality' => 'Legality & Certifications',
        'clients' => 'Trusted By', 'contact' => 'Contact Us'],
    'form' => ['name' => 'Name', 'phone' => 'Phone', 'email' => 'Email',
        'message' => 'Your Message', 'submit' => 'Send Message',
        'success' => 'Message sent. Thank you!', 'error' => 'Failed to send. Try again.'],
    'cat' => ['all' => 'All', 'civil' => 'Civil Work',
        'construction' => 'Construction', 'equipment' => 'Heavy Equipment'],
    'common' => ['read_more' => 'Read More', 'view_all' => 'View All'],
];
```

- [ ] **Step 2: CSS theme (Tailwind v4 `@theme` + fonts)**

`resources/css/app.css`:
```css
@import "tailwindcss";

@theme {
  --color-navy-dark: #0F1E35;
  --color-navy: #1A2E4A;
  --color-primary: #F59E0B;
  --color-surface: #F1F5F9;
  --color-ink: #1E293B;
  --color-muted: #64748B;
  --font-display: "Playfair Display", serif;
  --font-sans: "Inter", sans-serif;
}

@layer base {
  html { scroll-behavior: smooth; }
  body { @apply bg-white text-ink font-sans antialiased; }
  h1, h2, h3 { @apply font-display; }
}

.reveal { opacity: 0; transform: translateY(30px); }
```

- [ ] **Step 3: Fonts in layout head (placeholder note)**

Fonts loaded via `<link>` in Task 9 layout. CSS only references families.

- [ ] **Step 4: app.js entry**

`resources/js/app.js`:
```js
import './bootstrap';
import Lenis from 'lenis';
import { initAnimations } from './animations';

const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
requestAnimationFrame(raf);

window.lenis = lenis;
document.addEventListener('DOMContentLoaded', () => initAnimations(lenis));
```
Create stub `resources/js/animations/index.js`:
```js
export function initAnimations() {}
```

- [ ] **Step 5: Build**

Run: `npm run build`
Expected: builds without error.

- [ ] **Step 6: Commit**

```bash
git add -A && git commit -m "feat: lang files + tailwind theme + vite entry"
```

---

## Task 9: Layout, navbar, footer

**Files:**
- Create: `resources/views/layouts/app.blade.php`
- Create: `resources/views/partials/navbar.blade.php`, `partials/footer.blade.php`
- Create: `app/View/Composers/LayoutComposer.php`
- Modify: `app/Providers/AppServiceProvider.php`

- [ ] **Step 1: View composer (share settings)**

`app/View/Composers/LayoutComposer.php`:
```php
<?php
namespace App\View\Composers;
use Illuminate\View\View;

class LayoutComposer {
    public function compose(View $view): void {
        $view->with('locale', app()->getLocale());
    }
}
```
Register in `AppServiceProvider::boot()`:
```php
use Illuminate\Support\Facades\View;
View::composer(['layouts.app', 'partials.*'], \App\View\Composers\LayoutComposer::class);
```

- [ ] **Step 2: Layout**

`resources/views/layouts/app.blade.php`:
```blade
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', setting('company_name'))</title>
    <meta name="description" content="@yield('meta', setting('tagline'))">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.navbar')
    <main>@yield('content')</main>
    @include('partials.footer')
</body>
</html>
```

- [ ] **Step 3: Navbar (glassmorphism, lang switcher)**

`resources/views/partials/navbar.blade.php`:
```blade
<header id="site-nav" class="fixed top-0 inset-x-0 z-50 transition-colors duration-300">
    <nav class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2">
            <span class="w-7 h-7 bg-primary rounded"></span>
            <span class="text-white font-bold tracking-wide">{{ setting('company_name') }}</span>
        </a>
        <div class="hidden md:flex items-center gap-6 text-sm text-white/85">
            <a href="{{ url('/#services') }}">{{ __('messages.nav.services') }}</a>
            <a href="{{ url('/projects') }}">{{ __('messages.nav.projects') }}</a>
            <a href="{{ url('/gallery') }}">{{ __('messages.nav.gallery') }}</a>
            <a href="{{ url('/equipment') }}">{{ __('messages.nav.equipment') }}</a>
            <a href="{{ url('/#contact') }}" class="bg-primary text-black px-4 py-2 rounded font-bold">{{ __('messages.nav.contact') }}</a>
            <span class="flex gap-2 text-xs">
                <a href="{{ route('locale.switch', 'id') }}" class="{{ app()->getLocale()==='id' ? 'text-primary' : '' }}">ID</a>
                <span>|</span>
                <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale()==='en' ? 'text-primary' : '' }}">EN</a>
            </span>
        </div>
        <button id="nav-toggle" class="md:hidden text-white">☰</button>
    </nav>
    <div id="mobile-menu" class="md:hidden hidden bg-navy-dark px-5 py-4 flex-col gap-3">
        <a href="{{ url('/#services') }}" class="block text-white py-1">{{ __('messages.nav.services') }}</a>
        <a href="{{ url('/projects') }}" class="block text-white py-1">{{ __('messages.nav.projects') }}</a>
        <a href="{{ url('/gallery') }}" class="block text-white py-1">{{ __('messages.nav.gallery') }}</a>
        <a href="{{ url('/equipment') }}" class="block text-white py-1">{{ __('messages.nav.equipment') }}</a>
        <a href="{{ url('/#contact') }}" class="block text-primary py-1">{{ __('messages.nav.contact') }}</a>
    </div>
</header>
```

- [ ] **Step 4: Footer**

`resources/views/partials/footer.blade.php`:
```blade
<footer class="bg-navy-dark text-white/70 mt-0">
    <div class="max-w-7xl mx-auto px-5 py-12 grid md:grid-cols-3 gap-8">
        <div>
            <div class="text-white font-bold text-lg mb-2">{{ setting('company_name') }}</div>
            <p class="text-sm">{{ setting('tagline') }}</p>
        </div>
        <div class="text-sm space-y-1">
            <div>{{ setting('address') }}</div>
            <div>{{ setting('phone') }}</div>
            <div>{{ setting('email') }}</div>
        </div>
        <div class="flex md:justify-end gap-3 items-start">
            <span class="w-8 h-8 bg-navy rounded"></span>
            <span class="w-8 h-8 bg-navy rounded"></span>
        </div>
    </div>
    <div class="border-t border-white/10 text-center text-xs py-4">
        © {{ date('Y') }} {{ setting('company_name') }}. All rights reserved.
    </div>
</footer>
```

- [ ] **Step 5: Smoke test route**

Temporary in `routes/web.php`: `Route::view('/__layout', 'layouts.app');` → visit, confirm nav+footer render. Then remove.

- [ ] **Step 6: Commit**

```bash
git add -A && git commit -m "feat: layout, navbar, footer"
```

---

## Task 10: Home controller + page sections

**Files:**
- Create: `app/Http/Controllers/HomeController.php`
- Create: `resources/views/home.blade.php` + `resources/views/partials/home/*.blade.php`
- Create: `resources/views/components/project-card.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/HomePageTest.php`

- [ ] **Step 1: Write failing test**

`tests/Feature/HomePageTest.php`:
```php
<?php
use App\Models\{Project, Setting};
use function Pest\Laravel\get;
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('renders home with featured projects and company name', function () {
    Setting::create(['key' => 'company_name', 'value' => 'PT Indra Jaya Abadi']);
    Project::factory()->create(['title_id' => 'Drainage Unggulan', 'featured' => true]);
    get('/')->assertOk()
        ->assertSee('PT Indra Jaya Abadi')
        ->assertSee('Drainage Unggulan');
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=HomePageTest`
Expected: FAIL (route missing).

- [ ] **Step 3: Controller**

`app/Http/Controllers/HomeController.php`:
```php
<?php
namespace App\Http\Controllers;
use App\Models\{Project, Certification};

class HomeController extends Controller {
    public function index() {
        return view('home', [
            'featured' => Project::featured()->latest()->take(3)->get(),
            'certifications' => Certification::all(),
        ]);
    }
}
```
Route in `routes/web.php`:
```php
use App\Http\Controllers\HomeController;
Route::get('/', [HomeController::class, 'index'])->name('home');
```

- [ ] **Step 4: project-card component**

`resources/views/components/project-card.blade.php`:
```blade
@props(['project'])
<a href="{{ route('projects.show', $project) }}" class="block bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition reveal">
    <div class="h-40 bg-navy flex items-center justify-center text-white/30 text-xs">
        @if(!empty($project->images))
            <img src="{{ asset('storage/'.$project->images[0]) }}" class="w-full h-full object-cover" alt="{{ $project->localized('title') }}">
        @else Foto Proyek @endif
    </div>
    <div class="p-4">
        <h3 class="text-ink text-sm font-bold">{{ $project->localized('title') }}</h3>
        <p class="text-muted text-xs mt-1">{{ $project->client }} @if($project->start_date)· {{ $project->start_date->format('Y') }}@endif</p>
    </div>
</a>
```

- [ ] **Step 5: home.blade.php + section partials**

`resources/views/home.blade.php`:
```blade
@extends('layouts.app')
@section('content')
    @include('partials.home.hero')
    @include('partials.home.about')
    @include('partials.home.services')
    @include('partials.home.projects')
    @include('partials.home.legality')
    @include('partials.home.clients')
    @include('partials.home.contact')
@endsection
```
`partials/home/hero.blade.php`:
```blade
<section class="relative min-h-screen flex items-center bg-gradient-to-br from-navy-dark via-navy to-navy-dark overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 w-full grid md:grid-cols-2 gap-8 pt-24">
        <div>
            <p class="text-primary text-xs font-bold tracking-[0.3em] mb-4">— {{ setting('tagline') }}</p>
            <h1 id="hero-title" class="text-white text-5xl md:text-6xl font-black leading-tight mb-4">{{ setting('company_name') }}</h1>
            <p class="text-white/60 mb-8 max-w-md">Berpengalaman sejak 2006 dalam pekerjaan sipil, konstruksi & sewa alat berat di seluruh Indonesia.</p>
            <div class="flex gap-3">
                <a href="#services" class="bg-primary text-black px-6 py-3 rounded font-bold">{{ __('messages.hero.cta_services') }}</a>
                <a href="#contact" class="border border-white/30 text-white px-6 py-3 rounded">{{ __('messages.hero.cta_contact') }}</a>
            </div>
            <div class="flex gap-8 mt-12">
                @foreach(['years'=>'stat_years','projects'=>'stat_projects','clients'=>'stat_clients','services'=>'stat_services'] as $label=>$key)
                    <div>
                        <div class="text-primary text-3xl font-black counter" data-target="{{ setting($key) }}">0</div>
                        <div class="text-white/50 text-xs">{{ __('messages.stats.'.$label) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
```
`partials/home/about.blade.php`:
```blade
<section id="about" class="bg-surface py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.about') }}</p>
        <h2 class="text-ink text-3xl font-black mb-8">{{ setting('company_name') }}</h2>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach(['Profesional','Integrity','Nimble','Target of Work','Awesome','Relationship'] as $val)
                <div class="reveal bg-white rounded-lg p-5 border-l-4 border-primary">
                    <div class="text-ink font-bold">{{ $val }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
```
`partials/home/services.blade.php`:
```blade
<section id="services" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.services') }}</p>
        <h2 class="text-ink text-3xl font-black mb-8">{{ __('messages.sections.services') }}</h2>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach([
                ['Pekerjaan Sipil','Excavation, drainage, pondasi, struktur beton'],
                ['Konstruksi','Welding, instalasi, fabrication, erection'],
                ['Sewa Alat Berat','Excavator, crane, dump truck, forklift'],
            ] as [$t,$d])
                <div class="reveal bg-surface rounded-lg p-6 border-t-4 border-primary">
                    <h3 class="text-ink font-bold mb-2">{{ $t }}</h3>
                    <p class="text-muted text-sm">{{ $d }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
```
`partials/home/projects.blade.php`:
```blade
<section id="projects" class="bg-surface py-20">
    <div class="max-w-7xl mx-auto px-5">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.projects') }}</p>
                <h2 class="text-ink text-3xl font-black">{{ __('messages.sections.projects') }}</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="text-primary border-b border-primary">{{ __('messages.common.view_all') }} →</a>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($featured as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    </div>
</section>
```
`partials/home/legality.blade.php`:
```blade
<section id="legality" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.legality') }}</p>
        <h2 class="text-ink text-3xl font-black mb-8">{{ __('messages.sections.legality') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($certifications as $cert)
                <div class="reveal bg-surface rounded-lg p-5 text-center border border-slate-200">
                    <div class="text-ink font-bold">{{ $cert->name }}</div>
                    @if($cert->number)<div class="text-muted text-xs mt-1">{{ $cert->number }}</div>@endif
                </div>
            @endforeach
        </div>
    </div>
</section>
```
`partials/home/clients.blade.php`:
```blade
<section class="bg-navy-dark py-12">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-white/40 text-xs font-bold tracking-[0.3em] text-center mb-8">{{ __('messages.sections.clients') }}</p>
        <div class="flex flex-wrap gap-4 justify-center">
            @foreach(['PT PLN','Krakatau Steel','Indonesia Power','PT Lestari Banten Energi'] as $c)
                <div class="bg-navy rounded px-5 py-3 text-white/60 text-sm font-bold">{{ $c }}</div>
            @endforeach
        </div>
    </div>
</section>
```
`partials/home/contact.blade.php`:
```blade
<section id="contact" class="bg-surface py-20">
    <div class="max-w-7xl mx-auto px-5 grid md:grid-cols-2 gap-10">
        <div>
            <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.contact') }}</p>
            <h2 class="text-ink text-3xl font-black mb-6">{{ __('messages.sections.contact') }}</h2>
            <div class="space-y-3 text-muted text-sm mb-6">
                <div>📍 {{ setting('address') }}</div>
                <div>📞 {{ setting('phone') }}</div>
                <div>✉ {{ setting('email') }}</div>
            </div>
            <iframe src="{{ setting('maps_embed') }}" class="w-full h-56 rounded-lg border-0" loading="lazy"></iframe>
        </div>
        @include('partials.home.contact-form')
    </div>
</section>
```

- [ ] **Step 6: Run test, verify pass**

Run: `php artisan test --filter=HomePageTest`
Expected: PASS (contact-form partial added in Task 12; add an empty placeholder file now: `resources/views/partials/home/contact-form.blade.php` containing `<div></div>` so includes resolve).

- [ ] **Step 7: Commit**

```bash
git add -A && git commit -m "feat: home page + section partials"
```

---

## Task 11: Projects, Gallery, Equipment pages

**Files:**
- Create: `app/Http/Controllers/{ProjectController,GalleryController,EquipmentController}.php`
- Create: `resources/views/projects/index.blade.php`, `projects/show.blade.php`, `gallery/index.blade.php`, `equipment/index.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/PagesTest.php`

- [ ] **Step 1: Write failing test**

`tests/Feature/PagesTest.php`:
```php
<?php
use App\Models\{Project, Equipment, GalleryPhoto};
use function Pest\Laravel\get;
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('lists projects', function () {
    Project::factory()->create(['title_id' => 'Proyek A']);
    get('/projects')->assertOk()->assertSee('Proyek A');
});

it('shows a project detail', function () {
    $p = Project::factory()->create(['title_id' => 'Detail X']);
    get('/projects/'.$p->slug)->assertOk()->assertSee('Detail X');
});

it('renders gallery and equipment', function () {
    GalleryPhoto::create(['title' => 'G1', 'image' => 'g.jpg']);
    Equipment::create(['name_id' => 'Ekskavator', 'type' => 'Excavator']);
    get('/gallery')->assertOk();
    get('/equipment')->assertOk()->assertSee('Ekskavator');
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=PagesTest`
Expected: FAIL.

- [ ] **Step 3: Controllers**

`app/Http/Controllers/ProjectController.php`:
```php
<?php
namespace App\Http\Controllers;
use App\Models\Project;

class ProjectController extends Controller {
    public function index() {
        return view('projects.index', ['projects' => Project::latest()->get()]);
    }
    public function show(Project $project) {
        return view('projects.show', ['project' => $project]);
    }
}
```
`app/Http/Controllers/GalleryController.php`:
```php
<?php
namespace App\Http\Controllers;
use App\Models\GalleryPhoto;

class GalleryController extends Controller {
    public function index() {
        return view('gallery.index', ['photos' => GalleryPhoto::ordered()->get()]);
    }
}
```
`app/Http/Controllers/EquipmentController.php`:
```php
<?php
namespace App\Http\Controllers;
use App\Models\Equipment;

class EquipmentController extends Controller {
    public function index() {
        return view('equipment.index', ['equipment' => Equipment::all()]);
    }
}
```
Routes in `routes/web.php`:
```php
use App\Http\Controllers\{ProjectController, GalleryController, EquipmentController};
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
```

- [ ] **Step 4: Views**

`resources/views/projects/index.blade.php`:
```blade
@extends('layouts.app')
@section('title', __('messages.nav.projects'))
@section('content')
<section class="pt-32 pb-20 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <h1 class="text-ink text-4xl font-black mb-8">{{ __('messages.sections.projects') }}</h1>
        <div class="flex gap-2 mb-8 flex-wrap" id="project-filters">
            @foreach(['all','civil','construction','equipment'] as $cat)
                <button class="filter-btn px-4 py-2 rounded text-sm border border-slate-300 {{ $cat==='all' ? 'bg-primary text-black' : 'text-muted' }}" data-filter="{{ $cat }}">{{ __('messages.cat.'.$cat) }}</button>
            @endforeach
        </div>
        <div class="grid md:grid-cols-3 gap-5" id="project-grid">
            @foreach($projects as $project)
                <div class="project-item" data-category="{{ $project->category }}">
                    <x-project-card :project="$project" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
```
`resources/views/projects/show.blade.php`:
```blade
@extends('layouts.app')
@section('title', $project->localized('title'))
@section('content')
<section class="pt-32 pb-20 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-5">
        <a href="{{ route('projects.index') }}" class="text-primary text-sm">← {{ __('messages.common.view_all') }}</a>
        <h1 class="text-ink text-4xl font-black mt-4 mb-2">{{ $project->localized('title') }}</h1>
        <p class="text-muted mb-6">{{ $project->client }} · {{ $project->location }}</p>
        <div class="flex gap-6 text-sm text-muted mb-8">
            @if($project->start_date)<span>Mulai: {{ $project->start_date->format('d M Y') }}</span>@endif
            @if($project->end_date)<span>Selesai: {{ $project->end_date->format('d M Y') }}</span>@endif
        </div>
        @if($project->localized('description'))
            <p class="text-ink leading-relaxed mb-8">{{ $project->localized('description') }}</p>
        @endif
        @if(!empty($project->images))
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($project->images as $img)
                    <img src="{{ asset('storage/'.$img) }}" class="rounded-lg w-full" alt="">
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
```
`resources/views/gallery/index.blade.php`:
```blade
@extends('layouts.app')
@section('title', __('messages.nav.gallery'))
@section('content')
<section class="pt-32 pb-20 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <h1 class="text-ink text-4xl font-black mb-8">{{ __('messages.nav.gallery') }}</h1>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="gallery-grid">
            @foreach($photos as $photo)
                <button class="gallery-item rounded-lg overflow-hidden" data-src="{{ asset('storage/'.$photo->image) }}">
                    <img src="{{ asset('storage/'.$photo->image) }}" class="w-full h-56 object-cover" loading="lazy" alt="{{ $photo->title }}">
                </button>
            @endforeach
        </div>
    </div>
    <div id="lightbox" class="fixed inset-0 bg-black/90 z-[60] hidden items-center justify-center p-6">
        <img id="lightbox-img" src="" class="max-h-[85vh] max-w-full rounded-lg" alt="">
    </div>
</section>
@endsection
```
`resources/views/equipment/index.blade.php`:
```blade
@extends('layouts.app')
@section('title', __('messages.nav.equipment'))
@section('content')
<section class="pt-32 pb-20 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        <h1 class="text-ink text-4xl font-black mb-8">{{ __('messages.nav.equipment') }}</h1>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($equipment as $item)
                <div class="reveal bg-surface rounded-lg overflow-hidden">
                    <div class="h-40 bg-navy flex items-center justify-center text-white/30 text-xs">
                        @if($item->image)<img src="{{ asset('storage/'.$item->image) }}" class="w-full h-full object-cover" alt="">@else Foto @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-ink font-bold">{{ $item->localized('name') }}</h3>
                        <p class="text-muted text-xs">{{ $item->type }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
```

- [ ] **Step 5: Run test, verify pass**

Run: `php artisan test --filter=PagesTest`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add -A && git commit -m "feat: projects, gallery, equipment pages"
```

---

## Task 12: Contact form + Resend email (TDD)

**Files:**
- Create: `app/Http/Requests/StoreContactRequest.php`
- Create: `app/Http/Controllers/ContactController.php`
- Create: `app/Mail/ContactMessageMail.php`
- Create: `resources/views/emails/contact.blade.php`
- Create: `resources/views/partials/home/contact-form.blade.php` (replace placeholder)
- Modify: `routes/web.php`, `.env`
- Test: `tests/Feature/ContactTest.php`

- [ ] **Step 1: Write failing test**

`tests/Feature/ContactTest.php`:
```php
<?php
use App\Models\Contact;
use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use function Pest\Laravel\postJson;
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('stores contact and sends mail', function () {
    Mail::fake();
    postJson('/contact', [
        'name' => 'Budi', 'email' => 'budi@x.com',
        'phone' => '08123', 'message' => 'Halo',
    ])->assertOk()->assertJson(['ok' => true]);

    expect(Contact::where('email', 'budi@x.com')->exists())->toBeTrue();
    Mail::assertSent(ContactMessageMail::class);
});

it('validates required fields', function () {
    postJson('/contact', ['name' => ''])->assertStatus(422);
});
```

- [ ] **Step 2: Run, verify fail**

Run: `php artisan test --filter=ContactTest`
Expected: FAIL.

- [ ] **Step 3: Form Request**

`app/Http/Requests/StoreContactRequest.php`:
```php
<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ];
    }
}
```

- [ ] **Step 4: Mailable + email view**

`app/Mail/ContactMessageMail.php`:
```php
<?php
namespace App\Mail;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable {
    use Queueable, SerializesModels;
    public function __construct(public Contact $contact) {}
    public function envelope(): Envelope {
        return new Envelope(subject: 'Pesan Baru: '.($this->contact->subject ?: 'Kontak Website'));
    }
    public function content(): Content {
        return new Content(view: 'emails.contact');
    }
}
```
`resources/views/emails/contact.blade.php`:
```blade
<h2>Pesan Baru dari Website</h2>
<p><strong>Nama:</strong> {{ $contact->name }}</p>
<p><strong>Email:</strong> {{ $contact->email }}</p>
<p><strong>Telp:</strong> {{ $contact->phone }}</p>
<p><strong>Subjek:</strong> {{ $contact->subject }}</p>
<p><strong>Pesan:</strong></p>
<p>{{ $contact->message }}</p>
```

- [ ] **Step 5: Controller + route**

`app/Http/Controllers/ContactController.php`:
```php
<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactMessageMail;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller {
    public function store(StoreContactRequest $request) {
        $contact = Contact::create($request->validated());
        Mail::to(setting('email', 'indrajayaabadi@yahoo.co.id'))
            ->send(new ContactMessageMail($contact));
        return response()->json(['ok' => true, 'message' => __('messages.form.success')]);
    }
}
```
Route in `routes/web.php`:
```php
use App\Http\Controllers\ContactController;
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
```

- [ ] **Step 6: Contact form partial (replace placeholder) + AJAX**

`resources/views/partials/home/contact-form.blade.php`:
```blade
<form id="contact-form" class="bg-white rounded-lg p-6 space-y-4">
    @csrf
    <input name="name" placeholder="{{ __('messages.form.name') }}" class="w-full bg-surface rounded px-4 py-3 text-sm" required>
    <input name="phone" placeholder="{{ __('messages.form.phone') }}" class="w-full bg-surface rounded px-4 py-3 text-sm">
    <input name="email" type="email" placeholder="{{ __('messages.form.email') }}" class="w-full bg-surface rounded px-4 py-3 text-sm" required>
    <textarea name="message" placeholder="{{ __('messages.form.message') }}" rows="4" class="w-full bg-surface rounded px-4 py-3 text-sm" required></textarea>
    <button type="submit" class="w-full bg-primary text-black font-bold py-3 rounded">{{ __('messages.form.submit') }}</button>
    <p id="contact-status" class="text-sm hidden"></p>
</form>
```
`resources/js/contact.js`:
```js
export function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;
    const status = document.getElementById('contact-status');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(form));
        const res = await fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                'Accept': 'application/json',
            },
            body: JSON.stringify(data),
        });
        status.classList.remove('hidden');
        if (res.ok) { status.textContent = form.dataset.success || 'OK'; form.reset(); status.className = 'text-sm text-green-600'; }
        else { status.textContent = 'Error'; status.className = 'text-sm text-red-600'; }
    });
}
```
Import in `resources/js/app.js`: add `import { initContactForm } from './contact';` and call `initContactForm();` inside the DOMContentLoaded handler.

- [ ] **Step 7: Resend SMTP in `.env`**

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=${RESEND_API_KEY}
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@indrajayaabadi.com"
MAIL_FROM_NAME="${APP_NAME}"
```

- [ ] **Step 8: Run test, verify pass**

Run: `php artisan test --filter=ContactTest`
Expected: PASS.

- [ ] **Step 9: Commit**

```bash
git add -A && git commit -m "feat: contact form + resend email"
```

---

## Task 13: GSAP animations + Lenis wiring

**Files:**
- Create: `resources/js/animations/index.js` (replace stub), `navbar.js`, `reveal.js`, `counter.js`, `hero.js`, `gallery-lightbox.js`, `projects-filter.js`

- [ ] **Step 1: animations/index.js**

```js
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initNavbar } from './navbar';
import { initReveal } from './reveal';
import { initCounters } from './counter';
import { initHero } from './hero';
import { initLightbox } from './gallery-lightbox';
import { initProjectsFilter } from './projects-filter';

gsap.registerPlugin(ScrollTrigger);

export function initAnimations(lenis) {
    if (lenis) lenis.on('scroll', ScrollTrigger.update);
    initNavbar();
    initReveal(gsap);
    initCounters(gsap);
    initHero(gsap);
    initLightbox();
    initProjectsFilter();
}
```

- [ ] **Step 2: navbar.js**

```js
export function initNavbar() {
    const nav = document.getElementById('site-nav');
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('mobile-menu');
    const apply = () => {
        if (window.scrollY > 40) nav.classList.add('bg-[rgba(15,30,53,0.85)]', 'backdrop-blur-md', 'border-b', 'border-white/10');
        else nav.classList.remove('bg-[rgba(15,30,53,0.85)]', 'backdrop-blur-md', 'border-b', 'border-white/10');
    };
    apply(); window.addEventListener('scroll', apply);
    toggle?.addEventListener('click', () => menu.classList.toggle('hidden'));
}
```

- [ ] **Step 3: reveal.js**

```js
import { ScrollTrigger } from 'gsap/ScrollTrigger';
export function initReveal(gsap) {
    gsap.utils.toArray('.reveal').forEach((el) => {
        gsap.to(el, {
            opacity: 1, y: 0, duration: 0.7, ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 85%' },
        });
    });
}
```

- [ ] **Step 4: counter.js**

```js
import { ScrollTrigger } from 'gsap/ScrollTrigger';
export function initCounters(gsap) {
    gsap.utils.toArray('.counter').forEach((el) => {
        const target = parseInt(el.dataset.target || '0', 10);
        const obj = { v: 0 };
        ScrollTrigger.create({
            trigger: el, start: 'top 90%', once: true,
            onEnter: () => gsap.to(obj, {
                v: target, duration: 1.5, ease: 'power1.out',
                onUpdate: () => { el.textContent = Math.round(obj.v) + '+'; },
            }),
        });
    });
}
```

- [ ] **Step 5: hero.js**

```js
export function initHero(gsap) {
    const title = document.getElementById('hero-title');
    if (!title) return;
    gsap.from(title, { opacity: 0, y: 40, duration: 1, ease: 'power3.out' });
}
```

- [ ] **Step 6: gallery-lightbox.js**

```js
export function initLightbox() {
    const lb = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    if (!lb) return;
    document.querySelectorAll('.gallery-item').forEach((b) => {
        b.addEventListener('click', () => {
            img.src = b.dataset.src;
            lb.classList.remove('hidden'); lb.classList.add('flex');
        });
    });
    lb.addEventListener('click', () => { lb.classList.add('hidden'); lb.classList.remove('flex'); });
}
```

- [ ] **Step 7: projects-filter.js**

```js
export function initProjectsFilter() {
    const btns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.project-item');
    if (!btns.length) return;
    btns.forEach((btn) => btn.addEventListener('click', () => {
        const f = btn.dataset.filter;
        btns.forEach((b) => b.classList.remove('bg-primary', 'text-black'));
        btn.classList.add('bg-primary', 'text-black');
        items.forEach((it) => {
            it.style.display = (f === 'all' || it.dataset.category === f) ? '' : 'none';
        });
    }));
}
```

- [ ] **Step 8: Build + manual smoke**

Run: `npm run build && php artisan serve`
Check: scroll reveals fire, counter counts up, navbar blurs on scroll, gallery lightbox opens, project filter works.

- [ ] **Step 9: Commit**

```bash
git add -A && git commit -m "feat: gsap animations + lenis"
```

---

## Task 14: Filament resources

**Files:**
- Create via generator: `app/Filament/Resources/*`

- [ ] **Step 1: Generate resources**

Run:
```bash
php artisan make:filament-resource Project --generate
php artisan make:filament-resource Equipment --generate
php artisan make:filament-resource GalleryPhoto --generate
php artisan make:filament-resource Certification --generate
php artisan make:filament-resource Contact --generate
php artisan make:filament-resource Setting --generate
```

- [ ] **Step 2: Project form — bilingual + images + featured**

In `app/Filament/Resources/ProjectResource.php` `form()`, set schema:
```php
\Filament\Forms\Components\TextInput::make('title_id')->required(),
\Filament\Forms\Components\TextInput::make('title_en'),
\Filament\Forms\Components\TextInput::make('client'),
\Filament\Forms\Components\Select::make('category')->options([
    'civil' => 'Pekerjaan Sipil', 'construction' => 'Konstruksi', 'equipment' => 'Alat Berat',
])->required(),
\Filament\Forms\Components\Textarea::make('description_id'),
\Filament\Forms\Components\Textarea::make('description_en'),
\Filament\Forms\Components\TextInput::make('location'),
\Filament\Forms\Components\DatePicker::make('start_date'),
\Filament\Forms\Components\DatePicker::make('end_date'),
\Filament\Forms\Components\Toggle::make('featured'),
\Filament\Forms\Components\FileUpload::make('images')->multiple()->image()->directory('projects'),
```

- [ ] **Step 3: Contact resource — read-only**

In `ContactResource.php`, disable create:
```php
public static function canCreate(): bool { return false; }
```
Form fields set `->disabled()`. Add table action to mark read (set `read_at`).

- [ ] **Step 4: Gallery — reorderable**

In `GalleryPhotoResource.php` table: `->reorderable('order')`, `FileUpload::make('image')->image()->directory('gallery')->required()`.

- [ ] **Step 5: storage link + verify**

Run:
```bash
php artisan storage:link
php artisan serve
```
Login `/admin`, confirm all 6 resources list, create a test Project with image → appears on `/projects`.

- [ ] **Step 6: Commit**

```bash
git add -A && git commit -m "feat: filament admin resources"
```

---

## Task 15: Settings cache invalidation + final polish

**Files:**
- Modify: `app/Models/Setting.php`

- [ ] **Step 1: Bust cache on settings save**

In `app/Models/Setting.php`:
```php
protected static function booted(): void {
    static::saved(fn () => \Illuminate\Support\Facades\Cache::forget('settings.all'));
    static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('settings.all'));
}
```

- [ ] **Step 2: Full test run**

Run: `php artisan test`
Expected: all PASS.

- [ ] **Step 3: Production build**

Run: `npm run build`
Expected: no errors.

- [ ] **Step 4: Commit**

```bash
git add -A && git commit -m "feat: settings cache invalidation"
```

---

## Task 16: Deploy docs (Domainesia)

**Files:**
- Create: `docs/DEPLOY.md`

- [ ] **Step 1: Write deploy guide**

`docs/DEPLOY.md` — steps from spec §14 (upload, document root → `/public`, create MySQL DB in cPanel, `.env` with DB + `RESEND_API_KEY`, `composer install --no-dev`, `php artisan migrate --seed`, `storage:link`, `config:cache route:cache`). Note: run `npm run build` locally and upload `public/build`.

- [ ] **Step 2: Commit**

```bash
git add -A && git commit -m "docs: domainesia deploy guide"
```

---

## Self-Review Notes

- **Spec coverage:** structure (T9-11), colors/fonts (T8-9), navbar glass (T9+T13), all 8 home sections (T10), sub-pages (T11), 6 models (T5-6), Filament 6 resources (T14), bilingual (T3-4, T8), animations all rows (T13), contact form + Resend (T12), real content seeded (T7), Google Maps embed (T10 contact partial), deploy (T16). ✓
- **Type consistency:** `localized($field)` used identically across models; `setting($key, $default)` signature stable; category enum `civil|construction|equipment` consistent in migration, seeder, Filament, filter. ✓
- **Known ordering note:** `contact-form.blade.php` is created as a placeholder in T10 Step 6 and replaced in T12 Step 6 so home `@include` resolves before the contact task.
