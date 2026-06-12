<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class Experience extends Model {
    use HasLocalizedFields, LogsActivity;

    protected $fillable = ['description_id', 'description_en', 'contract_no',
        'period', 'owner', 'client', 'contract_amount', 'sort_order'];
    protected $casts = ['contract_amount' => 'integer', 'sort_order' => 'integer'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['id', 'created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('experience');
    }

    public function scopeOrdered($q) { return $q->orderBy('sort_order'); }
}
