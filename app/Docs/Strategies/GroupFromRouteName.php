<?php

declare(strict_types=1);

namespace App\Docs\Strategies;

use Knuckles\Camel\Extraction\ExtractedEndpointData;
use Knuckles\Scribe\Extracting\Strategies\Strategy;

/**
 * Maps Scribe group + auth-flag from the route name and middleware list.
 *
 *   api.v1.auth.login → V1 / Auth
 *   api.health        → Health
 *   any `auth:*`      → authenticated = true
 */
final class GroupFromRouteName extends Strategy
{
    /**
     * @param array<string, mixed> $routeRules
     *
     * @return array<string, mixed>
     */
    public function __invoke(ExtractedEndpointData $endpointData, array $routeRules = []): array
    {
        return $this->group($endpointData) + $this->auth($endpointData);
    }

    /** @return array<string, string> */
    private function group(ExtractedEndpointData $endpointData): array
    {
        $name = (string) ($endpointData->route?->getName() ?? '');

        if ($name === '') {
            return [];
        }

        $parts = explode('.', $name);

        if (count($parts) >= 3 && $parts[0] === 'api' && preg_match('/^v\d+$/', $parts[1]) === 1) {
            return [
                'groupName' => strtoupper($parts[1]),
                'subgroup'  => ucfirst($parts[2]),
            ];
        }

        if (count($parts) >= 2 && $parts[0] === 'api') {
            return ['groupName' => ucfirst($parts[1])];
        }

        return [];
    }

    /** @return array<string, bool> */
    private function auth(ExtractedEndpointData $endpointData): array
    {
        foreach ($endpointData->route?->gatherMiddleware() ?? [] as $middleware) {
            if (is_string($middleware) && (str_starts_with($middleware, 'auth:') || $middleware === 'auth')) {
                return ['authenticated' => true];
            }
        }

        return [];
    }
}
