<?php

namespace App\Models;

// Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageSections extends Model
{
    use HasFactory;

    protected $fillable = [
//        'page_id',
//        'section_title',
//        'section_order',
    ];

    /**
     * Relationship to Page Model.
     * - A PageSections belongs to a Page
     *
     * @return BelongsTo
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Pages::class);
    }

    /**
     * Relationship to sectionContents Model.
     * - A PageSections has many SectionContents
     *
     * @return HasMany
     */
    public function sectionContents(): HasMany
    {
        return $this->hasMany(SectionContents::class, 'section_id');
    }
}
