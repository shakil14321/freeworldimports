<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AboutOne;
use App\AboutTwo;
use App\AboutThree;
use Session;

class About1Controller extends Controller
{
    public function index()
    {
        $aboutTwo = AboutTwo::all();
        $aboutThree = AboutThree::all();
        $aboutOne = AboutOne::orderBy('created_at', 'DESC')->paginate(4);
        return view('admin.pages.aboutone.index')->withAboutOne($aboutOne)->withAboutTwo($aboutTwo)->withAboutThree($aboutThree);
    }

    public function store(Request $request)
    {
        // $this->validate($request,[
        //     'aboutOne' => 'required', 
        // ]);
        $aboutOne = new AboutOne;
        $aboutOne->title = $request->title;
        $aboutOne->description = $request->description;
        $aboutOne->btn_name = $request->btn_name;
        $aboutOne->btn_link = $request->btn_link;
        $aboutOne->status = $request->status;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/about'), $filename);
            $aboutOne->image = $filename;
        }
        $aboutOne->save();
        Session::flash('success', 'About Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $aboutOne = AboutOne::find($id);
        return view('admin.pages.aboutone.edit')->withAboutOne($aboutOne);
    }

    public function update(Request $request, $id)
    {
        $aboutOne = AboutOne::find($id);
        $aboutOne->title = $request->title;
        $aboutOne->description = $request->description;
        $aboutOne->btn_name = $request->btn_name;
        $aboutOne->btn_link = $request->btn_link;
        $aboutOne->status = $request->status;
        $old_image = $aboutOne->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/about'), $filename);
            $aboutOne->image = $filename;
            if ($old_image) {
                @unlink(public_path('/images/about/' . $old_image));
            }
        }
        $aboutOne->save();
        Session::flash('success', 'About Updated Successfully');
        return redirect('/pages/aboutOne');
    }

    public function destroy($id)
    {
        $aboutOne = AboutOne::find($id);
        //unlink image if exist
        if ($aboutOne->image != null) {
            @unlink(public_path('/images/about/' . $aboutOne->image));
        }
        $aboutOne->delete();
        Session::flash('success', 'About Deleted Successfully');
        return back();
    }
}
