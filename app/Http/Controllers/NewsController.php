<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Blog;
use Session;
use Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{

    public function index()
    {
        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;

        if ($group_id == 1) {
            $blog = Blog::orderBy('created_at', 'DESC')->get();
        } else if ($group_id == 4) {

            $blog = Blog::where('user_id', $user_id)->orderBy('created_at', 'DESC')->get();
        } elseif ($group_id == 5) {

            $blog = Blog::where('user_id', $user_id)->orderBy('created_at', 'DESC')->get();
        } else {

            return redirect('404');
        }

        return view('admin.pages.blog.index')->withBlog($blog);
    }

    public function store(Request $request)
    {

        $this->validate($request, [
            'title' => 'required',
            'image' => 'nullable',
        ]);
        $group_id = \Auth::user()->group_id;
        $user_id = \Auth::user()->id;

        if ($group_id == 1) {
            $type = $request->type;
        } elseif ($group_id == 4) {
            $type = 'supplier';
        } elseif ($group_id == 5) {
            $type = 'entrepreneur';
        }

        $blog = new Blog;
        $blog->user_id = $user_id;
        $blog->type = $type;
        $blog->title = $request->title;
        //create slug for title
        $blog->slug = Str::slug($request->title, '-');
        $blog->details = $request->details;
        $blog->category = $request->category;
        $blog->sub_category = $request->sub_category;
        $blog->auther_id = $request->auther_id;
        $blog->status = '0';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/blog'), $filename);
            $blog->image = $filename;
        }
        $blog->save();
        Session::flash('success', 'Forum Added Successfully');
        return back();
    }

    public function edit($id)
    {
        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;

        if ($group_id == 1) {
            $blog = Blog::find($id);
        } else {
            $blog = Blog::where('id', $id)->where('user_id', $user_id)->first();
        }

        return view('admin.pages.blog.edit')->withBlog($blog);
    }

    public function update(Request $request, $id)
    {
        // return response()->json($request->all());
        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;
        $type = \Auth::user()->user_type;

        $blog = Blog::find($id);

        $blog->title = $request->title;
        //create slug for title
        $blog->slug = Str::slug($request->title, '-');
        $blog->details = $request->details;
        $blog->category = $request->category;
        $blog->sub_category = $request->sub_category;
        $blog->auther_id = $request->auther_id;
        $blog->type = $type;
        if ($group_id == 1) {
            $blog->status = $request->status;
        } else {
            $blog->status = '2';
        }

        if ($request->hasFile('image')) {
            if (Storage::disk('public')->exists('images/blog/' . $blog->image)) {
                Storage::disk('public')->delete('images/blog/' . $blog->image);
            }
            $image = $request->file('image');
            $filename = time() . '_' . rand(0, 9999999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/images/blog'), $filename);
            $blog->image = $filename;
        }

        $blog->save();
        Session::flash('success', 'Blog/News Updated Successfully');
        return redirect('/pages/blog');
    }

    public function destroy($id)
    {
        $blog = Blog::find($id);
        if (Storage::disk('public')->exists('images/blog/' . $blog->image)) {
            Storage::disk('public')->delete('images/blog/' . $blog->image);
        }
        $blog->delete();
        Session::flash('success', 'Blog/News Deleted Successfully');
        return back();
    }
}
