<?php

namespace App\Http\Controllers;

use App\AddBanner;
use App\Services\StorefrontCacheInvalidator;
use Illuminate\Http\Request;
use Session;

class AddBannerController extends Controller
{
    protected StorefrontCacheInvalidator $cacheInvalidator;

    public function __construct(StorefrontCacheInvalidator $cacheInvalidator)
    {
        $this->cacheInvalidator = $cacheInvalidator;
    }

    public function index()
    {

        $addBanners = AddBanner::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.addbanner.addbanner', compact('addBanners'));
    }

    public function storeAddbanner(Request $request)
    {
        // $this->validate($request,[
        //     'addbanner_image' => 'required',
        // ]);

        $addbanner = new AddBanner();
        $addbanner->add_url = $request->url;
        $addbanner->type = $request->type;
        $addbanner->size = $request->size;
        $addbanner->target = $request->target;
        $addbanner->status = $request->status;

        if ($request->hasFile('addbanner_image')) {
            $image = $request->file('addbanner_image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/add'), $filename);
            $addbanner->addbanner_image = $filename;
        }

        $addbanner->save();
        $this->cacheInvalidator->clearMarketingContent();
        Session::flash('success', 'Add Created Successfully');
        return back();
    }

    public function editAdd($id)
    {
        $editadd = AddBanner::find($id);
        return view('admin.pages.addbanner.editadd', compact('editadd'));
    }

    public function updateAdd(Request $request, $id)
    {
        $addbanner = AddBanner::find($id);
        $addbanner->status = $request->status;
        $addbanner->add_url = $request->url;
        $addbanner->target = $request->target;
        $addbanner->type = $request->type;
        $addbanner->size = $request->size;

        if ($request->hasFile('addbanner_image')) {
            if (file_exists($addbanner->addbanner_image)) {
                @unlink($addbanner->addbanner_image);
            }
            $image = $request->file('addbanner_image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/add'), $filename);
            $addbanner->addbanner_image = $filename;
        }

        $addbanner->save();
        $this->cacheInvalidator->clearMarketingContent();
        Session::flash('success', 'Add Updated Successfully');
        return redirect()->route('addbanner');
    }

    public function deleteAdd($id)
    {
        $addbanner = AddBanner::find($id);
        if (file_exists($addbanner->addbanner_image)) {
            @unlink($addbanner->addbanner_image);
        }
        $addbanner->delete();
        $this->cacheInvalidator->clearMarketingContent();
        Session::flash('success', 'Add Deleted Successfully');
        return back();
    }
}
