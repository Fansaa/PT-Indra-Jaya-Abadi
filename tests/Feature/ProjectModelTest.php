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
