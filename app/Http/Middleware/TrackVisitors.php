<?php

namespace App\Http\Middleware;

namespace App\Http\Middleware;

use Closure;
use App\Models\Visit;

class TrackVisitors
{
    public function handle($request, Closure $next)
    {
        $visit = Visit::first();
        if (!$visit) {
            Visit::create(['count' => 1]);
        } else {
            $visit->increment('count');
        }

        return $next($request);
    }
}
