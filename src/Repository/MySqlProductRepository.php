<?php

declare(strict_types=1);

namespace LogioUkol\Repository;

use LogioUkol\Driver\IMySQLDriver;

final class MySqlProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly IMySQLDriver $driver
    ) {
    }

    public function findById(string $id): array
    {
        return $this->driver->findProduct($id);
    }
}
