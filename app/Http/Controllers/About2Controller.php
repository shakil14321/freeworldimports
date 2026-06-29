<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AboutTwo;
use App\AboutOne;
use App\AboutThree;
use Session;

class About2Controller extends Controller
{
    public function index()
    {
        $aboutOne = AboutOne::all();
        $aboutThree = AboutThree::all();
        $aboutTwo = AboutTwo::orderBy('created_at', 'DESC')->paginate(4);
        return view('admin.pages.aboutone.index')->withAboutOne($aboutTwo)->withAboutOne($aboutOne)->withAboutThree($aboutThree);
    }

    public function store(Request $request)
    {
        // $this->validate($request,[
        //     'aboutOne' => 'required', 
        // ]);
        $aboutTwo = new AboutTwo;
        $aboutTwo->title = $request->title;
        $aboutTwo->content = $request->content;
        $aboutTwo->status = $request->status;

        $aboutTwo->save();
        Session::flash('success', 'About Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $aboutTwo = AboutTwo::find($id);
        return view('admin.pages.abouttwo.edit')->withAboutTwo($aboutTwo);
    }

    public function update(Request $request, $id)
    {
        $aboutTwo = AboutTwo::find($id);
        $aboutTwo->title = $request->title;
        $aboutTwo->content = $request->content;
        $aboutTwo->status = $request->status;
        $aboutTwo->save();
        Session::flash('success', 'About Updated Successfully');
        return redirect('/pages/aboutOne');
    }

    public function destroy($id)
    {
        $aboutTwo = AboutTwo::find($id);
        $aboutTwo->delete();
        Session::flash('success', 'About Deleted Successfully');
        return back();
    }
}
