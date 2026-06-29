<?php

namespace App\Http\Controllers;

use App\CountingOffer;
use App\ProductCategory;
use App\AllBid;
use App\AuctionProductBid;
use App\Brand;
use App\Cart;
use App\Delevery_Address;
use App\Menu;
use App\Models\Product as ModelsProduct;
use App\Product;
use App\Subcategory;
use App\Services\StorefrontCacheInvalidator;
use App\Unit;
use App\User;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Str;
use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;

class CountingOfferProductController extends Controller
{
    //Show all product
    public function index()
    {
        $category = ProductCategory::all();

        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;
        if ($group_id == 1) {
            $product = Product::where('counting_offer', '=', NULL)->orderBy('created_at', 'DESC')->get();

            // $counting_offer_product = CountingOffer::orderBy('created_at', 'DESC')->get();

            $counting_offer_product = DB::table('counting_offers')
                ->join('products', 'counting_offers.product_id', 'products.id')
                ->join('product_categories', 'counting_offers.category_id', 'product_categories.id')
                ->select('counting_offers.*', 'products.p_name', 'products.price', 'products.p_quientity', 'products.status', 'product_categories.cat_name')
                ->orderBy('counting_offers.created_at', 'DESC')
                ->paginate(10);
            // return response()->json($counting_offer_product);

        } else {
            return redirect('404');
        }

        $unit = Unit::all();
        $subCategory = Subcategory::all();
        $brand = Brand::all();

        $edit = Product::where('p_name', 'Hixsee Camera')->where('price', '12')->get();


        return view('admin.pages.counting_offer.index', compact('counting_offer_product'))->withProductCategory($category)->withProduct($product)->withUnit($unit)->withSubCategory($subCategory)->withBrand($brand);
    }

    public function countingOfferStore(Request $request)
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


            CountingOffer::insert([
                'product_id' => $data->id,
                'category_id' => $data->cat_id,
                'subcategory_id' => $data->sub_cat_id,
                'brand_id' => $data->brand,
                'user_id' => $creator,
                'product_id' => $data->id,
                // 'created_at' => Carbon::now()
            ]);

            // Product::find($data->id)->update([
            //     'counting_offer' => 1
            // ]);
            DB::table('products')
                ->where('id', $data->id)
                ->update([
                    'counting_offer' => 1
                ]);
        }

        app(StorefrontCacheInvalidator::class)->clearCatalog();

        return redirect('pages/counting_offer_product');
        // return response()->json($data);

    }


    public function countingOfferDelete($id)
    {

        $product = CountingOffer::find($id);
        // return response()->json($product->product_id);

        if (isset($product)) {
            AuctionProductBid::where('product_id', $product->product_id)->delete();
            $product->delete();
            DB::table('products')
                ->where('id', $product->product_id)
                ->update([
                    'counting_offer' => NULL
                ]);

            app(StorefrontCacheInvalidator::class)->clearCatalog();

            Session::flash('success', ' Counting Offer Product Deleted Successfully');
            return back();
        } else {
            Session::flash('success', ' Counting Offer Product Deleted Failed');
            return back();
        }
        DB::table('products')
            ->where('id', $product->product_id)
            ->update([
                'counting_offer' => NULL
            ]);
    }

    public function countingOfferTimeSet(Request $request)
    {
        // return response()->json($request);

        $start_date = $request->start_date;
        $start_time = $request->start_time;
        $end_date = $request->end_date;
        $end_time = $request->end_time;

        $start_date_time = $start_date . " " . $start_time;
        $end_date_time = $end_date . " " . $end_time;

        DB::table('counting_offers')
            ->where('id', $request->id)
            ->update([
                'offer_title' => $request->offer_title,
                'offer_sub_title' => $request->offer_sub_title,
                'start' => $start_date_time,
                'end' => $end_date_time,
            ]);

        app(StorefrontCacheInvalidator::class)->clearCatalog();

        // return response()->json($start_date_time);
        return back();
    }
    
    public function bid_place(Request $request)
    {
        //AuctionProductBid
        $exist = DB::table('auction_product_bids')->where('product_id', $request->product_id)->where('user_id', $request->user_id)->first();
        if (isset($exist)) {
            DB::table('auction_product_bids')->where('product_id', $request->product_id)->where('user_id', $request->user_id)->update(['bid_price' => $request->bid_price]);
        } else {
            DB::table('auction_product_bids')->insert(['product_id' => $request->product_id, 'user_id' => $request->user_id, 'bid_price' => $request->bid_price]);
        }

        return response()->json(['status' => 200]);
    }

    public function biddingList()
    {
        $biddingList = AuctionProductBid::with('product', 'user')->paginate(10);

        // return response()->json($biddingList);
        return view('admin.pages.counting_offer.bidding_list', compact('biddingList'));
    }
}
