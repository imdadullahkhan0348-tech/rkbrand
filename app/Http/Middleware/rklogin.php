<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use session;
class rklogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        if(session()->get('rklogin') !=""){
            return $next($request);

        }
        else{
            return redirect('login')->with('login','Please login again');
        }
    }
}
