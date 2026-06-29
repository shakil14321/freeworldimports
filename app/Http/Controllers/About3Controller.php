<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AboutThree;
use App\AboutTwo;
use App\AboutOne;
use Session;

class About3Controller extends Controller
{
    public function index()
    {
        $aboutTwo = AboutTwo::all();
        $aboutOne = AboutOne::all();
        $aboutThree = AboutThree::orderBy('created_at', 'DESC')->paginate(4);
        return view('admin.pages.aboutone.index')->withAboutThree($aboutThree)->withAboutTwo($aboutTwo)->withAboutOne($aboutOne);
    }

    public function store(Request $request)
    {
        // $this->validate($request,[
        //     'aboutThree' => 'required',
        // ]);
        $aboutThree = new AboutThree;
        $aboutThree->title = $request->title;
        $aboutThree->project_name = $request->project_name;
        $aboutThree->details = $request->details;
        $aboutThree->status = $request->status;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/about3'), $filename);
            $aboutThree->image = $filename;
        }
        $aboutThree->save();
        Session::flash('success', 'About Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $aboutThree = AboutThree::find($id);
        return view('admin.pages.aboutthree.edit')->withaboutThree($aboutThree);
    }

    public function update(Request $request, $id)
    {
        $aboutThree = aboutThree::find($id);
        $aboutThree->title = $request->title;
        $aboutThree->project_name = $request->project_name;
        $aboutThree->details = $request->details;
        $aboutThree->status = $request->status;
        $old_image = $aboutThree->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/about3'), $filename);
            $aboutThree->image = $filename;
            if ($old_image != null) {
                @unlink(public_path('/images/about3/' . $old_image));
            }
        }
        $aboutThree->save();
        Session::flash('success', 'About Updated Successfully');
        return redirect('/pages/aboutOne');
    }

    public function destroy($id)
    {
        $aboutThree = AboutThree::find($id);
        //Unlink image if exists
        if ($aboutThree->image != null) {
            @unlink(public_path('/images/about3/' . $aboutThree->image));
        }
        $aboutThree->delete();
        Session::flash('success', 'About Deleted Successfully');
        return back();
    }
}
