<?php

declare(strict_types=1);

$appEnv = getenv('APP_ENV') ?: 'prod';

defined('YII_DEBUG') or define('YII_DEBUG', $appEnv === 'dev');
defined('YII_ENV') or define('YII_ENV', $appEnv);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();
