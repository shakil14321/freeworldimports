<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\ProductCategory;
use App\Subcategory;
use Session;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $subCategory = Subcategory::all();
        $cat = ProductCategory::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.p_category.index')->withCat($cat)->withSubCategory($subCategory);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'cat_name' => 'required',

        ]);

        $cat = new ProductCategory;
        $cat->cat_name = $request->cat_name;
        $cat->sub_cat = $request->sub_cat;
        $cat->cat_description = $request->cat_description;
        $cat->status = $request->status;
        if ($request->hasFile('category_image')) {
            $image = $request->file('category_image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/category'), $filename);
            $cat->category_image = $filename;
        }
        $cat->save();
        Session::flash('success', 'Category Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $subCategory = Subcategory::all();
        $cat = ProductCategory::find($id);
        return view('admin.pages.p_category.edit')->withCat($cat)->withSubCategory($subCategory);
    }

    public function update(Request $request, $id)
    {
        $cat = ProductCategory::find($id);
        $cat->cat_name = $request->cat_name;
        $cat->sub_cat = $request->sub_cat;
        $cat->cat_description = $request->cat_description;
        $cat->status = $request->status;
        $old_image = $cat->category_image;
        if ($request->file('category_image')) {
            $file = $request->file('category_image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/images/category'), $filename);
            $cat->category_image = $filename;
            if ($old_image != null) {
                @unlink(public_path('/images/category/' . $old_image));
            }
        }
        $cat->save();
        Session::flash('success', 'Category Updated Successfully');
        return redirect('/pages/p_category');
    }

    public function destroy($id)
    {
        $cat = ProductCategory::find($id);
        //unlink image if exist
        if ($cat->category_image != null) {
            @unlink(public_path('/images/category/' . $cat->category_image));
        }
        $cat->delete();
        Session::flash('success', 'Category Deleted Successfully');
        return back();
    }
}
