<?php

// app/Core/Ports/DrivingPorts/ProductServiceInterface.php
namespace App\Core\Ports\DrivingPorts;

interface ProductServiceInterface
{
    public function create(array $data): array;
    public function find(int $id): ?array;
}