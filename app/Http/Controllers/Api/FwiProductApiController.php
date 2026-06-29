<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Product;
use Illuminate\Http\Request;

class FwiProductApiController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 50);
        $products = Product::query()
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        $products->getCollection()->transform(function ($product) {
            return $this->formatProduct($product);
        });

        return response()->json([
            'data' => $products,
        ]);
    }

    public function show($id)
    {
        $product = Product::where('id', $id)
            ->where('status', 1)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'data' => $this->formatProduct($product),
        ]);
    }

    private function formatProduct($product)
    {
        $images = json_decode($product->image, true);

        $category = \App\ProductCategory::find($product->cat_id);
        $subCategory = \App\Subcategory::find($product->sub_cat_id);

        if (!is_array($images)) {
            $images = [];
        }

        $imageUrls = collect($images)->map(function ($image) {
            return asset('images/product/' . $image);
        })->values();

        return [
            'source_product_id' => $product->id,
            'unique_id' => 'FWI-' . $product->id,

            'category' => $category ? [
                'source_id' => $category->id,
                'name' => $category->cat_name,
                'slug' => \Illuminate\Support\Str::slug($category->cat_name),
                'description' => $category->cat_description,
            ] : null,

            'sub_category' => $subCategory ? [
                'source_id' => $subCategory->id,
                'name' => $subCategory->name,
                'slug' => \Illuminate\Support\Str::slug($subCategory->name),
                'description' => $subCategory->description,
            ] : null,

            'product_name' => $product->p_name,
            'slug' => $product->slug,

            'description' => $product->p_description,
            'meta_description' => $product->meta_description,
            'additional_info' => $product->additional_info,

            'source_price' => (float) $product->price,
            'bundle_price' => (float) $product->bundle_price,
            'min_quantity' => (int) $product->min_quientity,

            'brand_id' => $product->brand,
            'model_name' => $product->model,
            'tags' => $product->tags,

            'images' => $imageUrls,
            'image' => $imageUrls->first(),

            'status' => $product->status,
            'source_updated_at' => $product->updated_at,
        ];
    }
}
