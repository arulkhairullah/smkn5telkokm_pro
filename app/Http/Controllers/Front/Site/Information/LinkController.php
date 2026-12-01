<?php

namespace App\Http\Controllers\Front\Site\Information;

use App\Http\Controllers\Front\Site\SiteController;
use App\Models\Short;

class LinkController extends SiteController
{
    public function go($code)
    {
        $short = Short::findByCode($code);

        return redirect($short->url);
    }
}
