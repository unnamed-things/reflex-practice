<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build;

use pocketmine\block\Block;
use reflex\ffa\modes\build\event\PlayerKillPlayerEvent;
use reflex\player\PracticePlayer;
use pocketmine\block\VanillaBlocks;
use pocketmine\block\BlockTypeIds;
use pocketmine\entity\Location;
use pocketmine\player\Player;

final readonly class BuildEventHandler
{
    public function __construct(private BuildMode $manager)
    {
    }

    public function onPlayerQuit(PracticePlayer $player): void
    {
        if (($killer = $this->manager->getCache($player)?->getLastDamager()) !== null) {
            $this->onPlayerKillPlayer($killer, $player);
        }
        $this->manager->removeFromArena($player);
    }

    public function onPlayerDamageByPlayer(PracticePlayer $damager, PracticePlayer $victim): void
    {
        if (($cache = $this->manager->getCache($victim)) !== null) {
            $cache->setLastDamager($damager);
            $cache->updateLastDamageTimer();
        }
    }

    public function onPlayerKillPlayer(PracticePlayer $killer, PracticePlayer $victim): void
    {
        $this->manager->giveKit($killer);
        $this->manager->toSpawn($victim);

        foreach ($this->manager->getPlayers() as $playerCache) {
            if ($playerCache->getLastDamager() === $victim) {
                $playerCache->setLastDamager(null);
            }
            $player = $playerCache->getPlayer();
            $player->sendTranslatedMessage('ffa.build.kill', [$victim->getName(), $killer->getName()], false);
        }
        (new PlayerKillPlayerEvent($killer, $victim))->call();
    }

    public function onBlockPlace(PracticePlayer $player, Block $block): bool
    {
        if ($this->manager->isInSpawn($player) || ($block->getTypeId() !== BlockTypeIds::SANDSTONE && $block->getTypeId() !== BlockTypeIds::COBWEB)) {
            return false;
        }
        $worldManager = $this->manager->getWorldManager();
        $position = $block->getPosition();
        if (
            $this->manager->isInSpawn($position)
            || !($worldManager->isInGameArea($position))
            || $position->getY() > $this->manager->getWorldManager()->getMaxY()
        ) {
            return false;
        }

        $this->manager->getBlockManager()->addPlaced($block);
        return true;
    }

    public function onBlockBreak(PracticePlayer $player, Block $block): bool
    {
        if ($this->manager->isInSpawn($player) || ($block->getTypeId() === BlockTypeIds::BED || $block->getTypeId() === BlockTypeIds::CHEST)) {
            return false;
        }

        $blockManager = $this->manager->getBlockManager();
        if ($blockManager->addPlaced($position = $block->getPosition())) {
            $blockManager->removePlaced($position);
            return true;
        }

        if ($block->getTypeId() !== BlockTypeIds::DIRT) {
            $blockManager->addBroken($block);
        }
        return true;
    }

    public function onPlayerMove(PracticePlayer $player, Location $to): bool
    {
        if ($this->manager->isInArena($player) && $player->getPosition()->getY() <= $this->manager->getWorldManager()->getMinY()) {
            if (($playerCache = $this->manager->getCache($player)) !== null && (($damager = $playerCache->getLastDamager())) !== null && $this->manager->isInArena($damager)) {
                $this->onPlayerKillPlayer($damager, $player);
                return true;
            }
            $this->manager->toSpawn($player);
            return true;
        }

        if (!($this->manager->isInSpawn($player)) && !($this->manager->isInArena($player))) {
            $this->manager->giveKit($player);
            $this->manager->setInGame($player, true);
            return true;
        }

        if ($this->manager->isInArena($player) && ($this->manager->isInSpawn($to) || !($this->manager->getWorldManager()->isInGameArea($to)))) {
            return false;
        }
        return true;
    }
}