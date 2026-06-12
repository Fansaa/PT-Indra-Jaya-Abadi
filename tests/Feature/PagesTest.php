<?php
use App\Models\{Project, GalleryPhoto};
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

it('renders gallery and returns 404 for removed equipment route', function () {
    GalleryPhoto::create(['title' => 'G1', 'image' => 'g.jpg']);
    get('/gallery')->assertOk();
    get('/equipment')->assertNotFound();
});
