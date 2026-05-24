<?php

declare(strict_types=1);

return [
    'docs' => [
        'description'     => 'Public API for base-api. v1 endpoints under `/api/v1/`.',
        'intro'           => 'Use `POST /api/v1/auth/login` to obtain a bearer token, then call other endpoints with the `Authorization: Bearer <token>` header.',
        'auth_extra_info' => 'Obtain a token by calling `POST /api/v1/auth/login`. Send it as `Authorization: Bearer <token>`. Tokens do not expire by default; revoke with `POST /api/v1/auth/logout`.',
    ],
];
