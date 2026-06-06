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
