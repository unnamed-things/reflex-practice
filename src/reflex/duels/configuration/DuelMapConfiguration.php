<?php

declare(strict_types=1);

namespace reflex\duels\configuration;

use reflex\duels\modes\DuelMode;

readonly class DuelMapConfiguration
{
    /** @param DuelMode[] $modes */
    public function __construct(
        private string $name,
        private array $modes,
        private array $spawns,
        private string $mapLocation,
        private ?array $additional = null
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getModes(): array
    {
        return $this->modes;
    }

    public function getSpawns(): array
    {
        return $this->spawns;
    }

    public function getMapLocation(): string
    {
        return $this->mapLocation;
    }

    public function hasAdditionalData(): bool
    {
        return $this->additional !== null;
    }

    public function getAdditionalValue(string $key, mixed $default = null): mixed
    {
        return $this->additional[$key] ?? $default;
    }
}