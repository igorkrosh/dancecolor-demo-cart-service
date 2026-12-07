<?php

declare(strict_types=1);

namespace App\cart\Http;

use App\cart\CartCalculator;
use App\cart\Model\CalculateInput;
use App\cart\UnknownProductException;
use App\catalog\CatalogRepository;
use App\pricing\PromoCodeException;
use App\shared\clock\Clock;
use App\shared\http\ApiException;
use App\shared\http\Authenticator;
use App\shared\http\JsonBody;
use yii\base\Module;
use yii\web\Controller;

final class CalculateController extends Controller
{
    public $enableCsrfValidation = false;

    public function __construct(
        string $id,
        Module $module,
        private readonly CartCalculator $calculator,
        private readonly CatalogRepository $catalog,
        private readonly Authenticator $authenticator,
        private readonly Clock $clock,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * @return array<string, mixed>
     */
    public function actionIndex(): array
    {
        $input = CalculateInput::fromBody(JsonBody::fromRequest($this->request));
        $catalog = $this->catalog->get();
        $registered = $this->authenticator->customerId() !== null;

        try {
            $cart = $this->calculator->calculate($catalog, $input, $registered, $this->clock->now());
        } catch (UnknownProductException $exception) {
            throw ApiException::unprocessable(
                'unknown_product',
                $exception->getMessage(),
                ['product_id' => $exception->productId],
            );
        } catch (PromoCodeException $exception) {
            throw ApiException::unprocessable($exception->error->value, $exception->getMessage());
        }

        return CalculateResponse::from($cart, $catalog);
    }
}
