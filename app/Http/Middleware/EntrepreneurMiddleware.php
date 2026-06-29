<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;

class EntrepreneurMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->guest(route('enterprenorLogin'));
        }

        if ((int) Auth::user()->group_id === 5) {
            return $next($request);
        }

        abort(403);
    }
}
