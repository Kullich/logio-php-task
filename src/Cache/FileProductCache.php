<?php

declare(strict_types=1);

namespace LogioUkol\Cache;

use RuntimeException;

final class FileProductCache implements ProductCacheInterface
{
    public function __construct(
        private readonly string $directory
    ) {
    }

    public function get(string $productId): ?array
    {
        $file = $this->filePath($productId);

        if (!is_file($file)) {
            return null;
        }

        $content = file_get_contents($file);
        if ($content === false) {
            throw new RuntimeException(sprintf('Cannot read product cache file "%s".', $file));
        }

        $data = json_decode($content, true);
        if (!is_array($data)) {
            return null;
        }

        return $data;
    }

    public function set(string $productId, array $product): void
    {
        $this->ensureDirectoryExists();

        $json = json_encode($product, JSON_THROW_ON_ERROR);
        $result = file_put_contents($this->filePath($productId), $json, LOCK_EX);

        if ($result === false) {
            throw new RuntimeException(sprintf('Cannot write product cache for ID "%s".', $productId));
        }
    }

    private function filePath(string $productId): string
    {
        return rtrim($this->directory, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . sha1($productId)
            . '.json';
    }

    private function ensureDirectoryExists(): void
    {
        if (is_dir($this->directory)) {
            return;
        }

        if (!mkdir($this->directory, 0775, true) && !is_dir($this->directory)) {
            throw new RuntimeException(sprintf('Cannot create cache directory "%s".', $this->directory));
        }
    }
}
