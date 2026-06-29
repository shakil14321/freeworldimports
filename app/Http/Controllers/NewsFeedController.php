<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\NewsFeed;

class NewsFeedController extends Controller
{
    public function index()
    {
        $newsFeeds = NewsFeed::all();
        return view('admin.pages.footer.news_feed', compact('newsFeeds'));
    }

    public function store(Request $request)
    {
        $requestData = $request->all();

        NewsFeed::create($requestData);

        $request->session()->flash('success', 'Successfully created!');

        return redirect()->route('news-feed.index');
    }

    public function edit($id)
    {
        $partner = NewsFeed::findOrFail($id);

        return view('admin.pages.footer.news_feed_edit', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $requestData = $request->all();

        $partner = NewsFeed::findOrFail($id);
        $partner->update($requestData);

        $request->session()->flash('success', 'Successfully Updated!');

        return redirect()->route('news-feed.index');
    }

    public function destroy(Request $request, $id)
    {
        $partner = NewsFeed::find($id);
        $partner->delete();

        $request->session()->flash('danger', 'Successfully deleted!');

        return redirect()->route('news-feed.index');
    }
}
