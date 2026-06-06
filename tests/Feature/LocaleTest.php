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
