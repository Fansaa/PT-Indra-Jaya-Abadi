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
