<?php

declare(strict_types=1);

namespace LogioUkol\Stats;

interface ProductRequestCounterInterface
{
    public function increment(string $productId): void;
}
