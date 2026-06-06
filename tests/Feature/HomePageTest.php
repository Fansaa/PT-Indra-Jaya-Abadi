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
