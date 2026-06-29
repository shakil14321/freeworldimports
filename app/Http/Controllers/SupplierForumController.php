<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\SupplierForums;
use Illuminate\Support\Facades\Storage;

class SupplierForumController extends Controller
{

    public function index()
    {
        $sf = SupplierForums::orderBy('created_at', 'DESC')->paginate(4);
        return view('admin.pages.sf.index')->withsf($sf);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'heading' => 'required',
            'title' => 'required',
            'image' => 'nullable',

        ]);

        $sf = new SupplierForums;
        $sf->title = $request->title;
        $sf->details = $request->details;
        $sf->category = $request->category;
        $sf->auther_id = $request->auther_id;
        $sf->status = $request->status;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/sf'), $filename);
            $sf->image = $filename;
        }
        $sf->save();
        Session::flash('success', 'sf/News Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $sf = SupplierForums::find($id);
        return view('admin.pages.sf.edit')->withsf($sf);
    }

    public function update(Request $request, $id)
    {
        $sf = SupplierForums::find($id);
        $sf->title = $request->title;
        $sf->details = $request->details;
        $sf->category = $request->category;
        $sf->auther_id = $request->auther_id;
        $sf->status = $request->status;
        if ($request->hasFile('image')) {
            if (Storage::disk('public')->exists('images/sf/' . $sf->image)) {
                Storage::disk('public')->delete('images/sf/' . $sf->image);
            }
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/sf'), $filename);
            $sf->image = $filename;
        }
        $sf->save();
        Session::flash('success', 'sf/News Updated Successfully');
        return redirect('/pages/sf');
    }

    public function destroy($id)
    {
        $sf = SupplierForums::find($id);
        if (Storage::disk('public')->exists('images/sf/' . $sf->image)) {
            Storage::disk('public')->delete('images/sf/' . $sf->image);
        }
        $sf->delete();
        Session::flash('success', 'sf/News Deleted Successfully');
        return back();
    }
}
