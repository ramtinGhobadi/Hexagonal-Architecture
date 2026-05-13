<?php 

// app/Adapters/Primary/Http/ProductController.php
namespace App\Adapters\Primary\Http;

use App\Core\Ports\DrivingPorts\ProductServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController
{
    public function __construct(
        private ProductServiceInterface $productService
    ) {}

    public function store(Request $request): JsonResponse
    {
        try {
            $product = $this->productService->create($request->all());
            return response()->json($product, 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal error'], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        $product = $this->productService->find($id);
        
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        
        return response()->json($product);
    }
}