<?php

declare(strict_types=1);

use LogioUkol\Cache\FileProductCache;
use LogioUkol\Controller\ProductController;
use LogioUkol\Driver\IElasticSearchDriver;
use LogioUkol\Repository\ElasticSearchProductRepository;
use LogioUkol\Service\ProductDetailService;
use LogioUkol\Stats\FileProductRequestCounter;

require __DIR__ . '/../vendor/autoload.php';

$driver = new class implements IElasticSearchDriver {
    public function findById($id): array
    {
        return [
            'id' => (string) $id,
            'name' => 'Demo product',
            'price' => 1990,
        ];
    }
};

$controller = new ProductController(
    new ProductDetailService(
        new ElasticSearchProductRepository($driver),
        new FileProductCache(__DIR__ . '/../var/cache/products'),
        new FileProductRequestCounter(__DIR__ . '/../var/stats/product-requests.json')
    )
);

echo $controller->detail($argv[1] ?? '123') . PHP_EOL;
