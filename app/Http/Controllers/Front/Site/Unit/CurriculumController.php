<?php

namespace App\Http\Controllers\Front\Site\Unit;

use App\Http\Controllers\Front\Site\SiteController;
use Illuminate\Http\Request;

class CurriculumController extends SiteController
{
    /**
     * setup middleware
     * 
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:unit|about')->only(['index']);
    }

    /**
     * view index page
     * 
     * @return view
     */
    public function index()
    {
        return view('front.site.unit.curriculum.index');
    }
}
