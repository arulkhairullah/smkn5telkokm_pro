<?php

namespace App\Http\Controllers\Front\Site;

use Illuminate\Http\Request;

class ProfileController extends SiteController
{
    /**
     * setup middleware
     * 
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:profile|')->only(['school', 'organization']);
    }

    /**
     * view school page
     * 
     * @return view
     */
    public function school()
    {
        return view('front.site.profile.school');
    }
    
    /**
     * view organization page
     * 
     * @return view
     */
    public function organization()
    {
        return view('front.site.profile.organization');
    }

}
