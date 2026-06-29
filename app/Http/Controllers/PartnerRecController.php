<?php

namespace App\Http\Controllers;

use App\ProductCategory;
use App\Brand;
use App\PartnerRec;
use App\Product;
use App\Subcategory;
use App\Unit;
use DB;
use Session;
use Illuminate\Http\Request;

class PartnerRecController extends Controller
{
    //
    public function index()
    {
        $category = ProductCategory::all();

        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;
        if ($group_id == 1) {
            $product = Product::where('partners_rec', '=', NULL)->orderBy('created_at', 'DESC')->get();

            // $counting_offer_product = CountingOffer::orderBy('created_at', 'DESC')->get();

            $partner_recs = DB::table('partner_recs')
                ->join('products', 'partner_recs.product_id', 'products.id')
                // ->join('product_categories', 'counting_offers.category_id', 'product_categories.id')
                ->select('partner_recs.*', 'products.p_name', 'products.price', 'products.p_quientity', 'products.status')
                ->orderBy('partner_recs.created_at', 'DESC')
                ->paginate(10);

            // return response()->json($counting_offer_product);

        } else {
            return redirect('404');
        }

        $unit = Unit::all();
        $subCategory = Subcategory::all();
        $brand = Brand::all();

        $edit = Product::where('p_name', 'Hixsee Camera')->where('price', '12')->get();


        return view('admin.pages.partner_rec.index', compact('partner_recs'))->withProductCategory($category)->withProduct($product)->withUnit($unit)->withSubCategory($subCategory)->withBrand($brand);
    }
    public function partnerRecStore(Request $request)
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


            DB::table('partner_recs')->insert([
                'product_id' => $data->id,
                'user_id' => $creator,
            ]);

            // Product::find($data->id)->update([
            //     'counting_offer' => 1
            // ]);
            DB::table('products')
                ->where('id', $data->id)
                ->update([
                    'partners_rec' => 1
                ]);
        }
        return redirect('pages/partner_recs');
        // return response()->json($data);

    }

    public function partnerRecsDelete($id)
    {

        $product = PartnerRec::find($id);
        // return response()->json($product->product_id);

        if (isset($product)) {
            $product->delete();
            DB::table('products')
                ->where('id', $product->product_id)
                ->update([
                    'partners_rec' => NULL
                ]);
            Session::flash('success', ' Partner Rec Product Deleted Successfully');
            return back();
        } else {
            Session::flash('success', ' Partner Rec Product Deleted Failed');
            return back();
        }
        DB::table('products')
            ->where('id', $product->product_id)
            ->update([
                'partners_rec' => NULL
            ]);
    }
}
