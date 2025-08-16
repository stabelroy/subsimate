<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'sector',
        'region',
        'max_amount_eur',
        'success_rate',
        'deadline',
        'source_url',
        'summary',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'success_rate' => 'float',
        'max_amount_eur' => 'integer',
    ];

    public function matches(): HasMany
    {
        return $this->hasMany(MatchResult::class);
    }
}
