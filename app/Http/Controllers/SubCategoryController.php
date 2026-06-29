<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Subcategory;
use Session;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subCategory = Subcategory::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.subCategory.index')->withSubCategory($subCategory);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',

        ]);

        $subCategory = new Subcategory;
        $subCategory->name = $request->name;
        $subCategory->description = $request->description;
        $subCategory->link = $request->link;
        $subCategory->status = $request->status;
        $subCategory->save();
        Session::flash('success', 'Sub Category Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $subCategory = Subcategory::find($id);
        return view('admin.pages.subCategory.edit')->withSubCategory($subCategory);
    }

    public function update(Request $request, $id)
    {
        $subCategory = Subcategory::find($id);
        $subCategory->name = $request->name;
        $subCategory->description = $request->description;
        $subCategory->link = $request->link;
        $subCategory->status = $request->status;
        $subCategory->save();
        Session::flash('success', 'Sub Category Added Successfully');

        return redirect('/pages/subCategory');
    }

    public function destroy($id)
    {
        $subCategory = Subcategory::find($id);
        $subCategory->delete();
        Session::flash('success', 'Sub Category Deleted Successfully');
        return back();
    }
}
