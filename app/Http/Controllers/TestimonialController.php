<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Testimonial;
use Illuminate\Support\Facades\Storage;
use Session;

class TestimonialController extends Controller
{
    public function index()
    {
        $tes = Testimonial::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.testimonial.index')->withTes($tes);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'comments' => 'required',
            'image' => 'nullable',

        ]);

        $tes = new Testimonial;
        $tes->comments = $request->comments;
        $tes->name = $request->name;
        $tes->designation = $request->designation;
        $tes->link = $request->link;
        $tes->status = $request->status;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/testimonial'), $filename);
            $tes->image = $filename;
        }
        $tes->save();
        Session::flash('success', 'Testimonial Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $tes = Testimonial::find($id);
        return view('admin.pages.testimonial.edit')->withTes($tes);
    }

    public function update(Request $request, $id)
    {
        $tes = Testimonial::find($id);
        $tes->comments = $request->comments;
        $tes->name = $request->name;
        $tes->designation = $request->designation;
        $tes->link = $request->link;
        $tes->status = $request->status;
        if ($request->hasFile('image')) {
            if (Storage::disk('public')->exists('images/testimonial/' . $tes->image)) {
                Storage::disk('public')->delete('images/testimonial/' . $tes->image);
            }
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/testimonial'), $filename);
            $tes->image = $filename;
        }
        $tes->save();
        Session::flash('success', 'Testimonial Updated Successfully');
        return redirect('/pages/tes');
    }

    public function destroy($id)
    {
        $tes = Testimonial::find($id);
        if (Storage::disk('public')->exists('images/testimonial/' . $tes->image)) {
            Storage::disk('public')->delete('images/testimonial/' . $tes->image);
        }
        $tes->delete();
        Session::flash('success', 'Testimonial Deleted Successfully');
        return back();
    }
}
