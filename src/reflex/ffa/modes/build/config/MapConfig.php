<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\config;

readonly class MapConfig
{
    public function __construct(
        private string $worldName,
        private SpawnConfig $spawnConfig,
        private float $maxY,
        private float $minY
    ) {
    }

    public function getWorldName(): string
    {
        return $this->worldName;
    }

    public function getSpawnConfig(): SpawnConfig
    {
        return $this->spawnConfig;
    }

    public function getMaxY(): float
    {
        return $this->maxY;
    }

    public function getMinY(): float
    {
        return $this->minY;
    }
}