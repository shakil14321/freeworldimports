<?php

namespace App\Http\Controllers;

use App\ProductCategory;
use App\CountingOffer;
use App\AllBid;
use App\Brand;
use App\Cart;
use App\Dealsanddeal;
use App\DealsAndDeals;
use App\Delevery_Address;
use App\Menu;
use App\Models\Product as ModelsProduct;
use App\Product;
use App\Subcategory;
use App\Unit;
use App\User;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Str;
use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;

class DealsAndDealsController extends Controller
{
    //
    public function index()
    {
        $category = ProductCategory::all();

        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;
        if ($group_id == 1) {
            $product = Product::where('deals&deals', '=', NULL)->orderBy('created_at', 'DESC')->get();

            // $counting_offer_product = CountingOffer::orderBy('created_at', 'DESC')->get();

            $deals_and_deals = DB::table('dealsanddeals')
                ->join('products', 'dealsanddeals.product_id', 'products.id')
                // ->join('product_categories', 'counting_offers.category_id', 'product_categories.id')
                ->select('dealsanddeals.*', 'products.p_name', 'products.price', 'products.p_quientity', 'products.status')
                ->orderBy('dealsanddeals.created_at', 'DESC')
                ->paginate(10);

            // return response()->json($counting_offer_product);

        } else {
            return redirect('404');
        }

        $unit = Unit::all();
        $subCategory = Subcategory::all();
        $brand = Brand::all();

        $edit = Product::where('p_name', 'Hixsee Camera')->where('price', '12')->get();


        return view('admin.pages.deals&deals.index', compact('deals_and_deals'))->withProductCategory($category)->withProduct($product)->withUnit($unit)->withSubCategory($subCategory)->withBrand($brand);
    }
    public function dealsAndDealsStore(Request $request)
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


            DB::table('dealsanddeals')->insert([
                'product_id' => $data->id,
                'user_id' => $creator,
            ]);

            // Product::find($data->id)->update([
            //     'counting_offer' => 1
            // ]);
            DB::table('products')
                ->where('id', $data->id)
                ->update([
                    'deals&deals' => 1
                ]);
        }
        return redirect('pages/deals_and_deals');
        // return response()->json($data);

    }

    public function dealsAndDealsDelete($id)
    {

        $product = Dealsanddeal::find($id);
        // return response()->json($product->product_id);

        if (isset($product)) {
            $product->delete();
            DB::table('products')
                ->where('id', $product->product_id)
                ->update([
                    'deals&deals' => NULL
                ]);
            Session::flash('success', ' Deals & Deals Product Deleted Successfully');
            return back();
        } else {
            Session::flash('success', ' Deals & Deals Product Deleted Failed');
            return back();
        }
        DB::table('products')
            ->where('id', $product->product_id)
            ->update([
                'deals&deals' => NULL
            ]);
    }
    public function dealsandsteals_heading_index()
    {
        $deslheading = DB::table('dealsandsteleas_heading')
            ->get();
        return view('admin.pages.dandsheading.index', compact('deslheading'));
    }
    public function dealsandsteals_heading_store(Request $request)
    {
        DB::table('dealsandsteleas_heading')->insert([
            'name' => $request->name
        ]);
        return back();
    }

    public function dealsandsteals_heading_edit(Request $request, $id)
    {
        $data = DB::table('dealsandsteleas_heading')
            ->select('dealsandsteleas_heading.*')
            ->where('id', $id)
            ->first();
        return view('admin.pages.dandsheading.edit', compact('data'));
    }
    public function dealsandsteals_heading_update(Request $request)
    {
        DB::table('dealsandsteleas_heading')
            ->where('id', $request->id)
            ->update([
                'name' => $request->name
            ]);
        return back();
    }
}
