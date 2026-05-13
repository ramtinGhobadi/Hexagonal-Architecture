<?php

// app/Core/Ports/DrivenPorts/ProductRepositoryInterface.php
namespace App\Core\Ports\DrivenPorts;

use App\Core\Domain\Product;

interface ProductRepositoryInterface
{
    public function save(Product $product): Product;
    public function findById(int $id): ?Product;
}