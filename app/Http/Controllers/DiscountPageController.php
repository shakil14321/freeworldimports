<?php

namespace App\Http\Controllers;

use App\AboutOne;
use App\AboutThree;
use App\AboutTwo;
use App\Blog;
use App\Faq;
use App\Menu;
use App\Product;
use App\ProductCategory;
use App\Service;
use App\Submenu;
use App\Terms;
use App\Testimonial;
use DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Session;

class DiscountPageController extends Controller
{
    public function bigsale_discount_page()
    {
        $discountedProductIds = DB::table('discount_products')
            ->orderByDesc('created_at')
            ->pluck('pro_id')
            ->filter()
            ->unique()
            ->values();

        $product = $this->discountedProductsQuery($discountedProductIds)
            ->latest('products.id')
            ->paginate(40);

        return view('front_end.pages.product', [
            'product' => $product,
        ]);
    }

    public function discount_product_page(Request $request, $discount)
    {
        $discountedProductIds = DB::table('discount_products')
            ->where('discount_rate', $discount)
            ->orderByDesc('created_at')
            ->pluck('pro_id')
            ->filter()
            ->unique()
            ->values();

        $product = $this->discountedProductsQuery($discountedProductIds)
            ->latest('products.created_at')
            ->paginate(20);

        return view('front_end.pages.product', [
            'product' => $product,
            'selectedDiscount' => $discount,
        ]);
    }

    private function discountedProductsQuery($discountedProductIds)
    {
        $ids = collect($discountedProductIds)
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->values();

        if ($ids->isEmpty()) {
            return Product::query()
                ->select([
                    'products.id',
                    'products.slug',
                    'products.p_name',
                    'products.price',
                    'products.bundle_price',
                    'products.brand',
                    'products.unit',
                    'products.image',
                    'products.status',
                ])
                ->with([
                    'brandRelation:id,brand',
                    'unitRelation:id,unit',
                ])
                ->whereRaw('1 = 0');
        }

        return Product::query()
            ->select([
                'products.id',
                'products.slug',
                'products.p_name',
                'products.price',
                'products.bundle_price',
                'products.brand',
                'products.unit',
                'products.image',
                'products.status',
            ])
            ->with([
                'brandRelation:id,brand',
                'unitRelation:id,unit',
            ])
            ->where('products.status', 1)
            ->whereIn('products.id', $ids->all());
    }
}
