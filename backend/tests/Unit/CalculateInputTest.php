<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\cart\Model\CalculateInput;
use App\delivery\DeliveryType;
use App\shared\http\ApiException;
use PHPUnit\Framework\TestCase;

final class CalculateInputTest extends TestCase
{
    public function testParsesValidBody(): void
    {
        $input = CalculateInput::fromBody([
            'items' => [
                ['product_id' => 'p1', 'quantity' => 2],
                ['product_id' => 'p4', 'quantity' => 1],
            ],
            'promo_code' => ' SAVE10 ',
            'delivery' => ['type' => 'express'],
        ]);

        self::assertCount(2, $input->lines);
        self::assertSame('p1', $input->lines[0]->productId);
        self::assertSame(2, $input->lines[0]->quantity);
        self::assertSame('SAVE10', $input->promoCode);
        self::assertSame(DeliveryType::Express, $input->deliveryType);
    }

    public function testEmptyPromoCodeBecomesNull(): void
    {
        $input = CalculateInput::fromBody([
            'items' => [['product_id' => 'p1', 'quantity' => 1]],
            'promo_code' => '   ',
            'delivery' => ['type' => 'standard'],
        ]);

        self::assertNull($input->promoCode);
        self::assertSame(DeliveryType::Standard, $input->deliveryType);
    }

    public function testRejectsEmptyCart(): void
    {
        self::assertValidationError(static fn () => CalculateInput::fromBody([
            'items' => [],
            'delivery' => ['type' => 'standard'],
        ]));
    }

    public function testRejectsNonPositiveQuantity(): void
    {
        self::assertValidationError(static fn () => CalculateInput::fromBody([
            'items' => [['product_id' => 'p1', 'quantity' => 0]],
            'delivery' => ['type' => 'standard'],
        ]));
    }

    public function testRejectsStringQuantity(): void
    {
        self::assertValidationError(static fn () => CalculateInput::fromBody([
            'items' => [['product_id' => 'p1', 'quantity' => '2']],
            'delivery' => ['type' => 'standard'],
        ]));
    }

    public function testRejectsUnknownDeliveryType(): void
    {
        self::assertValidationError(static fn () => CalculateInput::fromBody([
            'items' => [['product_id' => 'p1', 'quantity' => 1]],
            'delivery' => ['type' => 'teleport'],
        ]));
    }

    public function testRejectsMissingDelivery(): void
    {
        self::assertValidationError(static fn () => CalculateInput::fromBody([
            'items' => [['product_id' => 'p1', 'quantity' => 1]],
        ]));
    }

    private static function assertValidationError(callable $callback): void
    {
        try {
            $callback();
            self::fail('Ожидалась ошибка валидации');
        } catch (ApiException $exception) {
            self::assertSame(400, $exception->statusCode);
            self::assertSame('validation_error', $exception->errorCode);
        }
    }
}
