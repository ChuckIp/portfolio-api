<?php

namespace App\Services;

use App\Repositories\GlobalContentRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class GlobalContentService
{
    protected GlobalContentRepository $globalContentRepo;

    public function __construct(GlobalContentRepository $globalContentRepo)
    {
        $this->globalContentRepo = $globalContentRepo;
    }

    /**
     * Resolve the Global Content request to get the correct content
     *
     * @param int|null $id
     * @param string|null $title
     * @return Builder|Collection|Model|null
     */
    public function resolveGlobalContent(int|null $id, string|null $title): Builder|Collection|Model|null
    {
        if ($id) {
            return $this->getGlobalContentById($id);
        } elseif ($title) {
            return $this->getGlobalContentByTitle($title);
        } else {
            return $this->listGlobalContents();
        }
    }

    /**
     * Get all Global Content
     *
     * @return Builder|Collection|null
     */
    private function listGlobalContents(): Builder|Collection|null
    {
        return $this->globalContentRepo->all();
    }

    /**
     * Get global content by id
     *
     * @param int $id
     * @return Builder|Model|null
     */
    private function getGlobalContentById(int $id): Builder|Model|null
    {
        return $this->globalContentRepo->findById($id);
    }

    /**
     * Get global content by title
     *
     * @param string $title
     * @return Builder|Model|null
     */
    private function getGlobalContentByTitle(string $title) : Builder|Model|null
    {
        return $this->globalContentRepo->findByTitle($title);
    }

    // TODO: not needed yet
//    public function createProduct(array $data)
//    {
//        // Example business logic
//        if ($data['stock'] < 0) {
//            throw new \Exception('Stock cannot be negative.');
//        }
//
//        return $this->globalContentRepo->create($data);
//    }

    // TODO: not needed yet
//    public function updateProduct($id, array $data)
//    {
//        return $this->globalContentRepo->update($id, $data);
//    }

    // TODO: not needed yet
//    public function deleteProduct($id)
//    {
//        return $this->globalContentRepo->delete($id);
//    }
}
