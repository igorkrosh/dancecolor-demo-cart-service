<?php

declare(strict_types=1);

namespace App\shared\http;

use Throwable;
use yii\web\Request;

final class JsonBody
{
    /**
     * @return array<string, mixed>
     */
    public static function fromRequest(Request $request): array
    {
        try {
            $params = $request->getBodyParams();
        } catch (Throwable) {
            throw ApiException::validation('Тело запроса должно быть корректным JSON');
        }

        if (!is_array($params)) {
            throw ApiException::validation('Тело запроса должно быть JSON-объектом');
        }

        /** @var array<string, mixed> $params */
        return $params;
    }
}
