<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Brand;
use Session;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    public function index()
    {
        $brand = Brand::orderBy('id', 'DESC')->get();
        return view('admin.pages.brand.index', compact('brand'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'brand' => 'required',

        ]);
        $add = new Brand;
        $add->brand = $request->brand;
        if ($request->hasFile('brand_image')) {
            $image = $request->file('brand_image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/brand'), $filename);
            $add->brand_image = $filename;
        }
        $add->save();

        if ($add) {
            return back()->with('success', 'Brand Added Successfully');
        } else {
            return back()->with('error', 'Brand Added Failed');
        }
    }

    public function view(Request $request, $id)
    {
        $data = Brand::find($id);
        return view('admin.pages.brand.view', compact('data'));
    }

    public function edit(Request $request, $id)
    {
        $data = Brand::find($id);
        return view('admin.pages.brand.edit', compact('data'));
    }

    public function update(Request $request)
    {
        $add = Brand::find($request->id);
        $add->brand = $request->brand;
        $old_image = $add->brand_image;
        if ($request->file('brand_image')) {
            $file = $request->file('brand_image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/brand'), $filename);
            $add->brand_image = $filename;
            if ($old_image != null) {
                @unlink(public_path('/images/brand/' . $old_image));
            }
        }


        $add->save();

        if ($add) {
            return back()->with('success', 'value');
        } else {
            return back()->with('error', 'value');
        }
    }

    public function delete()
    {
        $id = $_POST['modal_id'];
        $delete = Brand::find($id);
        //unlink image if exist
        if ($delete->brand_image != null) {
            @unlink(public_path('/images/brand/' . $delete->brand_image));
        }
        $delete->delete();
        if ($delete) {
            return back()->with('success', 'value');
        } else {
            return back()->with('error', 'value');
        }
    }

    public function destroy($id)
    {
        //find data
        $delete = Brand::find($id);
        //unlink image if exist
        if ($delete->brand_image != null) {
            @unlink(public_path('/images/brand/' . $delete->brand_image));
        }
        $delete->delete();
        Session::flash('success', 'Brand Deleted Successfully');
        return back();
    }
}
