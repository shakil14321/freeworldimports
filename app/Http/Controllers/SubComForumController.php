<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SubComForum;
use Session;

class SubComForumController extends Controller
{

    public function index()
    {
        $contact = SubComForum::get();
        return view('admin.pages.formSuppliers.index')->withContact($contact);
    }

    public function store(Request $request)
    {

        $subComForum = new SubComForum;
        $subComForum->suppliers_item = $request->suppliers_item;
        $subComForum->save();
        Session::flash('success', 'Supplier Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $contact = SubComForum::find($id);
        return view('admin.pages.formSuppliers.edit')->withContact($contact);
    }

    public function update(Request $request, $id)
    {
        $subComForum = SubComForum::find($id);
        $subComForum->suppliers_item = $request->suppliers_item;
        $subComForum->save();
        Session::flash('success', 'Supplier Updated Successfully');
        return redirect('/pages/supplier-forum');
    }

    public function destroy($id)
    {
        $contact = SubComForum::find($id);
        $contact->delete();
        Session::flash('success', 'Supplier Deleted Successfully');
        return back();
    }
}
