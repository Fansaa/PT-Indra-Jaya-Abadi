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
    // contract_amount kept as string: values in (2^31, 2^32) bind as signed int via
    // native PDO prepares and get rejected by the unsigned column. String binding avoids it.
    protected $casts = ['contract_amount' => 'string', 'sort_order' => 'integer'];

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
