<?php

namespace App\Models;

// Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartialContents extends Model
{
    use HasFactory;

    protected $fillable = [
//        'partial_id',
//        'content',
    ];

    /**
     * Relationship to partial Model.
     * - A partialContent belong to a partial
     *
     * @return BelongsTo
     */
    public function partial(): BelongsTo
    {
        return $this->belongsTo(Partials::class);
    }
}
