<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\Locale\Resolver;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final readonly class SetLocale
{
    public function __construct(private Resolver $resolver)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        try {
            $this->apply($this->resolver->resolve($request));
        } catch (Throwable $e) {
            // Best-effort: never break a request, but surface misconfigurations to the log.
            report($e);
        }

        return $next($request);
    }

    private function apply(string $locale): void
    {
        app()->setLocale($locale);
        Carbon::setLocale($locale);
    }
}
