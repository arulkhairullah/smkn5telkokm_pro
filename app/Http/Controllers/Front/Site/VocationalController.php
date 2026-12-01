<?php

namespace App\Http\Controllers\Front\Site;

use Illuminate\Http\Request;

class VocationalController extends SiteController
{
    /**
     * setup middleware
     * 
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:vocational|')->only(['tja', 'rpl', 'mm']);
    }

    /**
     * view tja page
     * 
     * @return view
     */
    public function tja()
    {
        return view('front.site.vocational.tja');
    }

    /**
     * view rpl page
     * 
     * @return view
     */
    public function rpl()
    {
        return view('front.site.vocational.rpl');
    }

    /**
     * view mm page
     * 
     * @return view
     */
    public function mm()
    {
        return view('front.site.vocational.mm');
    }

}
