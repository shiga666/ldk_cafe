<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * List all products (public)
     */
    public function index()
    {
        $products = $this->productService->getAllProducts();

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved.',
            'data' => ProductResource::collection($products),
        ]);
    }

    /**
     * Get single product (public)
     */
    public function show($id)
    {
        $product = $this->productService->getProductById($id);

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved.',
            'data' => new ProductResource($product),
        ]);
    }

    /**
     * Create product (admin only)
     */
    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->createProduct($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Product created.',
            'data' => new ProductResource($product),
        ], 201);
    }

    /**
     * Update product (admin only)
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product = $this->productService->updateProduct($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Product updated.',
            'data' => new ProductResource($product),
        ]);
    }

    /**
     * Delete product (admin only)
     */
    public function destroy($id)
    {
        $this->productService->deleteProduct($id);

        return response()->json([
            'success' => true,
            'message' => 'Product deleted.',
        ]);
    }
}
