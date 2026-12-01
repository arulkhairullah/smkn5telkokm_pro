<?php

namespace App\Http\Controllers\Front\Site;

use Illuminate\Http\Request;

class ContactController extends SiteController
{
    /**
     * setup middleware
     * 
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:contact|')->only(['index']);
    }
    
    /**
     * view home page
     * 
     * @return view
     */
    public function index()
    {
        return view('front.site.contact.index');
    }
}
