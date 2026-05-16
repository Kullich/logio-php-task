<?php

declare(strict_types=1);

namespace LogioUkol\Repository;

use LogioUkol\Driver\IElasticSearchDriver;

final class ElasticSearchProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly IElasticSearchDriver $driver
    ) {
    }

    public function findById(string $id): array
    {
        return $this->driver->findById($id);
    }
}
