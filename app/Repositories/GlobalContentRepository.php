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
     * Get Partial by id
     *
     * @param int $id
     * @return Builder|Model|null
     */
    public function findById(int $id) : Builder|Model|null
    {
        return Partials::with([
            'partialContents' => function ($query) {
                $query->select(self::GET_GLOBAL_CONTENT_PARTIAL_CONTENT_FIELDS);
            }
        ])
            ->where('id', $id)
            ->first(self::GET_GLOBAL_CONTENT_PARTIAL_FIELDS);
    }

    /**
     * Get Partial by title
     *
     * @param string $title
     * @return Builder|Model|null
     */
    public function findByTitle(string $title) : Builder|Model|null
    {
        return Partials::with([
            'partialContents' => function ($query) {
                $query->select(self::GET_GLOBAL_CONTENT_PARTIAL_CONTENT_FIELDS);
            }
        ])
            ->where('partial_title', Helper::formatString($title))
            ->first(self::GET_GLOBAL_CONTENT_PARTIAL_FIELDS);
    }

    // TODO - no need to creat for now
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
