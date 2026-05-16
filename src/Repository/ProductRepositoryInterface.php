<?php

declare(strict_types=1);

namespace LogioUkol\Repository;

interface ProductRepositoryInterface
{
    /**
     * @return array<string, mixed>
     */
    public function findById(string $id): array;
}
