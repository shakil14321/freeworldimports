<?php

namespace App\Http\Controllers;

use App\BidReset;
use App\Blog;
use App\RelatedForum;
use App\Services\StorefrontCacheInvalidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
use Session;

class BlogController extends Controller
{
    protected StorefrontCacheInvalidator $cacheInvalidator;

    public function __construct(StorefrontCacheInvalidator $cacheInvalidator)
    {
        $this->cacheInvalidator = $cacheInvalidator;
    }

    public function requestBlog()
    {

        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;
        if ($group_id == 1) {
            $blog = Blog::where('status', '0')->orWhere('status', '2')->orderBy('created_at', 'DESC')->get();
        } else if ($group_id == 4 || $group_id == 5) {
            $blog = Blog::where('user_id', $user_id)->orderBy('created_at', 'DESC')->get();
        } else {
            return redirect('404');
        }

        return view('admin.pages.blog.request_blog')->withBlog($blog);
    }
    public function blogList()
    {
        $user_id = \Auth::user()->id;
        $group_id = \Auth::user()->group_id;
        if ($group_id == 1) {
            $blog = Blog::orderBy('created_at', 'DESC')->get();
        } else if ($group_id == 4 || $group_id == 5) {
            $blog = Blog::where('user_id', $user_id)->orderBy('created_at', 'DESC')->get();
        } else {
            return redirect('404');
        }


        return view('admin.pages.blog.blog_list')->withBlog($blog);
    }
    public function approveBlog(Request $request, $id)
    {
        $blog = Blog::find($id);

        $blog->status = '1';
        $blog->save();
        $this->cacheInvalidator->clearMarketingContent();

        Session::flash('success', 'Blog/News Approve Successfully');
        return redirect()->route('blogList');
    }
    public function removeBlog($id)
    {
        $blog = Blog::find($id);
        $blog->delete();
        $this->cacheInvalidator->clearMarketingContent();
        Session::flash('success', 'Blog/News Deleted Successfully');
        return back();
    }
    public function blogDescription($id, $slug)
    {
        if (Blog::where('id', $id)->where('slug', $slug)->exists()) {
            $blog = Blog::where('id', $id)->where('slug', $slug)->first();
            return view('admin.pages.blog.blog_details')->withBlog($blog);
        } else {
            echo "blog not available go back!!";
        }
    }

    public function getSubscribe()
    {
        return view('admin.pages.subscribe.index');
    }

    public function subscribe_delete(Request $request)
    {

        $request->validate(
            [
                'mail_id' => 'required',
            ],
            [
                'mail_id.required'  => 'Please select item',
            ]
        );


        foreach ($request->mail_id as $item) {
            DB::table('subscribes')->where('id', $item)->delete();
        }

        \Session::flash('success', 'Successful delete selected items!');
        return back();
    }
    public function bid_reset()
    {
        return view('admin.pages.subscribe.bid_reset');
    }
    public function bid_reset_submit(Request $request)
    {
        // dd();
        BidReset::insert([
            'reset_at' => $request->reset_time,
            'created_at' => Carbon::now()->toDateTimeString()
        ]);
        return redirect()->back()->with('success', 'bid time reseted');
    }


    public function relatedBlog()
    {
        $blog = RelatedForum::orderBy('id', 'desc')->get();
        return view('admin.pages.blog.related_blog', compact('blog'));
    }
    public function relatedBlogAdd(Request $request)
    {
        $add = new RelatedForum;
        $add->blog_id = $request->blog_id;
        $add->related_blog = json_encode($request->related_blog);
        $add->action_product = json_encode($request->action_product);
        $add->save();
        $this->cacheInvalidator->clearMarketingContent();

        if ($add) {
            return back()->with('success', 'Addred');
        } else {
            return back()->with('error', 'value');
        }
    }

    public function delete_releted_blog(Request $request, $id)
    {
        $data = RelatedForum::findOrFail($id);

        $data->delete();
        $this->cacheInvalidator->clearMarketingContent();
        // $data->save();
        if ($data) {
            return back()->with('success-two', 'value');
        } else {
            return back()->with('error', 'value');
        }
    }

    public function update_releted_blog(Request $request, $id)
    {
        $blog = RelatedForum::find($id);
        return view('admin.pages.blog.edit_rblog', compact('blog'));
    }
    public function edit_releted_blog(Request $request)
    {
        // dd($request->id);
        // $gg=$request->id;
        $add = RelatedForum::find($request->id);
        $add->blog_id = $request->blog_id;
        $add->related_blog = json_encode($request->related_blog);
        $add->action_product = json_encode($request->action_product);

        $add->save();
        $this->cacheInvalidator->clearMarketingContent();

        if ($add) {
            return redirect()->route('related_blog')->with('success-u', 'value');
        } else {
            return back()->with('error', 'value');
        }
    }
    
    public function marketplaceNews()
    {
        $blogs = Blog::select('id', 'user_id', 'type', 'slug', 'title', 'status', 'image', 'marketplace_news')
            ->where('status', '1')
            ->orderByRaw('FIELD(marketplace_news, "1", "0") ASC')
            ->latest()
            ->get();
        // return response()->json($blogs);
        return view('admin.pages.blog.marketplace_news', compact('blogs'));
    }

    public function marketplaceNewsChange(Request $request)
    {
        $blog = Blog::find($request->id);
        $blog->marketplace_news = $request->status;
        $blog->save();
        $this->cacheInvalidator->clearMarketingContent();
        return response()->json(['message' => 'Successfully Updated']);
    }
}
