<?php

namespace App\Models;

// Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pages extends Model
{
    use HasFactory;

    protected $fillable = [
//        'page_title',
    ];

    /**
     * Relationship to pageSections Model.
     * - A page has many pageSections
     *
     * @return HasMany
     */
    public function pageSections(): HasMany
    {
        return $this->hasMany(PageSections::class, 'page_id');
    }
}
