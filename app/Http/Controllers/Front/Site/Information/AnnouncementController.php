<?php

namespace App\Http\Controllers\Front\Site\Information;

use App\Http\Controllers\Front\Site\SiteController;
use Illuminate\Http\Request;

class AnnouncementController extends SiteController
{
    /**
     * setup middleware
     * 
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:information|')->only(['index']);
    }
    
    /**
     * view index page
     * 
     * @return view
     */
    public function index()
    {
        return view('front.site.information.announcement.index');
    }
}
