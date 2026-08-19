<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * @group Products
 *
 * APIs for managing products
 */

class ProductController extends Controller
{
    /**
     * Get All Products
     *
     * This API returns a list of all products.
     *
     * @authenticated
     *
     * @response 200 [
     *      {
     *          "id": 1,
     *          "productName": "Banana",
     *          "productPrice": "$12",
     *          "discountedPrice": "$10.8",
     *          "discount": "$1.2"
     *      },
     *      {
     *          "id": 2,
     *          "productName": "Apple",
     *          "productPrice": "$5",
     *          "discountedPrice": "$4.5",
     *          "discount": "$0.5"
     *      }
     *  ]
     */
    public function index(): JsonResponse
    {
        try {
            $products = ProductResource::collection(Product::paginate(10));
            return response()->json($products, 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create Product
     *
     * This API creates a new product.
     *
     * @authenticated
     *
     * @response 201 {
     *      "id": 1,
     *      "productName": "Banana",
     *      "productPrice": "$12",
     *      "discountedPrice": "$10.8",
     *      "discount": "$1.2"
     *  }
     *
     * @throws \Throwable
     */
    public function store(ProductRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $product = Product::create([
                ...$request->validated(),
                'user_id' => $request->user()->id,
            ]);
            DB::commit();
            return response()->json(new ProductResource($product), 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get Single Product
     *
     * This API returns a specific product by ID.
     *
     * @authenticated
     *
     * @response 200 {
     *      "id": 1,
     *      "productName": "Banana",
     *      "productPrice": "$12",
     *      "discountedPrice": "$10.8",
     *      "discount": "$1.2"
     *  }
     *
     */
    public function show(Product $product): JsonResponse
    {
        try {
            $product = new ProductResource($product);
            return response()->json($product, 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update Product
     *
     * This API updates an existing product by ID.
     *
     * @authenticated
     *
     * @response 200 {
     *      "id": 1,
     *      "productName": "Yellow Banana",
     *      "productPrice": "$15",
     *      "discountedPrice": "$13.5",
     *      "discount": "$1.5"
     *  }
     *
     * @throws \Throwable
     */
    public function update(ProductRequest $request, Product $product): JsonResponse
    {
        Gate::authorize('update', $product);

        DB::beginTransaction();
        try {
            $product->update($request->validated());
            DB::commit();
            return response()->json(new ProductResource($product), 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete Product
     *
     * This API deletes a specific product by ID.
     *
     * @authenticated
     *
     * @response 204 {}
     *
     * @throws \Throwable
     */
    public function destroy(Product $product): Response|JsonResponse
    {
        Gate::authorize('delete', $product);

        DB::beginTransaction();
        try {
            $product->delete();
            DB::commit();
            return response()->noContent();
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
