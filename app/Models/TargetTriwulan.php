<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetTriwulan extends Model
{
    use HasFactory;

    protected $fillable = [
        'negara_id',
        'tahun',
        'tw1_wisman',
        'tw1_non_wisman',
        'tw2_wisman',
        'tw2_non_wisman',
        'tw3_wisman',
        'tw3_non_wisman',
        'tw4_wisman',
        'tw4_non_wisman',
    ];

    public function negara(): BelongsTo
    {
        return $this->belongsTo(Negara::class);
    }
}
