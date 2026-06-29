<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Partner;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::all();
        return view('admin.pages.footer.partners', compact('partners'));
    }

    public function store(Request $request)
    {

        $requestData = $request->except(['image']);
        $image = $request->image;
        if ($image) {
            $imageName = time() . '.' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move('images/footer', $imageName);
            $requestData['image'] = $imageName;
        }

        Partner::create($requestData);

        $request->session()->flash('success', 'Successfully created!');

        return redirect()->route('partners.index');
    }

    public function edit($id)
    {

        $partner = Partner::findOrFail($id);

        return view('admin.pages.footer.partners_edit', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $requestData = $request->except(['image']);
        $image = $request->image;
        if ($image) {
            if (Storage::disk('public')->exists('images/footer/' . $request->old_image)) {
                Storage::disk('public')->delete('images/footer/' . $request->old_image);
            }
            $imageName = time() . '.' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move('images/footer', $imageName);
            $requestData['image'] = $imageName;
        }
        $partner = Partner::findOrFail($id);
        $partner->update($requestData);

        $request->session()->flash('success', 'Successfully Updated!');

        return redirect()->route('partners.index');
    }

    public function destroy(Request $request, $id)
    {
        $partner = Partner::find($id);
        if (Storage::disk('public')->exists('images/footer/' . $partner->image)) {
            Storage::disk('public')->delete('images/footer/' . $partner->image);
        }
        $partner->delete();

        $request->session()->flash('danger', 'Successfully deleted!');

        return redirect()->route('partners.index');
    }
}
