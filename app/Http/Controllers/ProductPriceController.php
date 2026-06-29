<?php

namespace App\Http\Controllers;

// use Auth;
use App\Product;
use App\User;
use App\WishList;
use App\HomeProductCategory;
use App\ProductCategory;
use App\Services\StorefrontCacheService;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB as FacadesDB;

class ProductPriceController extends Controller
{
    protected StorefrontCacheService $storefront;

    public function __construct(StorefrontCacheService $storefront)
    {
        parent::__construct();

        $this->storefront = $storefront;
    }

    public function product_price_range(Request $request)
    {
        $ammount_start = (int) $request->ammount_start;
        $ammount_end = (int) $request->ammount_end;
        if ($ammount_start) {
            $product = $this->storefrontProductQuery()->where('price', '>=', $ammount_start)
                ->where('price', '<=', $ammount_end)
                ->orderBy('price', 'asc')
                ->paginate(20);
            return view('front_end.pages.product_price_range')->with(compact('product'));
        } elseif ($ammount_end) {
            $product = $this->storefrontProductQuery()->where('price', '>=', $ammount_start)
                ->where('price', '<=', $ammount_end)
                ->orderBy('price', 'asc')
                ->paginate(20);
            return view('front_end.pages.product_price_range')->with(compact('product'));
        } else {
            $product = $this->storefrontProductQuery()->paginate(20);
            return view('front_end.pages.product_price_range')->with(compact('product'));
        }
    }
    public function product_low_high(Request $request)
    {
        $value_tyepe = $request->value_type;

        if ($value_tyepe == 'high_to_low') {
            $product = $this->storefrontProductQuery()
                ->orderBy('price', 'desc')
                ->paginate(20);
            return view('front_end.pages.product_price_range')->with(compact('product'));
        } elseif ($value_tyepe == 'low_to_high') {
            $product = $this->storefrontProductQuery()
                ->orderBy('price', 'asc')
                ->paginate(20);
            return view('front_end.pages.product_price_range')->with(compact('product'));
        } elseif ($value_tyepe == 'a_to_z') {
            $product = $this->storefrontProductQuery()
                ->orderBy('p_name', 'asc')
                ->paginate(20);
            return view('front_end.pages.product_price_range')->with(compact('product'));
        } elseif ($value_tyepe == 'z_to_a') {
            $product = $this->storefrontProductQuery()
                ->orderBy('p_name', 'desc')
                ->paginate(20);
            return view('front_end.pages.product_price_range')->with(compact('product'));
        } elseif ($value_tyepe == 0) {
            return false;
        }
    }

    public function product_subcat(Request $request)
    {
        $sub_cat_id = $request->sub_cat_id;
        $product = $this->storefrontProductQuery()
            ->where('sub_cat_id', $sub_cat_id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('front_end.pages.product_price_range')->with(compact('product'));
    }
    public function product_select_category($id)
    {
        $sub_cat_id = $id;
        $product = $this->storefrontProductQuery()
            ->where('sub_cat_id', $sub_cat_id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('front_end.pages.product')->with(compact('product'));
    }
    private function getCategoriesWithSubCategories()
    {
        return $this->storefront->categoryTree();
    }
    public function product_home_subcat(Request $request)
    {
        $home_sub_cat_id = $request->home_sub_cat_id;

        $group = Product::where('sub_cat_id', $home_sub_cat_id)
            ->where('status', '1')
            ->orderBy('created_at', 'desc')
            ->paginate(40);

        return view('front_end.pages.product_home_subcat')->with(compact('group'));
    }
    public function product_brand(Request $request)
    {
        $sub_brand_id = $request->sub_brand_id;
        $product = $this->storefrontProductQuery()
            ->where('brand', $sub_brand_id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('front_end.pages.product_price_range')->with(compact('product'));
    }

    public function wishlist_page()
    {
        // $value=WishList::orderBy('id','ASC')->get();
        // return view('front_end.pages.wishlist',compact('value'));
        return view('front_end.pages.wishlist');
    }

    public function wishlist_delete(Request $request)
    {
        if (Auth::user()) {
            $wishlist_id = $request->wishlist_id;
            $value = DB::table('wish_lists')
                ->where('status', 1)
                ->where('id', $wishlist_id);

            if ($value->delete()) {
                $list_itme = WishList::where('user_id', Auth::user()->id)->get();
                $countval = count($list_itme);
                $notification = array(
                    'message' => 'Product deleted successfully',
                );
                return [$countval, $notification];
            }
        }
    }

    public function home_product_subcat(Request $request)
    {
        $get_cat_product = $request->get_cat_product;
        $products = $this->storefrontProductQuery()
            ->where('sub_cat_id', $get_cat_product)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('front_end.pages.home_product_catshow')->with(compact('products'));
    }

    // use AuthenticatesUsers;
    public function addWishList(Request $request)
    {
        if (Auth::user()) {

            $already = WishList::where('user_id', Auth::user()->id)->where('product_id', $request->product_id)->get();
            // return ($already);
            // dd($already);
            if (count($already) > 0) {
                $list_itme = WishList::where('user_id', Auth::user()->id)->get();

                $notification = array(
                    'message' => 'Product already in wishlist',
                );
                $new = 0;
                return [count($list_itme), $notification, $new];
            } else {
                $slider = new WishList();
                $slider->product_id = $request->product_id;
                $slider->user_id = Auth::user()->id;
                $slider->save();

                $list_itme = WishList::where('user_id', Auth::user()->id)->get();
                $notification = array(
                    'message' => 'Product added wishlist successfully',
                );
                $new = 1;
                return [count($list_itme), $notification, $new];
            }
            // if($slider){return response()->json("success");}
        } else {
            $notification = array(
                'message' => 'Please Log In!!',
            );
            return ['not_login', $notification];
        }
    }
    public function addWishList_flash(Request $request)
    {
        if (Auth::user()) {

            $slider = new WishList();
            $slider->flash_id = $request->flash_id;
            $slider->user_id = Auth::user()->id;
            $slider->save();

            $list_itme = WishList::where('user_id', Auth::user()->id)->get();
            return count($list_itme);
            // if($slider){return response()->json("success");}
        } else {
            $notification = array(
                'message' => 'Please Log In!!',
            );
            return ['not_login', $notification];
        }
    }

    private function storefrontProductQuery(): Builder
    {
        return Product::query()
            ->select([
                'id',
                'slug',
                'cat_id',
                'sub_cat_id',
                'p_name',
                'price',
                'bundle_price',
                'brand',
                'unit',
                'image',
                'status',
                'created_at',
            ])
            ->where('status', 1)
            ->with([
                'brandRelation:id,brand',
                'unitRelation:id,unit',
            ]);
    }
}
