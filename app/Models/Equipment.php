<?php
namespace App\Models;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model {
    use HasLocalizedFields;
    protected $table = 'equipment';
    protected $guarded = [];
    protected $casts = ['specs' => 'array', 'available' => 'boolean'];
}
