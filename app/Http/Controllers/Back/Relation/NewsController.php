<?php

namespace App\Http\Controllers\Back\Relation;

use App\Http\Controllers\Back\BackController;
use App\Models\News;
use Illuminate\Http\Request;
use App\Http\Requests\Back\Relation\NewsRequest;
use Illuminate\Support\Facades\Session;

class NewsController extends BackController
{
    /**
     * setup middleware
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('app.navigation:website|news');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $allNews = News::findNewestAdmin();

        return view('back.relation.website.news.index', compact('allNews'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tags = News::existTags();

        return view('back.relation.website.news.create', compact('tags'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NewsRequest $request)
    {
        $news = News::add($request);

        return redirect(route('app.relation.berita.show', $news))->with('success', 'Berita sudah berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function show(News $beritum)
    {
        return view('back.relation.website.news.show', ['news' => $beritum]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function edit(News $beritum)
    {
        $tags = News::existTags();

        return view('back.relation.website.news.edit', ['news' => $beritum, 'tags' => $tags]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function update(NewsRequest $request, News $beritum)
    {
        $beritum->edit($request);

        return redirect(route('app.relation.berita.show', $beritum))->with('success', 'Berita berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function destroy(News $beritum)
    {
        if($beritum->delete())
		{
			Session::flash('success', 'Berita berhasil dihapus!');
		}
		else
		{
			Session::flash('warning', 'Berita tidak berhasil dihapus!');
        }

        return redirect(route('app.relation.berita.index'));
    }

    /**
     * publish functionality
     * Enable/Disable publish status
     *
     * @param  Request  $request with xhr request
     * @return corrector name
     */
    public function publish(Request $request)
    {
        if ( $request->ajax() )
        {
            return News::publishNow($request);
        } else
        {
            abort(404);
        }
    }

    /**
     * search functionality
     * finding the search query
     *
     * @param  http request
     * @return view
     */
    public function search(Request $request)
    {
        $allNews = News::search($request->get('q'))->paginate(15);

        return view('back.relation.website.news.index', compact('allNews'));
    }
}
