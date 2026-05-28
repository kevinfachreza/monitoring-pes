<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitoringForm extends Model
{
    use HasFactory;

    protected $table = 'forms';

    protected $fillable = [
        'user_id',
        'tgl_form',
        'negara_id',
        'jenis',
        'file_upload_path',
    ];

    protected function casts(): array
    {
        return [
            'tgl_form' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function negara(): BelongsTo
    {
        return $this->belongsTo(Negara::class);
    }
}
