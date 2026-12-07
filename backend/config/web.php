<?php

declare(strict_types=1);

use App\cart\Http\CalculateController;
use App\catalog\CatalogRepository;
use App\catalog\Http\CatalogController;
use App\catalog\JsonCatalogRepository;
use App\customer\AuthService;
use App\customer\CustomerRepository;
use App\customer\Http\AuthController;
use App\customer\JsonCustomerRepository;
use App\customer\SessionAuthenticator;
use App\shared\clock\Clock;
use App\shared\clock\SystemClock;
use App\shared\http\Authenticator;
use App\shared\http\HealthController;
use App\shared\http\JsonErrorHandler;
use yii\log\FileTarget;
use yii\web\JsonParser;
use yii\web\Response;
use yii\web\Session;

$params = require __DIR__ . '/params.php';

if (!is_dir($params['sessionPath']) && !mkdir($params['sessionPath'], 0775, true) && !is_dir($params['sessionPath'])) {
    throw new RuntimeException(sprintf('Не удалось создать каталог сессий "%s"', $params['sessionPath']));
}

Yii::$container->set(Clock::class, static fn (): Clock => new SystemClock(new DateTimeZone('Europe/Moscow')));
Yii::$container->set(
    CatalogRepository::class,
    static fn (): CatalogRepository => new JsonCatalogRepository($params['catalogPath']),
);
Yii::$container->set(
    CustomerRepository::class,
    static fn (): CustomerRepository => new JsonCustomerRepository($params['customersPath']),
);
Yii::$container->set(
    SessionAuthenticator::class,
    static fn (): SessionAuthenticator => new SessionAuthenticator(Yii::$app->session),
);
Yii::$container->set(
    Authenticator::class,
    static fn (): Authenticator => Yii::$container->get(SessionAuthenticator::class),
);
Yii::$container->set(
    AuthService::class,
    static fn (): AuthService => new AuthService(
        Yii::$container->get(CustomerRepository::class),
        Yii::$container->get(SessionAuthenticator::class),
    ),
);

return [
    'id' => 'cart-api',
    'basePath' => dirname(__DIR__),
    'timeZone' => 'Europe/Moscow',
    'controllerMap' => [
        'health' => HealthController::class,
        'auth' => AuthController::class,
        'cart' => CalculateController::class,
        'catalog' => CatalogController::class,
    ],
    'components' => [
        'request' => [
            'enableCsrfValidation' => false,
            'parsers' => [
                'application/json' => JsonParser::class,
            ],
        ],
        'response' => [
            'format' => Response::FORMAT_JSON,
        ],
        'errorHandler' => [
            'class' => JsonErrorHandler::class,
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => require __DIR__ . '/routes.php',
        ],
        'session' => [
            'class' => Session::class,
            'name' => 'cart_session',
            'savePath' => $params['sessionPath'],
            'cookieParams' => [
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => $params['sessionSecure'],
            ],
        ],
        'log' => [
            'targets' => [
                [
                    'class' => FileTarget::class,
                    'levels' => ['error', 'warning'],
                    'logVars' => [],
                    'logFile' => dirname(__DIR__) . '/runtime/logs/app.log',
                ],
            ],
        ],
    ],
    'params' => $params,
];
