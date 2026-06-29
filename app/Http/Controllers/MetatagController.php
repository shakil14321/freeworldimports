<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MetatagController extends Controller
{
    public function edit()
    {
        $data = DB::table('meta_tags')->first();

        return view('admin.pages.metatag.edit', compact('data'));
    }

    public function update(Request $request)
    {
        $data = DB::table('meta_tags')->where('id', 1)->update([
            // 'title' => $request->title,
            'description' => $request->description,
            'keywords' => $request->keywords,
            'author' => $request->author,
            // 'google_analytics' => $request->google_analytics,
            // 'google_site_verification' => $request->google_site_verification,
            // 'alexa_analytics' => $request->alexa_analytics,
        ]);

        return redirect()->back()->with('success', 'Meta tag updated successfully', compact('data'));
    }
}
