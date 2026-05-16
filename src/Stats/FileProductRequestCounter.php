<?php

declare(strict_types=1);

namespace LogioUkol\Stats;

use RuntimeException;

final class FileProductRequestCounter implements ProductRequestCounterInterface
{
    public function __construct(
        private readonly string $filePath
    ) {
    }

    public function increment(string $productId): void
    {
        $this->ensureDirectoryExists();

        $handle = fopen($this->filePath, 'c+');
        if ($handle === false) {
            throw new RuntimeException(sprintf('Cannot open counter file "%s".', $this->filePath));
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException(sprintf('Cannot lock counter file "%s".', $this->filePath));
            }

            $content = stream_get_contents($handle);
            $counters = $this->decodeCounters($content === false ? '' : $content);
            $counters[$productId] = ($counters[$productId] ?? 0) + 1;

            rewind($handle);
            ftruncate($handle, 0);
            fwrite($handle, json_encode($counters, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
            fflush($handle);
            flock($handle, LOCK_UN);
        } finally {
            fclose($handle);
        }
    }

    /**
     * @return array<string, int>
     */
    private function decodeCounters(string $content): array
    {
        if (trim($content) === '') {
            return [];
        }

        $data = json_decode($content, true);
        if (!is_array($data)) {
            return [];
        }

        return array_map('intval', $data);
    }

    private function ensureDirectoryExists(): void
    {
        $directory = dirname($this->filePath);

        if (is_dir($directory)) {
            return;
        }

        if (!mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException(sprintf('Cannot create stats directory "%s".', $directory));
        }
    }
}
