<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Policy;
use Session;

class PrivencyPoliciController extends Controller
{
    public function index()
    {
        $policy = Policy::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.policy.index')->withPolicy($policy);
    }

    public function store(Request $request)
    {

        $policy = new Policy;
        $policy->title = $request->title;

        $policy->link = $request->link;
        $detail = $request->description;

        $dom = new \domdocument();
        $dom->loadHtml($detail, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $images = $dom->getelementsbytagname('img');

        foreach ($images as $k => $img) {
            $data = $img->getattribute('src');

            list($type, $data) = explode(';', $data);
            list(, $data)      = explode(',', $data);

            $data = base64_decode($data);
            $image_name = time() . $k . '.png';
            $path = $request->image->getClientOriginalName();
            $image->move(public_path('/images/terms'), $path);
            file_put_contents($image, $data);

            $img->removeattribute('src');
            $img->setattribute('src', $image_name);
        }

        $detail = $dom->savehtml();

        $policy->description = $detail;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/policy'), $filename);
            $policy->image = $filename;
        }
        $policy->status = $request->status;
        $policy->save();
        Session::flash('success', 'policy Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $policy = Policy::find($id);
        return view('admin.pages.policy.edit')->withPolicy($policy);
    }

    public function update(Request $request, $id)
    {
        $policy = Policy::find($id);
        $policy->title = $request->title;
        $policy->description = $request->description;
        $policy->link = $request->link;
        $old_image = $policy->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/policy'), $filename);
            $policy->image = $filename;
            if ($old_image != null) {
                @unlink(public_path('/images/policy/' . $old_image));
            }
        }
        $policy->status = $request->status;
        $policy->save();
        Session::flash('success', 'policy Updated Successfully');
        return redirect('/pages/policy');
    }

    public function destroy($id)
    {
        $policy = Policy::find($id);
        //unlink image if exist
        if ($policy->image != null) {
            @unlink(public_path('/images/policy/' . $policy->image));
        }
        $policy->delete();
        Session::flash('success', 'policy Deleted Successfully');
        return redirect('/pages/policy');
    }
}
