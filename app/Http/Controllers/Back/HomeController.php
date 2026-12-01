<?php

namespace App\Http\Controllers\Back;

use Illuminate\Http\Request;
use Auth;

class HomeController extends BackController
{
    /**
     * view home page
     *
     * @return view
     */
    public function index()
    {
        $func = Auth::user()->role->name;

        return $this->$func();
    }

    public function admin()
    {
        return view('back.admin.dashboard.index');
    }

    public function relation()
    {
        return view('back.relation.dashboard.index');
    }
}
