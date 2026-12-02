<?php

declare(strict_types=1);

namespace reflex\duels\point;

use pocketmine\player\Player;

final class DuelsPointManager
{
    /** @var array<string, int> */
    private array $points = [];

    public function addPoint(Player $player): void
    {
        $name = $player->getName();
        $this->points[$name] = ($this->points[$name] ?? 0) + 1;
    }

    public function getPoints(Player $player): int
    {
        return $this->points[$player->getName()] ?? 0;
    }
}