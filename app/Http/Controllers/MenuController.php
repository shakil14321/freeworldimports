<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Menu;
use Session;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::orderBy('created_at', 'DESC')->get();
        return view('admin.pages.menus.index')->withMenu($menu);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'menu' => 'required',
        ]);
        $menu = new Menu;
        $menu->menu = $request->menu;
        $menu->slug = $request->slug;
        $menu->status = $request->status;
        $menu->save();
        Session::flash('success', 'Menu Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $menu = Menu::find($id);
        return view('admin.pages.menus.edit')->withMenu($menu);
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);
        $menu->menu = $request->menu;
        $menu->slug = $request->slug;
        $menu->status = $request->status;
        $menu->save();
        Session::flash('success', 'Menu Updated Successfully');
        return redirect('/pages/menus');
    }

    public function destroy($id)
    {
        $menu = Menu::find($id);
        $menu->delete();
        Session::flash('success', 'Menu Deleted Successfully');
        return back();
    }
}
