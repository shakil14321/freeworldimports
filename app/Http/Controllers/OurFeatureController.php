<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\OurFeature;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Auth;
use Illuminate\Support\Facades\Storage;
use Session;

class OurFeatureController extends Controller

{
    public function index()
    {
        $our_feature = DB::table('our_features')->orderBy('id', 'desc')->get();
        return view('admin.pages.our_feature.index', compact('our_feature'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'feature_title' => 'required',
        ]);

        $add = new OurFeature;
        $add->usertype = Auth::user()->user_type;
        $add->feature_title = $request->feature_title;
        $add->feature_slug = Str::of($request->feature_title)->slug('-');
        $add->status = $request->status;
        $add->feature_url = $request->feature_url;
        if ($request->hasFile('feature_image')) {
            $image = $request->file('feature_image');
            $filename = time() . '.' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/Feature'), $filename);
            $add->feature_image = $filename;
        }

        $add->save();
        if ($add) {
            return back()->with('success', 'Feature Added Successfully');
        } else {
            return back()->with('error', 'Feature Added Failed');
        }
    }

    public function edit($id)
    {
        $data = OurFeature::find($id);
        return view('admin.pages.our_feature.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = OurFeature::find($id);

        $data->feature_title = $request->feature_title;
        $data->feature_url = $request->feature_url;
        $data->status = $request->status;
        $data->usertype = Auth::user()->user_type;
        if ($request->file('feature_image')) {
            $file = $request->file('feature_image');
            @unlink(public_path('/images/Feature' . $data->feature_image));
            $filename = time() . '.' . rand(0, 9999999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/Feature'), $filename);
            $data['feature_image'] = $filename;
        }


        $data->save();
        if ($data) {
            return back()->with('success', 'value');
        } else {
            return back()->with('error', 'value');
        }
    }

    public function destroy($id)
    {
        $our_feature = OurFeature::find($id);
        if (Storage::disk('public')->exists('images/Feature/' . $our_feature->feature_image)) {
            Storage::disk('public')->delete('images/Feature/' . $our_feature->feature_image);
        }
        $our_feature->delete();
        Session::flash('success', 'Our Feature Deleted Successfully');
        return back();
    }
}
