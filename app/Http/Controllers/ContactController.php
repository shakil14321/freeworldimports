<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contact;
use Session;

class ContactController extends Controller
{
    public function index()
    {
        $contact = Contact::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.contact.index')->withContact($contact);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'address2' => 'nullable',
        ]);
        $contact = new Contact;
        $contact->title = $request->title;
        $contact->phone1 = $request->phone1;
        $contact->phone2 = $request->phone2;
        $contact->address1 = $request->address1;
        $contact->address2 = $request->address2;
        $contact->email1 = $request->email1;
        $contact->email2 = $request->email2;
        $contact->website1 = $request->website1;
        $contact->website2 = $request->website2;
        $contact->save();
        Session::flash('success', 'contact Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $contact = Contact::find($id);
        return view('admin.pages.contact.edit')->withContact($contact);
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::find($id);
        $contact->title = $request->title;
        $contact->phone1 = $request->phone1;
        $contact->phone2 = $request->phone2;
        $contact->address1 = $request->address1;
        $contact->address2 = $request->address2;
        $contact->email1 = $request->email1;
        $contact->email2 = $request->email2;
        $contact->website1 = $request->website1;
        $contact->website2 = $request->website2;
        $contact->save();
        Session::flash('success', 'contact Updated Successfully');
        return redirect('/pages/contact');
    }

    public function destroy($id)
    {
        $contact = Contact::find($id);
        $contact->delete();
        Session::flash('success', 'contact Deleted Successfully');
        return back();
    }
}
