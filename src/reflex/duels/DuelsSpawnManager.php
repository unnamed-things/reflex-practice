<?php

declare(strict_types=1);

namespace reflex\duels;

use pocketmine\entity\Location;
use pocketmine\player\Player;

final class DuelsSpawnManager
{
    private array $savedSpawns = [];
    /** @param Location[] $spawns */
    public function __construct(private array $spawns)
    {
    }

    public function select(Player $player): Location
    {
        $this->savedSpawns[$player->getName()] = $spawn = array_shift($this->spawns);
        return $spawn;
    }

    public function getPlayerSpawn(Player $player): Location
    {
        return $this->savedSpawns[$player->getName()];
    }
}