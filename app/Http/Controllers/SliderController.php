<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Slider;
use App\Menu;
use Session;

class SliderController extends Controller
{
    public function index()
    {
        $menu = Menu::all();
        $slider = Slider::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.slider.index')->withSlider($slider)->withMenu($menu);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
        ]);
        $slider = new Slider;
        $slider->title = $request->title;
        $slider->meta_titile = $request->meta_titile;
        $slider->subtitle = $request->subtitle;
        $slider->description = $request->description;
        $slider->link = $request->link;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/slider'), $filename);
            $slider->image = $filename;
        }
        $slider->status = $request->status;
        $slider->save();
        Session::flash('success', 'slider Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $slider = Slider::find($id);
        $menu = Menu::all();
        return view('admin.pages.slider.edit')->withSlider($slider)->withMenu($menu);
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::find($id);

        $slider->title = $request->title;
        $slider->meta_titile = $request->meta_titile;
        $slider->subtitle = $request->subtitle;
        $slider->description = $request->description;
        $slider->link = $request->link;
        $old_image = $slider->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/slider'), $filename);
            $slider->image = $filename;
            if ($old_image != null) {
                @unlink(public_path('/images/slider/' . $old_image));
            }
        }
        $slider->status = $request->status;
        $slider->save();
        Session::flash('success', 'slider Updated Successfully');
        return redirect('/pages/sliders');
    }

    public function destroy($id)
    {
        $slider = Slider::find($id);
        //unlink if image exist
        if ($slider->image != null) {
            @unlink(public_path('/images/slider/' . $slider->image));
        }
        $slider->delete();
        Session::flash('success', 'slider Deleted Successfully');
        return redirect('/pages/sliders');
    }
}
