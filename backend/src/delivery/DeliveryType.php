<?php

declare(strict_types=1);

namespace App\delivery;

enum DeliveryType: string
{
    case Standard = 'standard';
    case Express = 'express';
}
