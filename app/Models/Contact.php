<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class Contact extends Model {
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'read_at'];
    protected $casts = ['read_at' => 'datetime'];
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['id', 'created_at', 'updated_at', 'read_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('contact');
    }
}
