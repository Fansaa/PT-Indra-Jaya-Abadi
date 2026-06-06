<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model {
    use HasFactory, HasLocalizedFields;
    protected $guarded = [];
    protected $casts = ['images' => 'array', 'featured' => 'boolean',
        'start_date' => 'date', 'end_date' => 'date'];

    protected static function booted(): void {
        static::saving(function (Project $p) {
            if (empty($p->slug)) $p->slug = Str::slug($p->title_id).'-'.Str::random(5);
        });
    }
    public function scopeFeatured($q) { return $q->where('featured', true); }
    public function getRouteKeyName(): string { return 'slug'; }
}
