<?php

namespace App\Http\Controllers\Front\Site;

use Illuminate\Http\Request;
use App\Models\News;

class HomeController extends SiteController
{
    /**
     * setup middleware
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:home|')->only(['index']);
    }

    /**
     * view home page
     *
     * @return view
     */
    public function index()
    {
        $news = News::findThreeLatest();

        return view('front.site.home.index', compact('news'));
    }
}
