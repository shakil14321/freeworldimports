<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\EnterpreniorFourms;
use Illuminate\Support\Facades\Storage;

class EnterpreniorForumController extends Controller
{

    public function index()
    {
        $oe = EnterpreniorFourms::orderBy('created_at', 'DESC')->paginate(4);
        return view('admin.pages.oe.index')->withoe($oe);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'heading' => 'required',
            'title' => 'required',
            'image' => 'nullable',

        ]);

        $oe = new EnterpreniorFourms;
        $oe->title = $request->title;
        $oe->details = $request->details;
        $oe->category = $request->category;
        $oe->auther_id = $request->auther_id;
        $oe->status = $request->status;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/oe'), $filename);
            $oe->image = $filename;
        }
        $oe->save();
        Session::flash('success', 'oe/News Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $oe = EnterpreniorFourms::find($id);
        return view('admin.pages.oe.edit')->withoe($oe);
    }

    public function update(Request $request, $id)
    {
        $oe = EnterpreniorFourms::find($id);
        $oe->title = $request->title;
        $oe->details = $request->details;
        $oe->category = $request->category;
        $oe->auther_id = $request->auther_id;
        $oe->status = $request->status;
        if ($request->hasFile('image')) {
            if (Storage::disk('public')->exists('images/oe/' . $oe->image)) {
                Storage::disk('public')->delete('images/oe/' . $oe->image);
            }
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/oe'), $filename);
            $oe->image = $filename;
        }
        $oe->save();
        Session::flash('success', 'oe/News Updated Successfully');
        return redirect('/pages/oe');
    }

    public function destroy($id)
    {
        $oe = EnterpreniorFourms::find($id);
        if (Storage::disk('public')->exists('images/oe/' . $oe->image)) {
            Storage::disk('public')->delete('images/oe/' . $oe->image);
        }
        $oe->delete();
        Session::flash('success', 'oe/News Deleted Successfully');
        return back();
    }
}
