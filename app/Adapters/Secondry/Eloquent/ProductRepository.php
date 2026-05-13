<?php 

// app/Adapters/Secondary/Eloquent/ProductRepository.php
namespace App\Adapters\Secondary\Eloquent;

use App\Core\Domain\Product;
use App\Core\Ports\DrivenPorts\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    public function save(Product $product): Product
    {
        // تبدیل Core Product به Eloquent Model
        $model = ProductModel::updateOrCreate(
            ['id' => $product->getId()],
            [
                'name' => $product->getName(),
                'price' => $product->getPrice(),
                'stock' => $product->getStock(),
            ]
        );

        // return Product Core by new ID 
        return new Product(
            $model->id,
            $model->name,
            $model->price,
            $model->stock
        );
    }

    public function findById(int $id): ?Product
    {
        $model = ProductModel::find($id);
        
        if (!$model) {
            return null;
        }

        return new Product(
            $model->id,
            $model->name,
            $model->price,
            $model->stock
        );
    }
}