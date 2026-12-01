<?php

namespace App\Http\Middleware;

use App\Support\PageSeo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetSeoHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Spam query junk from GSC 403 bucket (e.g. /?item/12345 or /?item=123) — return Gone.
        $queryString = urldecode((string) $request->getQueryString());
        if ($queryString !== '' && preg_match('/(?:^|&)item(?:[=\/]|$)/i', $queryString)) {
            return response('Gone', 410)
                ->header('X-Robots-Tag', 'noindex, follow');
        }

        $response = $next($request);

        if (! method_exists($response, 'headers')) {
            return $response;
        }

        $seo = PageSeo::current();
        $status = $response->getStatusCode();
        $robots = in_array($status, [404, 410], true)
            ? 'noindex, follow'
            : ($seo['robots'] ?? 'index, follow');

        if (! $response->headers->has('X-Robots-Tag') || in_array($status, [404, 410], true)) {
            $response->headers->set('X-Robots-Tag', $robots);
        }

        return $response;
    }
}
