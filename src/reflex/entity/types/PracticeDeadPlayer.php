<?php

declare(strict_types=1);

namespace reflex\entity\types;

use pocketmine\entity\Human;
use pocketmine\entity\Location;
use pocketmine\entity\Skin;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\timings\Timings;
use reflex\Reflex;
use reflex\player\PracticePlayer;
use reflex\settings\SettingsManager;
use function abs;

class PracticeDeadPlayer extends Human
{
    public function __construct(
        Location $location,
        private readonly Location $damagerLocation,
        Skin $skin,
        ?CompoundTag $nbt = null
    ) {
        parent::__construct($location, $skin, $nbt);

        $this->setCanSaveWithChunk(false);
        $this->setNameTagVisible(false);
    }

    public function spawnToAll(): void
    {
        $plugin = Reflex::getInstance();
        $location = $this->getLocation();
        $damagerLocation = $this->damagerLocation;

        foreach ($this->getWorld()->getViewersForPosition($location) as $player) {
            if (!$player instanceof PracticePlayer || !$player->isConnected()) {
                continue;
            }

            if (!SettingsManager::isEnabled($player, "hide_non_opponents") || !$plugin->getFFAManager()->isInCombat($player)) {
                $this->spawnTo($player);
            }
        }

        $this->kill();
        $this->knockBack(
            $location->getX() - $damagerLocation->getX(),
            $location->getZ() - $damagerLocation->getZ(),
            0.32
        );
    }

    public function onUpdate(int $currentTick): bool
    {
        if ($this->closed) {
            return false;
        }

        $tickDiff = $currentTick - $this->lastUpdate;
        if ($tickDiff <= 0) {
            if (!$this->justCreated) {
                $this->server->getLogger()->debug(
                    'Expected tick difference of at least 1, got ' . $tickDiff . ' for ' . static::class
                );
            }
            return true;
        }

        $this->lastUpdate = $currentTick;

        if (!$this->isAlive() && $this->onDeathUpdate($tickDiff)) {
            $this->flagForDespawn();
        }

        $this->timings->startTiming();

        if ($this->hasMovementUpdate()) {
            $this->tryChangeMovement();
            $this->motion = $this->motion->withComponents(
                abs($this->motion->x) <= self::MOTION_THRESHOLD ? 0 : null,
                abs($this->motion->y) <= self::MOTION_THRESHOLD ? 0 : null,
                abs($this->motion->z) <= self::MOTION_THRESHOLD ? 0 : null
            );

            if ($this->motion->x !== 0.0 || $this->motion->y !== 0.0 || $this->motion->z !== 0.0) {
                $this->move($this->motion->x, $this->motion->y, $this->motion->z);
            }
            $this->forceMovementUpdate = false;
        }

        $this->updateMovement();

        Timings::$entityBaseTick->startTiming();
        $hasUpdate = $this->entityBaseTick($tickDiff);
        Timings::$entityBaseTick->stopTiming();

        $this->timings->stopTiming();

        if ($this->ticksLived >= 25) {
            $this->close();
            return false;
        }

        return $hasUpdate || $this->hasMovementUpdate();
    }
}