<?php

declare(strict_types=1);

namespace LogioUkol\Service;

use LogioUkol\Cache\ProductCacheInterface;
use LogioUkol\Repository\ProductRepositoryInterface;
use LogioUkol\Stats\ProductRequestCounterInterface;

final class ProductDetailService
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
        private readonly ProductCacheInterface $cache,
        private readonly ProductRequestCounterInterface $requestCounter
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function getProductDetail(string $productId): array
    {
        $product = $this->cache->get($productId);

        if ($product === null) {
            $product = $this->repository->findById($productId);
            $this->cache->set($productId, $product);
        }

        $this->requestCounter->increment($productId);

        return $product;
    }
}
