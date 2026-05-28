<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetBulanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'negara_id',
        'tahun',
        'jan_wisman',
        'jan_non_wisman',
        'feb_wisman',
        'feb_non_wisman',
        'mar_wisman',
        'mar_non_wisman',
        'apr_wisman',
        'apr_non_wisman',
        'mei_wisman',
        'mei_non_wisman',
        'jun_wisman',
        'jun_non_wisman',
        'jul_wisman',
        'jul_non_wisman',
        'agu_wisman',
        'agu_non_wisman',
        'sep_wisman',
        'sep_non_wisman',
        'okt_wisman',
        'okt_non_wisman',
        'nov_wisman',
        'nov_non_wisman',
        'des_wisman',
        'des_non_wisman',
    ];

    public function negara(): BelongsTo
    {
        return $this->belongsTo(Negara::class);
    }
}
