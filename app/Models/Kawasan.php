<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Kawasan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
    ];

    public function negaras(): HasMany
    {
        return $this->hasMany(Negara::class);
    }
}
