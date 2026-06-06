<?php
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasLocalizedFields;

class FakeLocalized extends Model {
    use HasLocalizedFields;
    protected $guarded = [];
    public $timestamps = false;
}

it('returns the column for the active locale', function () {
    app()->setLocale('en');
    $m = new FakeLocalized(['title_id' => 'Judul', 'title_en' => 'Title']);
    expect($m->localized('title'))->toBe('Title');

    app()->setLocale('id');
    expect($m->localized('title'))->toBe('Judul');
});

it('falls back to id when en empty', function () {
    app()->setLocale('en');
    $m = new FakeLocalized(['title_id' => 'Judul', 'title_en' => null]);
    expect($m->localized('title'))->toBe('Judul');
});
