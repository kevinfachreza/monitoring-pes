<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Negara extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kawasan_id',
    ];

    public function kawasan(): BelongsTo
    {
        return $this->belongsTo(Kawasan::class);
    }

    public function targetBulanans(): HasMany
    {
        return $this->hasMany(TargetBulanan::class);
    }

    public function monitoringForms(): HasMany
    {
        return $this->hasMany(MonitoringForm::class);
    }

    public function targetTriwulans(): HasMany
    {
        return $this->hasMany(TargetTriwulan::class);
    }

    public function targetTahunans(): HasMany
    {
        return $this->hasMany(TargetTahunan::class);
    }
}
