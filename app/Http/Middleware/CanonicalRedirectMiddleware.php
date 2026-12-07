<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalRedirectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply canonical redirects on safe GET/HEAD non-AJAX, non-admin requests
        if (
            in_array($request->method(), ['GET', 'HEAD'], true)
            && !$request->expectsJson()
            && !$request->is('control-center*')
            && !$request->is('up')
        ) {
            $forceHttps = (bool) config('seo.force_https', false);
            $preferredHost = trim((string) config('seo.preferred_host', ''));

            $currentScheme = $request->getScheme();
            $targetScheme = ($forceHttps && $currentScheme !== 'https') ? 'https' : $currentScheme;

            $currentHost = $request->getHost();
            $targetHost = ($preferredHost !== '' && strcasecmp($currentHost, $preferredHost) !== 0)
                ? $preferredHost
                : $currentHost;

            $rawPath = $request->getPathInfo();
            $hasTrailingSlash = $rawPath !== '/' && str_ends_with($rawPath, '/');
            $targetPath = $hasTrailingSlash ? rtrim($rawPath, '/') : $rawPath;

            if ($targetScheme !== $currentScheme || $targetHost !== $currentHost || $hasTrailingSlash) {
                $port = $request->getPort();
                $defaultPort = $targetScheme === 'https' ? 443 : 80;
                $portPart = ($targetHost === $currentHost && $port && $port !== $defaultPort) ? ":{$port}" : '';
                $query = $request->getQueryString();
                $targetUrl = "{$targetScheme}://{$targetHost}{$portPart}{$targetPath}" . ($query ? "?{$query}" : '');

                if ($targetUrl !== $request->fullUrl()) {
                    return redirect()->to($targetUrl, 301);
                }
            }
        }

        $response = $next($request);

        // Enforce X-Robots-Tag noindex on all private admin & login routes
        if ($request->is('control-center*')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        return $response;
    }
}
