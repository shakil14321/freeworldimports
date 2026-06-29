<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AboutOne;
use App\AboutTwo;
use App\AboutThree;
use App\Product;
use App\ProductCategory;
use Session;

class VposController extends Controller
{
    public function all_products()
    {
        $products = Product::select(['id', 'image', 'p_name', 'unit', 'price', 'min_quientity', 'bundle_price'])->where('status',1)->paginate(10);
        return $products;
    }
    
    public function categories()
    {
        $cats = ProductCategory::where('status',1)->paginate(10);
        return $cats;
    }
    
    public function category_products($id)
    {
        $products = Product::where('cat_id',$id)->select(['id', 'image', 'p_name', 'unit', 'price', 'min_quientity', 'bundle_price'])->where('status',1)->paginate(10);
        return $products;
    }

    public function get_products($id)
    {
        header("Access-Control-Allow-Origin:*");
        header("Contetnt-Type:application/json");

        $products = Product::where('id', $id)->select(['id', 'image', 'p_name', 'p_description', 'bundle_price'])->where('status',1)->first();
        return $products;
    }

    public function get_products_all_info($id)
    {
        header("Access-Control-Allow-Origin:*");
        header("Contetnt-Type:application/json");

        $products = Product::where('id', $id)->with('category', 'brand', 'unit')->where('status',1)->first();
        return $products;
    }
    
}
