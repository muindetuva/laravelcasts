<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    /**
     * Scope a query to only include released courses.
     *
     * @method static \Illuminate\Database\Eloquent\Builder|static released()
     */
    public function scopeReleased(Builder $query): Builder
    {
        return $query->whereNotNull('released_at');
    }

    public $casts = [
        'learnings' => 'array',
    ];

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }
}
