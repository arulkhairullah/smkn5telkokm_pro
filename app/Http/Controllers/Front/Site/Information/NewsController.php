<?php

namespace App\Http\Controllers\Front\Site\Information;

use App\Http\Controllers\Front\Site\SiteController;
use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends SiteController
{
    /**
     * setup middleware
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:information|')->only(['index', 'show']);
    }

    /**
     * view index page
     *
     * @return view
     */
    public function index()
    {
        $allNews    = News::findNewest();
        $views      = News::findByViews();
        $tags       = News::hasTaged();
        $archives   = News::findYearArchive();

        return view('front.site.information.news.index', compact('allNews', 'views', 'tags', 'archives'));
    }

    public function show($slug)
    {
        $news   = News::findSlug($slug);
        $views  = News::findByViews();
        views($news)->record();
        $news->setSEO();

        return view('front.site.information.news.show', compact('news', 'views'));
    }

    public function archive($year)
    {
        $allNews    = News::findArchiveByYear($year);
        $views      = News::findByViews();
        $tags       = News::hasTaged();
        $archives   = News::findYearArchive();

        return view('front.site.information.news.archive', compact('allNews', 'views', 'tags', 'archives', 'year'));
    }

    public function tag($tag)
    {
        $allNews    = News::findByTag($tag);
        $views      = News::findByViews();
        $tags       = News::hasTaged();
        $archives   = News::findYearArchive();

        return view('front.site.information.news.tag', compact('allNews', 'views', 'tags', 'archives', 'tag'));
    }

}
