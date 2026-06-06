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
