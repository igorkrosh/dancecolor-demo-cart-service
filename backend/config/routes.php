<?php

declare(strict_types=1);

// Caddy strips the /api prefix, so the backend sees bare paths.
return [
    'GET healthz' => 'health/index',
    'POST auth/login' => 'auth/login',
    'POST auth/logout' => 'auth/logout',
    'GET auth/me' => 'auth/me',
    'POST cart/calculate' => 'cart/index',
    'GET catalog' => 'catalog/index',
];
