<?php

declare(strict_types=1);

namespace LogioUkol\Driver;

interface IElasticSearchDriver
{
    /**
     * @param string $id
     * @return array
     */
    public function findById($id);
}
