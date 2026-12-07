<?php

declare(strict_types=1);

namespace App\catalog\Http;

use App\catalog\CatalogRepository;
use yii\base\Module;
use yii\web\Controller;

final class CatalogController extends Controller
{
    public $enableCsrfValidation = false;

    public function __construct(
        string $id,
        Module $module,
        private readonly CatalogRepository $catalog,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * @return array<string, mixed>
     */
    public function actionIndex(): array
    {
        return CatalogResponse::from($this->catalog->get());
    }
}
