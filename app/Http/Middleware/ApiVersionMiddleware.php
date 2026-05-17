<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiVersionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('api_version', $this->getVersion($request));

        return $next($request);
    }

    private function getVersion(Request $request): string
    {
        // Extract version from URL path
        if (preg_match('/\/api\/(v\d+)\//i', $request->path(), $matches)) {
            return $matches[1];
        }

        return $request->header('Accept-Version', 'v1');
    }
}
