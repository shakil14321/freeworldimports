<?php

namespace App\Http\Controllers;

use App\ProductCategory;
use App\Brand;
use App\PopularItem;
use App\Product;
use App\Subcategory;
use App\Unit;
use DB;
use Session;
use Illuminate\Http\Request;

class PopularItemsController extends Controller
{
    //
    public function index()
    {
        $category = ProductCategory::all();

        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;
        if ($group_id == 1) {
            $product = Product::where('popular_item', '=', NULL)->orderBy('created_at', 'DESC')->get();

            // $counting_offer_product = CountingOffer::orderBy('created_at', 'DESC')->get();

            $popular_items = DB::table('popular_items')
                ->join('products', 'popular_items.product_id', 'products.id')
                // ->join('product_categories', 'counting_offers.category_id', 'product_categories.id')
                ->select('popular_items.*', 'products.p_name', 'products.price', 'products.p_quientity', 'products.status')
                ->orderBy('popular_items.created_at', 'DESC')
                ->paginate(10);

            // return response()->json($counting_offer_product);

        } else {
            return redirect('404');
        }

        $unit = Unit::all();
        $subCategory = Subcategory::all();
        $brand = Brand::all();

        $edit = Product::where('p_name', 'Hixsee Camera')->where('price', '12')->get();


        return view('admin.pages.popular_item.index', compact('popular_items'))->withProductCategory($category)->withProduct($product)->withUnit($unit)->withSubCategory($subCategory)->withBrand($brand);
    }
    public function popularItemsStore(Request $request)
    {
        $request->validate([
            'checkbox' => 'required'
        ]);

        // $check = $request->all();


        $check = $request->checkbox;
        // return response()->json($check);

        for ($i = 0; $i < count($check); $i++) {
            $pro_id = (int)$check[$i];

            $data = DB::table('products')
                ->select('products.*')
                ->where('products.id', $pro_id)
                ->first();

            $creator = \Auth::user()->id;


            DB::table('popular_items')->insert([
                'product_id' => $data->id,
                'user_id' => $creator,
            ]);

            // Product::find($data->id)->update([
            //     'counting_offer' => 1
            // ]);
            DB::table('products')
                ->where('id', $data->id)
                ->update([
                    'popular_item' => 1
                ]);
        }
        return redirect('pages/popular_items');
        // return response()->json($data);

    }

    public function popularItemsDelete($id)
    {

        $product = PopularItem::find($id);
        // return response()->json($product->product_id);

        if (isset($product)) {
            $product->delete();
            DB::table('products')
                ->where('id', $product->product_id)
                ->update([
                    'popular_item' => NULL
                ]);
            Session::flash('success', ' Popular Item Product Deleted Successfully');
            return back();
        } else {
            Session::flash('success', ' Popular Item Product Deleted Failed');
            return back();
        }
        DB::table('products')
            ->where('id', $product->product_id)
            ->update([
                'popular_item' => NULL
            ]);
    }
}
