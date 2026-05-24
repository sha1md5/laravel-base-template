<?php

declare(strict_types=1);

return [
    'docs' => [
        'description'     => 'API pública do base-api. Endpoints da v1 em `/api/v1/`.',
        'intro'           => 'Use `POST /api/v1/auth/login` para obter um token de acesso e envie-o no cabeçalho `Authorization: Bearer <token>` em pedidos subsequentes.',
        'auth_extra_info' => 'Obtenha um token chamando `POST /api/v1/auth/login`. Envie-o como `Authorization: Bearer <token>`. Os tokens não expiram por defeito; revogue-os com `POST /api/v1/auth/logout`.',
    ],
];
