<?php

declare(strict_types=1);

use App\Docs\Strategies\DescriptionFromAttribute;
use App\Docs\Strategies\GroupFromRouteName;
use Knuckles\Scribe\Config\AuthIn;
use Knuckles\Scribe\Config\Defaults;
use Knuckles\Scribe\Extracting\Strategies;

use function Knuckles\Scribe\Config\configureStrategy;

return [
    'title' => config('app.name') . ' API',

    // Populated at runtime in AppServiceProvider::bootScribe() from lang files.
    'description' => '',
    'intro_text'  => '',

    'base_url' => config('app.url'),

    'routes' => [
        [
            'match' => [
                'prefixes' => ['api/v1/*', 'api/health'],
                'domains'  => ['*'],
            ],
            'include' => [],
            'exclude' => [],
        ],
    ],

    'type'  => 'laravel',
    'theme' => 'default',

    'static' => [
        'output_path' => 'public/docs',
    ],

    'laravel' => [
        'add_routes'       => true,
        'docs_url'         => env('SCRIBE_DOCS_URL', '/api-specs'),
        'assets_directory' => null,
        'middleware'       => ['web', 'auth', 'role:' . App\Enums\Role::Admin->value],
    ],

    'external' => [
        'html_attributes' => [],
    ],

    'try_it_out' => [
        'enabled'  => (bool) env('SCRIBE_TRY_IT_OUT', true),
        'base_url' => null,
        'use_csrf' => false,
        'csrf_url' => '/sanctum/csrf-cookie',
    ],

    'auth' => [
        'enabled'     => true,
        'default'     => false,
        'in'          => AuthIn::BEARER->value,
        'name'        => 'Authorization',
        'use_value'   => env('SCRIBE_AUTH_KEY'),
        'placeholder' => env('SCRIBE_AUTH_KEY', '{YOUR_SANCTUM_TOKEN}'),
        // Populated at runtime in AppServiceProvider::bootScribe().
        'extra_info' => '',
    ],

    'example_languages' => ['bash', 'javascript', 'php'],

    'postman' => [
        'enabled'   => true,
        'overrides' => [],
    ],

    'openapi' => [
        'enabled'    => true,
        'version'    => '3.0.3',
        'overrides'  => [],
        'generators' => [],
    ],

    'groups' => [
        'default' => 'General',
        'order'   => [
            'V1' => ['Auth', 'User'],
            'Health',
        ],
    ],

    'logo'         => false,
    'last_updated' => 'Last updated: {date:F j, Y}',

    'examples' => [
        'faker_seed'    => 1234,
        'models_source' => ['factoryCreate', 'factoryMake', 'databaseFirst'],
    ],

    'strategies' => [
        'metadata' => [
            ...Defaults::METADATA_STRATEGIES,
            GroupFromRouteName::class,
            DescriptionFromAttribute::class,
        ],
        'headers' => [
            ...Defaults::HEADERS_STRATEGIES,
            Strategies\StaticData::withSettings(data: [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ]),
        ],
        'urlParameters'   => [...Defaults::URL_PARAMETERS_STRATEGIES],
        'queryParameters' => [...Defaults::QUERY_PARAMETERS_STRATEGIES],
        'bodyParameters'  => [...Defaults::BODY_PARAMETERS_STRATEGIES],
        // Only call GET endpoints — avoid live POST/PUT/DELETE during generation.
        'responses' => configureStrategy(
            Defaults::RESPONSES_STRATEGIES,
            Strategies\Responses\ResponseCalls::withSettings(
                only: ['GET *'],
                config: ['app.debug' => false],
            ),
        ),
        'responseFields' => [...Defaults::RESPONSE_FIELDS_STRATEGIES],
    ],

    'database_connections_to_transact' => [config('database.default')],

    'fractal' => [
        'serializer' => null,
    ],
];
