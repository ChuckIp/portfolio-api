<?php

namespace App\Models;

// Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectionContents extends Model
{
    use HasFactory;

    protected $fillable = [
//        'section_id',
//        'content_title',
//        'content_text'
    ];

    /**
     * Relationship to PageSections Model.
     * - A SectionContent belongs to a PageSection
     *
     * @return BelongsTo
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSections::class);
    }
}
