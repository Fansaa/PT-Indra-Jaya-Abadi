<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Equipment extends Model {
    use HasLocalizedFields;
    protected $table = 'equipment';
    protected $guarded = [];
    protected $casts = ['specs' => 'array', 'available' => 'boolean'];

    public function getImageUrlAttribute(): string
    {
        if (!$this->image) return asset('images/alat-berat.jpg');
        if (str_starts_with($this->image, 'images/') || str_starts_with($this->image, 'http')) {
            return asset($this->image);
        }
        return Storage::disk('public')->url($this->image);
    }
}
