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
