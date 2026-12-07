<?php

declare(strict_types=1);

$root = dirname(__DIR__);

return [
    'catalogPath' => $root . '/data/catalog.json',
    'customersPath' => $root . '/data/customers.json',
    'sessionPath' => $root . '/runtime/sessions',
    'sessionSecure' => filter_var(getenv('SESSION_SECURE') ?: 'false', FILTER_VALIDATE_BOOL),
];
