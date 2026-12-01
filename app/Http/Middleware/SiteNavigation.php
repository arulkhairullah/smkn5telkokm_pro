<?php

namespace App\Http\Middleware;

use Closure;
use Session;

class SiteNavigation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next, $menu
     * @return mixed
     */
    public function handle($request, Closure $next, $menu)
    {
        $mark = explode('|', $menu);
        
        Session::put('siteNav', $mark[0]);
        Session::put('siteSubNav', $mark[1]);

        return $next($request);
    }
}
