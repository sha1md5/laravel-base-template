<?php

declare(strict_types=1);

return [
    'docs' => [
        'description'     => 'Публичный API base-api. Эндпоинты v1 — `/api/v1/`.',
        'intro'           => 'Получите bearer-токен через `POST /api/v1/auth/login` и передавайте его в заголовке `Authorization: Bearer <token>` при последующих запросах.',
        'auth_extra_info' => 'Получите токен через `POST /api/v1/auth/login`. Передавайте его в заголовке `Authorization: Bearer <token>`. По умолчанию токены не истекают; отзовите токен через `POST /api/v1/auth/logout`.',
    ],
];
