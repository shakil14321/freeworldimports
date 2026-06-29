<?php

namespace App\Http\Middleware;

use App\Services\VisitorTrackingService;
use Closure;
use Illuminate\Http\Request;

class TrackVisitorMiddleware
{
    public function __construct(private VisitorTrackingService $visitorTracking)
    {
    }

    public function handle(Request $request, Closure $next)
    {
        $this->visitorTracking->track($request);

        return $next($request);
    }
}
