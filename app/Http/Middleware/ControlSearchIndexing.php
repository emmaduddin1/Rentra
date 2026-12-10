<?php

namespace App\Http\Middleware;

use App\Support\Seo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ControlSearchIndexing
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! Seo::indexable($request) || ! $response->isSuccessful() || ! (
            $request->attributes->get('seo.indexable', false)
            || $request->routeIs('seo.robots', 'seo.sitemap', 'seo.sitemap.part')
        )) {
            $response->headers->set('X-Robots-Tag', 'noindex, follow');
        }

        return $response;
    }
}
