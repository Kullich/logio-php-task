<?php

declare(strict_types=1);

use LogioUkol\Cache\ProductCacheInterface;
use LogioUkol\Repository\ProductRepositoryInterface;
use LogioUkol\Service\ProductDetailService;
use LogioUkol\Stats\ProductRequestCounterInterface;

require __DIR__ . '/../vendor/autoload.php';

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

final class InMemoryProductCache implements ProductCacheInterface
{
    /**
     * @var array<string, array<string, mixed>>
     */
    public array $items = [];

    public function get(string $productId): ?array
    {
        return $this->items[$productId] ?? null;
    }

    public function set(string $productId, array $product): void
    {
        $this->items[$productId] = $product;
    }
}

final class CountingProductRepository implements ProductRepositoryInterface
{
    public int $calls = 0;

    public function findById(string $id): array
    {
        $this->calls++;

        return [
            'id' => $id,
            'name' => 'Test product',
        ];
    }
}

final class InMemoryProductRequestCounter implements ProductRequestCounterInterface
{
    /**
     * @var array<string, int>
     */
    public array $counts = [];

    public function increment(string $productId): void
    {
        $this->counts[$productId] = ($this->counts[$productId] ?? 0) + 1;
    }
}

$cache = new InMemoryProductCache();
$repository = new CountingProductRepository();
$counter = new InMemoryProductRequestCounter();

$service = new ProductDetailService($repository, $cache, $counter);

$firstResult = $service->getProductDetail('123');
$secondResult = $service->getProductDetail('123');

expect($firstResult === ['id' => '123', 'name' => 'Test product'], 'Product data should come from repository.');
expect($secondResult === $firstResult, 'Second call should return cached product data.');
expect($repository->calls === 1, 'Repository should be called only on cache miss.');
expect($counter->counts['123'] === 2, 'Counter should be incremented for every product detail request.');

echo 'OK' . PHP_EOL;
