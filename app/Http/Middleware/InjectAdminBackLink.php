<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Injects the admin back-link into Horizon/Telescope HTML responses — their UIs are compiled Vue, so middleware splicing is the only no-fork option. */
final class InjectAdminBackLink
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $contentType = $response->headers->get('Content-Type', '');
        if (!str_contains($contentType, 'text/html')) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || !str_contains($content, '</body>')) {
            return $response;
        }

        $snippet = view('components.admin.back-link', ['variant' => 'pill'])->render();
        $response->setContent(str_replace('</body>', $snippet . '</body>', $content));

        return $response;
    }
}
