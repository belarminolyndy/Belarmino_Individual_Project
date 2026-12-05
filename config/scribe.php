<?php

use Knuckles\Scribe\Config\AuthIn;
use Knuckles\Scribe\Config\Defaults;
use Knuckles\Scribe\Extracting\Strategies;

use function Knuckles\Scribe\Config\configureStrategy;
use function Knuckles\Scribe\Config\removeStrategies;

// Only the most common configs are shown. See the https://scribe.knuckles.wtf/laravel/reference/config for all.

return [
    // The HTML title for the generated documentation.
    'title' => 'Laravel Vehicles API Documentation',

    // A short description of your API.
    'description' => 'API documentation for managing vehicles, users, authentication, and related resources.',

    // Text to place in the Introduction section.
    'intro_text' => <<<'INTRO'
        This documentation provides information about our Laravel Vehicles API.

        You can use this documentation to understand the available endpoints,
        authentication requirements, request parameters, and response formats.
        INTRO,

    // The base URL displayed in the docs.
    'base_url' => 'http://127.0.0.1:8000',

    // Routes to include in the docs.
    'routes' => [
        [
            'match' => [
                'prefixes' => ['api/*'],
                'domains' => ['*'],
            ],

            'include' => [
                // Additional routes can be listed here.
            ],

            'exclude' => [
                // Routes to exclude can be listed here.
            ],
        ],
    ],

    // The type of documentation output to generate.
    'type' => 'laravel',

    // Documentation theme.
    'theme' => 'default',

    'static' => [
        'output_path' => 'public/docs',
    ],

    'laravel' => [
        'add_routes' => true,
        'docs_url' => '/docs',
        'assets_directory' => null,
        'middleware' => [],
    ],

    'external' => [
        'html_attributes' => [],
    ],

    'try_it_out' => [
        'enabled' => true,
        'base_url' => null,
        'use_csrf' => false,
        'csrf_url' => '/sanctum/csrf-cookie',
    ],

    // API authentication settings.
    'auth' => [
        // Some endpoints require authentication.
        'enabled' => true,

        // API endpoints require authentication by default.
        'default' => true,

        // Use Bearer Token authentication.
        'in' => AuthIn::BEARER->value,

        // Authorization header.
        'name' => 'Authorization',

        // Token used by Scribe for response calls.
        'use_value' => env('SCRIBE_AUTH_KEY'),

        // Placeholder shown in the documentation.
        'placeholder' => '{YOUR_AUTH_TOKEN}',

        // Authentication instructions.
        'extra_info' => 'Log in using POST /api/v1/auth/login and copy the access_token from the response. Use this token as a Bearer Token.',
    ],

    // Example request languages.
    'example_languages' => [
        'bash',
        'javascript',
    ],

    // Generate a Postman collection.
    'postman' => [
        'enabled' => true,

        'overrides' => [
            // 'info.version' => '2.0.0',
        ],
    ],

    // Generate an OpenAPI specification.
    'openapi' => [
        'enabled' => true,

        'version' => '3.0.3',

        'overrides' => [
            // 'info.version' => '2.0.0',
        ],

        'generators' => [],
    ],

    'groups' => [
        'default' => 'Endpoints',
        'order' => [],
    ],

    // Custom logo.
    'logo' => false,

    // Last updated date.
    'last_updated' => 'Last updated: {date:F j, Y}',

    'examples' => [
        'faker_seed' => 1234,

        'models_source' => [
            'factoryCreate',
            'factoryMake',
            'databaseFirst',
        ],
    ],

    // Strategies used by Scribe to extract API information.
    'strategies' => [
        'metadata' => [
            ...Defaults::METADATA_STRATEGIES,
        ],

        'headers' => [
            ...Defaults::HEADERS_STRATEGIES,

            Strategies\StaticData::withSettings(data: [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ]),
        ],

        'urlParameters' => [
            ...Defaults::URL_PARAMETERS_STRATEGIES,
        ],

        'queryParameters' => [
            ...Defaults::QUERY_PARAMETERS_STRATEGIES,
        ],

        'bodyParameters' => [
            ...Defaults::BODY_PARAMETERS_STRATEGIES,
        ],

        'responses' => configureStrategy(
            Defaults::RESPONSES_STRATEGIES,

            Strategies\Responses\ResponseCalls::withSettings(
                only: ['GET *'],

                config: [
                    'app.debug' => false,
                ]
            )
        ),

        'responseFields' => [
            ...Defaults::RESPONSE_FIELDS_STRATEGIES,
        ],
    ],

    // Database connections used for response-call transactions.
    'database_connections_to_transact' => [
        config('database.default'),
    ],

    'fractal' => [
        'serializer' => null,
    ],
];