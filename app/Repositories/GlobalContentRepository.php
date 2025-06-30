<?php
namespace App\Repositories;

// Models
use App\Models\Partials;

// Helpers
use App\Helpers\Helper;

// Laravel
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class GlobalContentRepository
{
    // Fields to get from the DB
    const GET_GLOBAL_CONTENT_PARTIAL_FIELDS = [
        'id',
        'partial_title',
    ];

    const GET_GLOBAL_CONTENT_PARTIAL_CONTENT_FIELDS = [
        'id',
        'partial_id',
        'content',
    ];

    /**
     * Get all Partials and their contents
     *
     * @return Builder[]|Collection
     */
    public function all() : Builder|Collection
    {
        return Partials::with([
            'partialContents' => function ($query) {
                $query->select(self::GET_GLOBAL_CONTENT_PARTIAL_CONTENT_FIELDS);
            }
        ])->get(self::GET_GLOBAL_CONTENT_PARTIAL_FIELDS);
    }

    /**
     * Get Partial by attribute
     *
     * @param string $attribute
     * @param string|int $attributeValue
     * @return Builder|Model|null
     */
    public function find(string $attribute, string|int $attributeValue) : Builder|Model|null
    {
        return Partials::with([
            'partialContents' => function ($query) {
                $query->select(self::GET_GLOBAL_CONTENT_PARTIAL_CONTENT_FIELDS);
            }
        ])
            ->where(Helper::formatString($attribute), Helper::formatString($attributeValue))
            ->first(self::GET_GLOBAL_CONTENT_PARTIAL_FIELDS);
    }

    // TODO - no need to create for now
//    public function create(array $data)
//    {
//        return;
//    }

    // TODO - no need to update for now
//    public function update(int $id, array $data)
//    {
//        return;
//    }

    // TODO - no need to delete for now
//    public function delete(int $id)
//    {
//        return;
//    }
}
