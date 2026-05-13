<?php

// app/Core/UseCases/CreateProductUseCase.php
namespace App\Core\UseCases;

use App\Core\Domain\Product;
use App\Core\Ports\DrivingPorts\ProductServiceInterface;
use App\Core\Ports\DrivenPorts\ProductRepositoryInterface;

class CreateProductUseCase implements ProductServiceInterface
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function create(array $data): array
    {
        // validation
        if ($data['price'] <= 0) {
            throw new \InvalidArgumentException("Price must be positive");
        }
        
        if ($data['stock'] < 0) {
            throw new \InvalidArgumentException("Stock cannot be negative");
        }

        // create core
        $product = new Product(
            null,
            $data['name'],
            $data['price'],
            $data['stock']
        );

        // save by Driven Port
        $savedProduct = $this->productRepository->save($product);

        // return data
        return $savedProduct->toArray();
    }

    public function find(int $id): ?array
    {
        $product = $this->productRepository->findById($id);
        return $product?->toArray();
    }
}