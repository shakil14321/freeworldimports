<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Setting;
use Session;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::get();
        return view('admin.pages.setting.index', compact('setting'));
    }

    public function store(Request $request)
    {

        $setting = new Setting;
        $setting->name = $request->name;
        $setting->address = $request->address;
        $setting->phone = $request->phone;
        $setting->email = $request->email;
        $setting->location = $request->location;

        if ($request->hasFile('logo')) {
            $image = $request->file('logo');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/setting'), $filename);
            $setting->logo = $filename;
        }
        if ($request->hasFile('favicon')) {
            $image = $request->file('favicon');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/setting'), $filename);
            $setting->favicon = $filename;
        }

        $setting->save();
        if ($setting) {
            return back()->with('success', 'Setting added Successfully');
        } else {
            return back()->with('error', 'Setting Added Failed');
        }
    }

    public function edit($id)
    {
        $data = setting::find($id);
        return view('admin.pages.setting.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $setting = Setting::find($id);
        $setting->name = $request->name;
        $setting->address = $request->address;
        $setting->phone = $request->phone;
        $setting->email = $request->email;
        $setting->location = $request->location;

        if ($request->hasFile('logo')) {
            if (file_exists($setting->logo)) {
                @unlink($setting->logo);
            }
            $image = $request->file('logo');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('/images/setting'), $filename);
            $setting->logo = $filename;
        }
        if ($request->hasFile('favicon')) {
            if (file_exists($setting->favicon)) {
                @unlink($setting->favicon);
            }
            $image = $request->file('favicon');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('/images/setting'), $filename);
            $setting->favicon = $filename;
        }

        $setting->save();
        if ($setting) {
            return back()->with('success', 'Setting updated Successfully');
        } else {
            return back()->with('error', 'Setting Updated Failed');
        }
    }
}
