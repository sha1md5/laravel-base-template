<?php

declare(strict_types=1);

/** Warns about keys present in .env.example.dev (or .env.example.prod) but missing from .env. */

function getEnvVariables(string $filePath): array
{
    $variables = [];

    if (!file_exists($filePath)) {
        return $variables;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (!str_contains($line, '=') || str_starts_with(trim($line), '#')) {
            continue;
        }

        [$name] = explode('=', $line, 2);
        $variables[] = trim($name);
    }

    return $variables;
}

function resolveExampleFile(string $envPath): string
{
    $dir = dirname($envPath);

    if (!file_exists($envPath)) {
        return $dir . '/.env.example.dev';
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (!str_starts_with(trim($line), 'APP_ENV=')) {
            continue;
        }

        [, $value] = explode('=', $line, 2);
        $appEnv = trim($value);

        return $appEnv === 'production'
            ? $dir . '/.env.example.prod'
            : $dir . '/.env.example.dev';
    }

    return $dir . '/.env.example.dev';
}

function compareEnvFiles(): void
{
    $envPath = __DIR__ . '/.env';
    $examplePath = resolveExampleFile($envPath);

    if (!file_exists($examplePath)) {
        echo "check-env-vars: Example file not found: {$examplePath}\n";

        return;
    }

    if (!file_exists($envPath)) {
        echo "check-env-vars: .env file not found — skipping check.\n";

        return;
    }

    $envVars = getEnvVariables($envPath);
    $exampleVars = getEnvVariables($examplePath);

    $missingVars = array_diff($exampleVars, $envVars);

    $exampleFile = basename($examplePath);

    if (!empty($missingVars)) {
        echo "\n⚠  check-env-vars: The following variables from {$exampleFile} are missing in .env:\n";

        foreach ($missingVars as $key) {
            echo "   - {$key}\n";
        }

        echo "   Please update your .env file accordingly.\n\n";
    } else {
        echo "check-env-vars: .env matches {$exampleFile} — all variables present.\n";
    }
}

compareEnvFiles();
