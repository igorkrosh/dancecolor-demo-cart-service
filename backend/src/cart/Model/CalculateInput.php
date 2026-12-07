<?php

declare(strict_types=1);

namespace App\cart\Model;

use App\delivery\DeliveryType;
use App\shared\http\ApiException;

final class CalculateInput
{
    /**
     * @param list<InputLine> $lines
     */
    public function __construct(
        public readonly array $lines,
        public readonly ?string $promoCode,
        public readonly DeliveryType $deliveryType,
    ) {
    }

    public static function fromBody(mixed $body): self
    {
        if (!is_array($body)) {
            throw ApiException::validation('Тело запроса должно быть JSON-объектом');
        }

        $rawItems = $body['items'] ?? null;
        if (!is_array($rawItems) || !array_is_list($rawItems) || $rawItems === []) {
            throw ApiException::validation('Корзина пуста', ['items' => 'Добавьте хотя бы один товар']);
        }

        $lines = [];
        foreach ($rawItems as $index => $row) {
            if (!is_array($row)) {
                throw ApiException::validation('Некорректная строка корзины', ['items.' . $index => 'Ожидался объект']);
            }

            $productId = $row['product_id'] ?? null;
            if (!is_string($productId) || $productId === '') {
                throw ApiException::validation(
                    'Некорректный товар',
                    ['items.' . $index . '.product_id' => 'Укажите product_id'],
                );
            }

            $quantity = $row['quantity'] ?? null;
            if (!is_int($quantity) || $quantity < 1) {
                throw ApiException::validation(
                    'Некорректное количество',
                    ['items.' . $index . '.quantity' => 'Количество должно быть целым числом больше нуля'],
                );
            }

            $lines[] = new InputLine($productId, $quantity);
        }

        $rawPromo = $body['promo_code'] ?? null;
        if ($rawPromo !== null && !is_string($rawPromo)) {
            throw ApiException::validation('Некорректный промокод', ['promo_code' => 'Ожидалась строка']);
        }
        $promoCode = $rawPromo !== null && trim($rawPromo) !== '' ? trim($rawPromo) : null;

        $rawDelivery = $body['delivery'] ?? null;
        $rawType = is_array($rawDelivery) ? ($rawDelivery['type'] ?? null) : null;
        if (!is_string($rawType)) {
            throw ApiException::validation(
                'Не указан тип доставки',
                ['delivery.type' => 'Укажите standard или express'],
            );
        }
        $deliveryType = DeliveryType::tryFrom($rawType);
        if ($deliveryType === null) {
            throw ApiException::validation(
                'Неизвестный тип доставки',
                ['delivery.type' => 'Допустимые значения: standard, express'],
            );
        }

        return new self($lines, $promoCode, $deliveryType);
    }
}
