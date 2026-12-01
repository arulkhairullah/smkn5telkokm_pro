<?php

namespace App\Http\Controllers\Front\Site\Unit;

use App\Http\Controllers\Front\Site\SiteController;
use Illuminate\Http\Request;

class StudentController extends SiteController
{
    /**
     * setup middleware
     * 
     * @return void
     */
    public function __construct()
    {
        $this->middleware('site.navigation:unit|about')->only(['index']);
        $this->middleware('site.navigation:unit|rule')->only(['rule']);
        $this->middleware('site.navigation:unit|osis')->only(['osis']);
        $this->middleware('site.navigation:unit|extracurricular')->only(['extracurricular']);
    }

    /**
     * view index page
     * 
     * @return view
     */
    public function index()
    {
        return view('front.site.unit.student.index');
    }

    /**
     * view rule page
     * 
     * @return view
     */
    public function rule()
    {
        return view('front.site.unit.student.rule');
    }

    /**
     * view osis page
     * 
     * @return view
     */
    public function osis()
    {
        return view('front.site.unit.student.osis');
    }

    /**
     * view extracurricular page
     * 
     * @return view
     */
    public function extracurricular()
    {
        return view('front.site.unit.student.extracurricular');
    }

}
