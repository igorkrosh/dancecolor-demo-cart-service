<?php

declare(strict_types=1);

namespace App\shared\http;

use yii\web\Controller;

final class HealthController extends Controller
{
    public $enableCsrfValidation = false;

    /**
     * @return array<string, string>
     */
    public function actionIndex(): array
    {
        return ['status' => 'ok'];
    }
}
