<?php

namespace App\Models;

// Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partials extends Model
{
    use HasFactory;

    protected $fillable = [
//        'partial_title',
    ];

    /**
     * Relationship to partialContents Model.
     * - A partial has many partialContents
     *
     * @return HasMany
     */
    public function partialContents(): HasMany
    {
        return $this->hasMany(PartialContents::class, 'partial_id');
    }
}
