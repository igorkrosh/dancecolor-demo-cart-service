<?php

declare(strict_types=1);

namespace App\customer\Http;

use App\customer\AuthService;
use App\customer\Model\Customer;
use App\shared\http\ApiException;
use App\shared\http\JsonBody;
use yii\base\Module;
use yii\web\Controller;

final class AuthController extends Controller
{
    public $enableCsrfValidation = false;

    public function __construct(
        string $id,
        Module $module,
        private readonly AuthService $auth,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * @return array<string, mixed>
     */
    public function actionLogin(): array
    {
        $body = JsonBody::fromRequest($this->request);
        $email = $body['email'] ?? null;
        $password = $body['password'] ?? null;

        if (!is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw ApiException::validation('Укажите корректный email', ['email' => 'Некорректный email']);
        }
        if (!is_string($password) || $password === '') {
            throw ApiException::validation('Укажите пароль', ['password' => 'Пароль обязателен']);
        }

        $customer = $this->auth->login($email, $password);
        if ($customer === null) {
            throw ApiException::unauthorized('Неверный email или пароль');
        }

        return ['customer' => self::customerData($customer)];
    }

    /**
     * @return array<string, mixed>
     */
    public function actionMe(): array
    {
        $customer = $this->auth->current();
        if ($customer === null) {
            throw ApiException::unauthorized('Требуется вход');
        }

        return ['customer' => self::customerData($customer)];
    }

    /**
     * @return array<string, string>
     */
    public function actionLogout(): array
    {
        $this->auth->logout();

        return ['status' => 'ok'];
    }

    /**
     * @return array<string, string>
     */
    private static function customerData(Customer $customer): array
    {
        return [
            'id' => $customer->id,
            'email' => $customer->email,
            'name' => $customer->name,
        ];
    }
}
