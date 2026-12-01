<?php

namespace App\Http\Controllers\Front\Site\Unit;

use App\Http\Controllers\Front\Site\SiteController;
use Illuminate\Http\Request;

class AdministrationController extends SiteController
{
    /**
     * setup middleware
     * 
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:unit|about')->only(['index']);
        $this->middleware('site.navigation:unit|teacher')->only(['teacher']);
    }

    /**
     * view index page
     * 
     * @return view
     */
    public function index()
    {
        return view('front.site.unit.administration.index');
    }

    /**
     * view teacher page
     * 
     * @return view
     */
    public function teacher()
    {
        return view('front.site.unit.administration.teacher');
    }
}
