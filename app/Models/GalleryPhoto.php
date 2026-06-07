<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryPhoto extends Model {
    protected $guarded = [];

    public function scopeOrdered($q) { return $q->orderBy('order'); }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image, 'images/') || str_starts_with($this->image, 'http')) {
            return asset($this->image);
        }
        return Storage::disk('public')->url($this->image);
    }
}
