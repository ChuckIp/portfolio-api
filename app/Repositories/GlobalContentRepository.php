<?php
namespace App\Repositories;

class ProductRepository
{
    public function all()
    {
        return Product::all();
    }

    public function find(int $id)
    {
        return ;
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
