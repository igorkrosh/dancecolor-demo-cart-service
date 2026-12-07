<?php

declare(strict_types=1);

namespace App\catalog;

use App\catalog\Model\Catalog;

interface CatalogRepository
{
    public function get(): Catalog;
}
