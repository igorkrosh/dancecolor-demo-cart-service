<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\cart\CartCalculator;
use App\cart\Http\CalculateResponse;
use App\cart\Model\CalculateInput;
use App\cart\Model\CartTotal;
use App\cart\UnknownProductException;
use App\catalog\JsonCatalogRepository;
use App\catalog\Model\Catalog;
use App\delivery\DeliveryService;
use App\payment\PaymentSplitter;
use App\pricing\Model\PromoResult;
use App\pricing\PricingService;
use App\pricing\PromoCodeError;
use App\pricing\PromoCodeException;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;

final class CartCalculatorTest extends TestCase
{
    private Catalog $catalog;

    private CartCalculator $calculator;

    protected function setUp(): void
    {
        $this->catalog = (new JsonCatalogRepository(dirname(__DIR__, 2) . '/data/catalog.json'))->get();
        $this->calculator = new CartCalculator(new PricingService(), new DeliveryService(), new PaymentSplitter());
    }

    public function testGuestCartUsesCategoryDiscountAndFreeStandardDelivery(): void
    {
        $cart = $this->calculate([
            ['product_id' => 'p1', 'quantity' => 2],
            ['product_id' => 'p4', 'quantity' => 1],
        ]);

        self::assertSame(7100, $cart->quote->subtotal);
        self::assertSame(640, $cart->quote->discountTotal);
        self::assertSame(6460, $cart->total);
        self::assertSame(0, $cart->delivery->price);
        self::assertNull($cart->gift);
        self::assertSame(6460, $cart->payment->total);
        self::assertSame(5760, $cart->payment->payments[0]->amount);
        self::assertSame(700, $cart->payment->payments[1]->amount);
    }

    public function testRegisteredCustomerGetsFivePercentAndPaidDelivery(): void
    {
        $cart = $this->calculate([['product_id' => 'p4', 'quantity' => 1]], registered: true);

        self::assertSame(35, $cart->quote->discountTotal);
        self::assertSame(390, $cart->delivery->price);
        self::assertSame(1055, $cart->total);
        self::assertSame(1055, $cart->payment->payments[0]->amount);
    }

    public function testExpressDeliveryIsPaidAndGiftIsAdded(): void
    {
        $cart = $this->calculate(
            [
                ['product_id' => 'p1', 'quantity' => 2],
                ['product_id' => 'p6', 'quantity' => 1],
            ],
            delivery: 'express',
        );

        self::assertSame(590, $cart->delivery->price);
        self::assertSame(11550, $cart->total);
        self::assertSame('p7', $cart->gift?->id);
        self::assertSame(11550, $cart->payment->total);
    }

    public function testPromoCodeCanReplaceLineDiscounts(): void
    {
        $cart = $this->calculate(
            [
                ['product_id' => 'p1', 'quantity' => 2],
                ['product_id' => 'p4', 'quantity' => 1],
            ],
            promoCode: 'SPORT10',
        );

        self::assertTrue($cart->quote->promo?->applied);
        self::assertSame(6390, $cart->quote->total);
        self::assertSame(6390, $cart->total);
    }

    public function testLessProfitablePromoIsReported(): void
    {
        $cart = $this->calculate([['product_id' => 'p4', 'quantity' => 1]], promoCode: 'WELCOME5', registered: true);

        $promo = $cart->quote->promo;
        self::assertInstanceOf(PromoResult::class, $promo);
        self::assertFalse($promo->applied);
        self::assertSame('less_profitable', $promo->reason);
        self::assertSame(1055, $cart->total);
    }

    public function testExpiredPromoIsRejected(): void
    {
        try {
            $this->calculate([['product_id' => 'p1', 'quantity' => 2]], promoCode: 'OLD20');
            self::fail('Ожидалось исключение для просроченного промокода');
        } catch (PromoCodeException $exception) {
            self::assertSame(PromoCodeError::Expired, $exception->error);
        }
    }

    public function testPromoBelowMinimumIsRejected(): void
    {
        try {
            $this->calculate([['product_id' => 'p4', 'quantity' => 1]], promoCode: 'SPORT10');
            self::fail('Ожидалось исключение для минимальной суммы');
        } catch (PromoCodeException $exception) {
            self::assertSame(PromoCodeError::MinAmount, $exception->error);
        }
    }

    public function testUnknownProductIsRejected(): void
    {
        try {
            $this->calculate([['product_id' => 'missing', 'quantity' => 1]]);
            self::fail('Ожидалось исключение для неизвестного товара');
        } catch (UnknownProductException $exception) {
            self::assertSame('missing', $exception->productId);
        }
    }

    public function testResponseContainsSnakeCaseContract(): void
    {
        $cart = $this->calculate([
            ['product_id' => 'p1', 'quantity' => 2],
            ['product_id' => 'p4', 'quantity' => 1],
        ]);
        $response = CalculateResponse::from($cart, $this->catalog);

        self::assertSame(6460, $response['total']);
        self::assertSame(640, $response['discount_total']);

        $delivery = $response['delivery'];
        self::assertIsArray($delivery);
        self::assertSame('standard', $delivery['type']);
        self::assertTrue($delivery['free']);

        $items = $response['items'];
        self::assertIsArray($items);
        self::assertCount(2, $items);
        $firstItem = $items[0];
        self::assertIsArray($firstItem);
        $product = $firstItem['product'];
        self::assertIsArray($product);
        self::assertSame('sport', $product['legal_entity_id']);
        self::assertSame(10, $firstItem['discount']['percent']);

        $payments = $response['payments'];
        self::assertIsArray($payments);
        $firstPayment = $payments[0];
        self::assertIsArray($firstPayment);
        self::assertSame('sport', $firstPayment['legal_entity_id']);
        self::assertSame(5760, $firstPayment['amount']);
    }

    /**
     * @param list<array{product_id: string, quantity: int}> $items
     */
    private function calculate(
        array $items,
        ?string $promoCode = null,
        string $delivery = 'standard',
        bool $registered = false,
    ): CartTotal {
        $body = [
            'items' => $items,
            'delivery' => ['type' => $delivery],
        ];
        if ($promoCode !== null) {
            $body['promo_code'] = $promoCode;
        }

        return $this->calculator->calculate(
            $this->catalog,
            CalculateInput::fromBody($body),
            $registered,
            new DateTimeImmutable('2026-06-15 12:00:00', new DateTimeZone('Europe/Moscow')),
        );
    }
}
