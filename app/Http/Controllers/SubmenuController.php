<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Menu;
use App\Submenu;
use Session;

class SubmenuController extends Controller
{

    public function index()
    {
        $menu = Menu::all();
        $submenu = Submenu::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.submenu.index')->withSubmenu($submenu)->withMenu($menu);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'menu_id' => 'required',
            'submenu' => 'required',
        ]);
        $submenu = new Submenu;
        $submenu->submenu = $request->submenu;
        $submenu->menu_id = $request->menu_id;
        $submenu->link = $request->link;
        $submenu->status = $request->status;
        $submenu->save();
        Session::flash('success', 'Submenu Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $submenu = Submenu::find($id);
        $menu = Menu::all();
        return view('admin.pages.submenu.edit')->withSubmenu($submenu)->withMenu($menu);
    }

    public function update(Request $request, $id)
    {
        $submenu = Submenu::find($id);
        $submenu->submenu = $request->submenu;
        $submenu->menu_id = $request->menu_id;
        $submenu->link = $request->link;
        $submenu->status = $request->status;
        $submenu->save();
        Session::flash('success', 'Submenu Updated Successfully');
        return redirect('/pages/submenus');
    }

    public function destroy($id)
    {
        $submenu = Submenu::find($id);
        $submenu->delete();
        Session::flash('success', 'Submenu Deleted Successfully');
        return redirect('/pages/submenus');
    }
}
