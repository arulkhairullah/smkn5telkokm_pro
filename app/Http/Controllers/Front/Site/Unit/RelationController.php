<?php

namespace App\Http\Controllers\Front\Site\Unit;

use App\Http\Controllers\Front\Site\SiteController;
use Illuminate\Http\Request;

class RelationController extends SiteController
{
    /**
     * setup middleware
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:unit|about')->only(['index']);
        $this->middleware('site.navigation:unit|prakerin')->only(['prakerin']);
    }

    /**
     * view index page
     *
     * @return view
     */
    public function index()
    {
        return view('front.site.unit.relation.index');
    }

    /**
     * view prakerin page
     *
     * @return view
     */
    public function prakerin()
    {
        return view('front.site.unit.relation.prakerin');
    }

}
