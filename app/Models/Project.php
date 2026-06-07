<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use App\Observers\ProjectObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model {
    use HasFactory, HasLocalizedFields;
    protected $guarded = [];
    protected $casts = ['images' => 'array', 'featured' => 'boolean',
        'start_date' => 'date', 'end_date' => 'date'];

    protected static function booted(): void {
        static::observe(ProjectObserver::class);
        static::saving(function (Project $p) {
            if (empty($p->slug)) $p->slug = Str::slug($p->title_id).'-'.Str::random(5);
        });
    }
    public function scopeFeatured($q) { return $q->where('featured', true); }

    public function getFirstImageUrlAttribute(): string
    {
        $first = collect($this->images)->first();
        if (!$first) return asset('images/alat-berat.jpg');
        return str_starts_with($first, 'images/')
            ? asset($first)
            : asset('storage/' . $first);
    }
    public function getRouteKeyName(): string { return 'slug'; }
}
