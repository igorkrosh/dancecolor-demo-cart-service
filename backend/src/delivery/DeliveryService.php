<?php

declare(strict_types=1);

namespace App\delivery;

use App\catalog\Model\DeliveryRules;
use App\delivery\Model\DeliveryCost;

final class DeliveryService
{
    public function cost(DeliveryType $type, int $goodsTotal, DeliveryRules $rules): DeliveryCost
    {
        return match ($type) {
            DeliveryType::Standard => new DeliveryCost(
                $type,
                $goodsTotal >= $rules->freeFrom ? 0 : $rules->standardPrice,
            ),
            DeliveryType::Express => new DeliveryCost($type, $rules->expressPrice),
        };
    }
}
