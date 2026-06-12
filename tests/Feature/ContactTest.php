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
        'phone' => '081234567890', 'message' => 'Halo',
    ])->assertOk()->assertJson(['ok' => true]);

    expect(Contact::where('email', 'budi@x.com')->exists())->toBeTrue();
    Mail::assertSent(ContactMessageMail::class);
});

it('validates required fields', function () {
    postJson('/contact', ['name' => ''])->assertStatus(422);
});
