<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\GalleryPhotoObserver;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class GalleryPhoto extends Model {
    protected $fillable = ['image', 'title', 'caption', 'category', 'order', 'created_at'];
    use LogsActivity;

    protected static function booted(): void {
        static::observe(GalleryPhotoObserver::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['id', 'created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('gallery');
    }

    public function scopeOrdered($q) { return $q->orderBy('order'); }

    public function getImageUrlAttribute(): string
    {
        $image = $this->image ?? '';
        if (str_starts_with($image, 'javascript:') || str_starts_with($image, 'data:')) {
            return asset('images/placeholder.jpg');
        }
        if (str_starts_with($image, 'images/') || str_starts_with($image, 'http')) {
            return asset($image);
        }
        return Storage::disk('public')->url($image);
    }
}
