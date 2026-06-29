<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Unit;
use Session;

class UnitController extends Controller
{

    public function index()
    {
        if (auth()->user()->user_type == 'admin') {
            $unit = Unit::with('createdBy')->orderBy('created_at', 'DESC')->get();
        } else {
            $unit = Unit::with('createdBy')->where('created_by', auth()->user()->id)->orderBy('created_at', 'DESC')->get();
        }
        return view('admin.pages.units.index')->withUnit($unit);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'unit' => 'required',
        ]);
        $unit = new Unit;
        $unit->unit = $request->unit;
        $unit->status = $request->status ? 1 : 0;
        $unit->created_by = auth()->user()->id;
        $unit->save();
        Session::flash('success', 'Unit Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $unit = Unit::find($id);
        return view('admin.pages.units.edit')->withUnit($unit);
    }

    public function update(Request $request, $id)
    {
        $unit = Unit::find($id);
        $unit->unit = $request->unit;
        $unit->status = $request->status ? 1 : 0;
        $unit->created_by = auth()->user()->id;
        $unit->save();
        Session::flash('success', 'Unit Updated Successfully');
        return back();
    }

    public function destroy($id)
    {
        $unit = Unit::find($id);
        $unit->delete();
        Session::flash('success', 'Unit Deleted Successfully');
        return back();
    }
}
