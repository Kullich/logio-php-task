<?php

declare(strict_types=1);

namespace LogioUkol\Controller;

use JsonException;
use LogioUkol\Service\ProductDetailService;

final class ProductController
{
    public function __construct(
        private readonly ProductDetailService $productDetailService
    ) {
    }

    /**
     * @param string $id
     * @return string
     * @throws JsonException
     */
    public function detail($id): string
    {
        $product = $this->productDetailService->getProductDetail((string) $id);

        return json_encode($product, JSON_THROW_ON_ERROR);
    }
}
