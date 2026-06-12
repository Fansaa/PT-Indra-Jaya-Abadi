<?php
use App\Models\Experience;
use function Pest\Laravel\get;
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
    expect($e->contract_amount)->toBe('146410000000');
});

it('falls back to description_id when en empty', function () {
    $e = Experience::create(['description_id' => 'Reklamasi', 'sort_order' => 21]);
    app()->setLocale('en');
    expect($e->localized('description'))->toBe('Reklamasi');
});

it('seeds 26 experiences in order', function () {
    (new \Database\Seeders\ExperienceSeeder())->run();
    expect(Experience::count())->toBe(26);
    expect(Experience::ordered()->first()->description_id)->toBe('ESP');
    expect(Experience::ordered()->get()->last()->description_id)->toBe('Land Clearing');
    expect(Experience::where('sort_order', 9)->first()->contract_amount)->toBe('146410000000');
});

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

it('navbar shows experience link not equipment', function () {
    get('/')
        ->assertOk()
        ->assertSee('/experience')
        ->assertDontSee('/equipment');
});

it('home shows alat berat and trucking cards', function () {
    get('/')
        ->assertOk()
        ->assertSee('Alat Berat')
        ->assertSee('Trucking');
});

it('services page shows work scope with trucking', function () {
    get('/services')
        ->assertOk()
        ->assertSee('Trucking')
        ->assertSee(__('messages.scope_titles.civil'));
});

it('about page no longer shows scope section title', function () {
    get('/about')
        ->assertOk()
        ->assertDontSee(__('messages.about_page.scope_title'));
});
