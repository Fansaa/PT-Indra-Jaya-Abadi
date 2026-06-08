<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use App\Observers\EquipmentObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class Equipment extends Model {
    use HasLocalizedFields, LogsActivity;

    protected static function booted(): void {
        static::observe(EquipmentObserver::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['id', 'created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('equipment');
    }
    protected $table = 'equipment';
    protected $fillable = ['name_id', 'name_en', 'description_id', 'description_en', 'type', 'image', 'specs', 'available'];
    protected $casts = ['specs' => 'array', 'available' => 'boolean'];

    public function getImageUrlAttribute(): string
    {
        $image = $this->image ?? '';
        if (!$image) return asset('images/alat-berat.jpg');
        if (str_starts_with($image, 'javascript:') || str_starts_with($image, 'data:')) {
            return asset('images/alat-berat.jpg');
        }
        if (str_starts_with($image, 'images/') || str_starts_with($image, 'http')) {
            return asset($image);
        }
        return Storage::disk('public')->url($image);
    }
}
