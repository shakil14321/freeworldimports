<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EnterComForum;
use Session;

class EnterComForumController extends Controller
{
    public function index()
    {
        $contact = EnterComForum::get();
        return view('admin.pages.formEnterpreuner.index')->withContact($contact);
    }

    public function store(Request $request)
    {
        $subComForum = new EnterComForum;
        $subComForum->enterpreuner_item = $request->enterpreuner_item;
        $subComForum->save();
        Session::flash('success', 'Enterpreuner Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $contact = EnterComForum::find($id);
        return view('admin.pages.formEnterpreuner.edit')->withContact($contact);
    }

    public function update(Request $request, $id)
    {
        $subComForum = EnterComForum::find($id);
        $subComForum->enterpreuner_item = $request->enterpreuner_item;
        $subComForum->save();
        Session::flash('success', 'Enterpreuner Updated Successfully');
        return redirect('/pages/enterprenor-forum');
    }

    public function destroy($id)
    {
        $contact = EnterComForum::find($id);
        $contact->delete();
        Session::flash('success', 'Enterpreuner Deleted Successfully');
        return back();
    }
}
