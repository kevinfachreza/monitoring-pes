<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetTahunan extends Model
{
    use HasFactory;

    protected $fillable = [
        'negara_id',
        'tahun',
        'total',
    ];

    public function negara(): BelongsTo
    {
        return $this->belongsTo(Negara::class);
    }
}
