<?php

declare(strict_types=1);

namespace reflex\duels;

use pocketmine\Server;
use pocketmine\world\World;
use pocketmine\world\WorldManager;
use RuntimeException;

final class DuelsWorldManager
{
    public const int WORLD_DEFAULT_TIME = World::TIME_DAY;

    private WorldManager $worldManager;
    private World $world;

    public function __construct(private readonly string $folderName)
    {
        $this->worldManager = Server::getInstance()->getWorldManager();
        $this->worldManager->loadWorld($this->folderName);

        $world = $this->worldManager->getWorldByName($this->folderName);
        if ($world === null) {
            throw new RuntimeException("World " . $this->folderName . " not found");
        }
        $world->setAutoSave(false);
        $world->setTime(self::WORLD_DEFAULT_TIME);
        $world->stopTime();
        $this->world = $world;
    }

    public function getFolderName(): string
    {
        return $this->folderName;
    }

    public function getWorld(): World
    {
        return $this->world;
    }

    public function isWorldLoaded(): bool
    {
        return $this->worldManager->isWorldLoaded($this->folderName);
    }

    public function close(): void
    {
        if ($this->isWorldLoaded()) {
            $this->worldManager->unloadWorld($this->world);
        }
    }
}