<?php

namespace App\Services;

use App\Http\Requests\GetGlobalContentRequest;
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
     * @param GetGlobalContentRequest $request
     * @return Builder|Collection|Model|null
     */
    public function resolveGlobalContent(GetGlobalContentRequest $request): Builder|Collection|Model|null
    {
        if ($request->input('id')) {
            $attribute = 'id';
            $attributeValue = $request->input('id');
        } else if ($request->input('partial')) {
            $attribute = 'partial_title';
            $attributeValue = $request->input('partial');
        } else {
            $attribute = null;
            $attributeValue = null;
        }

        if ($attribute && $attributeValue) {
            return $this->getGlobalContentByAttribute($attribute, $attributeValue);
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
     * @param string $attribute
     * @param string|int $attributeValue
     * @return Builder|Model|null
     */
    private function getGlobalContentByAttribute(string $attribute, string|int $attributeValue): Builder|Model|null
    {
        return $this->globalContentRepo->find($attribute, $attributeValue);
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
