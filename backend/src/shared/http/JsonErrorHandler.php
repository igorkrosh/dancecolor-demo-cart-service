<?php

declare(strict_types=1);

namespace App\shared\http;

use Throwable;
use Yii;
use yii\web\Application;
use yii\web\ErrorHandler;
use yii\web\HttpException;
use yii\web\Response;

final class JsonErrorHandler extends ErrorHandler
{
    /**
     * @param Throwable $exception
     */
    protected function renderException($exception): void
    {
        /** @var Application $app */
        $app = Yii::$app;
        $response = $app->getResponse();
        if ($response->isSent) {
            return;
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $response->format = Response::FORMAT_JSON;

        if ($exception instanceof ApiException) {
            $response->setStatusCode($exception->statusCode);
            $error = [
                'code' => $exception->errorCode,
                'message' => $exception->getMessage(),
            ];
            if ($exception->details !== []) {
                $error['details'] = $exception->details;
            }
        } elseif ($exception instanceof HttpException) {
            $response->setStatusCode($exception->statusCode);
            $error = [
                'code' => $exception->statusCode === 404 ? 'not_found' : 'http_error',
                'message' => $exception->getMessage(),
            ];
        } else {
            $response->setStatusCode(500);
            $error = [
                'code' => 'internal_error',
                'message' => 'Внутренняя ошибка сервера',
            ];
            Yii::error($exception, __METHOD__);
            Yii::getLogger()->flush(true);
        }

        $response->data = ['error' => $error];
        $response->send();
    }
}
