<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Faq;
use Session;

class FaqController extends Controller
{
    public function index()
    {
        $faq = Faq::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.faqs.index')->withFaq($faq);
    }

    public function store(Request $request)
    {
        $faq = new Faq;
        $faq->title = $request->title;
        $faq->description = $request->description;
        $faq->status = $request->status;
        $faq->save();
        Session::flash('success', 'faq Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $faq = Faq::find($id);
        return view('admin.pages.faqs.edit')->withFaq($faq);
    }

    public function update(Request $request, $id)
    {
        $faq = Faq::find($id);
        $faq->title = $request->title;
        $faq->description = $request->description;
        $faq->status = $request->status;
        $faq->save();
        Session::flash('success', 'faq Updated Successfully');
        return redirect('/pages/faqs');
    }

    public function destroy($id)
    {
        $faq = Faq::find($id);
        $faq->delete();
        Session::flash('success', 'faq Deleted Successfully');
        return redirect('/pages/faqs');
    }
}
