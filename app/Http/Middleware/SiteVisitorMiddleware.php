<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use App\Models\SiteVisitor;

class SiteVisitorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip(); // الحصول على عنوان IP

        // التأكد من أن الزائر لم يتم تسجيله مسبقًا
        if (!SiteVisitor::where('ip_address', $ip)->exists()) {
            SiteVisitor::create(['ip_address' => $ip]);
        }

        return $next($request);
    }
}