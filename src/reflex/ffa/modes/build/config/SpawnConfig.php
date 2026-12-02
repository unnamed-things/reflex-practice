<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\config;

use pocketmine\entity\Location;
use pocketmine\world\World;

readonly class SpawnConfig
{
    public function __construct(
        private float $x,
        private float $y,
        private float $z,
        private float $yaw,
        private float $pitch,
        private float $radius,
        private float $centerY,
        private float $arenaRadius
    ) {
    }

    public function getX(): float
    {
        return $this->x;
    }

    public function getY(): float
    {
        return $this->y;
    }

    public function getZ(): float
    {
        return $this->z;
    }

    public function getYaw(): float
    {
        return $this->yaw;
    }

    public function getPitch(): float
    {
        return $this->pitch;
    }

    public function getRadius(): float
    {
        return $this->radius;
    }

    public function getCenterY(): float
    {
        return $this->centerY;
    }

    public function getArenaRadius(): float
    {
        return $this->arenaRadius;
    }

    public function toLocation(?World $world = null): Location
    {
        return new Location(
            $this->x,
            $this->y,
            $this->z,
            $world,
            $this->yaw,
            $this->pitch
        );
    }
}