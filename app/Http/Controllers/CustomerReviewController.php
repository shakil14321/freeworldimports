<?php

namespace App\Http\Controllers;

use App\Services\StorefrontCacheInvalidator;
use Illuminate\Http\Request;
use DB;

class CustomerReviewController extends Controller
{
    protected StorefrontCacheInvalidator $cacheInvalidator;

    public function __construct(StorefrontCacheInvalidator $cacheInvalidator)
    {
        parent::__construct();

        $this->cacheInvalidator = $cacheInvalidator;
    }

    //index 
    public function index()
    {
        $reviews = DB::table('reviews')->join('products', 'reviews.product_id', '=', 'products.id')->select('reviews.*', 'products.p_name as productName')->get();
        return view('admin.pages.customer-review.index', compact('reviews'));
    }
    //bulk delete 
    public function bulkDelete(Request $request)
    {
        $reviewId = $request->allReviewId;
        $reviewIds = $reviewId[0];
        $reviewIds = explode(',', $reviewIds);
        $countReview = count($reviewIds);
        for ($i = 0; $i < $countReview; $i++) {
            DB::table('reviews')->where('id', $reviewIds[$i])->delete();
        }

        $this->cacheInvalidator->clearResponses();

        return redirect()->back()->with('success', 'Review has been deleted successfully');
    }
    //delete
    public function delete(Request $request)
    {
        DB::table('reviews')->where('id', $request->deleteId)->delete();

        $this->cacheInvalidator->clearResponses();

        return redirect()->back()->with('success', 'Review has been deleted successfully');
    }
}
