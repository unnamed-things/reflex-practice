<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\world;

use RuntimeException;
use reflex\ffa\modes\build\config\MapConfig;
use reflex\ffa\modes\build\overall\utils\BuildUtils;
use pocketmine\entity\Location;
use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;
use reflex\player\PracticePlayer;
use pocketmine\Server;
use pocketmine\world\World;

final readonly class WorldManager
{
    private World $world;
    private Location $spawnLocation;
    private float $spawnRadius;
    private float $maxY;
    private float $minY;
    private AxisAlignedBB $gameArea;

    public function __construct(MapConfig $mapConfig)
    {
        $worldManager = Server::getInstance()->getWorldManager();
        $worldName = $mapConfig->getWorldName();
        $worldManager->loadWorld($worldName);

        $world = $worldManager->getWorldByName($worldName);
        if ($world === null) {
            throw new RuntimeException("World " . $worldName . " not found");
        }

        $world->setAutoSave(false);
        $world->setTime(World::TIME_DAY);
        $world->stopTime();
        $this->world = $world;

        $spawnConfig = $mapConfig->getSpawnConfig();
        $this->spawnLocation = $spawnConfig->toLocation($world);
        $this->spawnRadius = $spawnConfig->getRadius();
        $this->maxY = $mapConfig->getMaxY();
        $this->minY = $mapConfig->getMinY();
        $this->gameArea = BuildUtils::createBoundingBox(new Vector3(
            $this->spawnLocation->getX(),
            $spawnConfig->getCenterY(),
            $this->spawnLocation->getZ()
        ), $spawnConfig->getArenaRadius());
    }

    public function getWorld(): World
    {
        return $this->world;
    }

    public function getSpawnLocation(): Location
    {
        return $this->spawnLocation;
    }

    public function getSpawnRadius(): float
    {
        return $this->spawnRadius;
    }

    public function getMaxY(): float
    {
        return $this->maxY;
    }

    public function getMinY(): float
    {
        return $this->minY;
    }

    public function isInGameArea(PracticePlayer|Vector3 $position): bool
    {
        return $this->gameArea->intersectsWith(BuildUtils::createBoundingBox($position instanceof PracticePlayer ? $position->getPosition() : $position));
    }
}
