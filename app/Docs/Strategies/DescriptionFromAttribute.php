<?php

declare(strict_types=1);

namespace App\Docs\Strategies;

use App\Docs\Attributes\Description;
use Knuckles\Camel\Extraction\ExtractedEndpointData;
use Knuckles\Scribe\Extracting\Strategies\Strategy;
use ReflectionMethod;

final class DescriptionFromAttribute extends Strategy
{
    /**
     * @param array<string, mixed> $routeRules
     *
     * @return array<string, string>
     */
    public function __invoke(ExtractedEndpointData $endpointData, array $routeRules = []): array
    {
        $reflection = $this->methodReflection($endpointData);

        if ($reflection === null) {
            return [];
        }

        $attribute = $reflection->getAttributes(Description::class)[0] ?? null;

        if ($attribute === null) {
            return [];
        }

        return ['description' => $attribute->newInstance()->text];
    }

    private function methodReflection(ExtractedEndpointData $endpointData): ?ReflectionMethod
    {
        $action = $endpointData->route?->getAction('controller');

        if (!is_string($action) || !str_contains($action, '@')) {
            return null;
        }

        [$class, $method] = explode('@', $action, 2);

        return method_exists($class, $method) ? new ReflectionMethod($class, $method) : null;
    }
}
