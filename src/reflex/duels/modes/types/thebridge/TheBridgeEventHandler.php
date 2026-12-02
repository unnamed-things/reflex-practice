<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\thebridge;

use reflex\duels\DuelsEventHandler;
use reflex\duels\modes\Duel;
use reflex\player\PracticePlayer;
use reflex\sound\VanillaSounds;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\Item;
use pocketmine\world\BlockTransaction;
use pocketmine\entity\Location;

final readonly class TheBridgeEventHandler extends DuelsEventHandler
{
    /** @var TheBridge */
    protected Duel $duel;

    public function onPlayerMove(PracticePlayer $player, Location $to): bool
    {
        $block = $to->getWorld()->getBlockAt($to->getFloorX(), $to->getFloorY(), $to->getFloorZ());
        if ($block->getTypeId() == BlockTypeIds::WATER) {
            $spawnManager = $this->duel->getSpawnManager();
            $playerSpawn = $spawnManager->getPlayerSpawn($player);

            if ($playerSpawn->distance($block->getPosition()) <= 15) {
                return true;
            }

            $pointManager = $this->duel->getPointManager();
            $pointManager->addPoint($player);
            VanillaSounds::RANDOM_ORB()->send($player);

            $this->duel->getBlockManager()->clear();

            if ($pointManager->getPoints($player) >= TheBridge::MAX_POINTS) {
                parent::onPlayerKillPlayer($player, $this->duel->getOpponentManager()->getOpponent($player), true);
                return false;
            }

            foreach ($this->duel->getPlayersHolder()->getPlayers() as $pl) {
                $spawn = $spawnManager->getPlayerSpawn($pl);
                $pl->teleport($spawn, $spawn->yaw, $spawn->pitch);
                $pl->getInventory()->clearAll();
                $this->duel->getKit()->give($pl);
            }
        }
        return true;
    }

    public function onPlayerPlaceBlock(PracticePlayer $player, Item $item, BlockTransaction $blockTransaction): bool
    {
        if ($item->getTypeId() === BlockTypeIds::SANDSTONE) {
            $this->duel->getBlockManager()->addPlacedBlock($blockTransaction);
            return true;
        }
        return false;
    }

    public function onPlayerBreakBlock(PracticePlayer $player, Block $block): bool
    {
        $blockManager = $this->duel->getBlockManager();
        if ($blockManager->isBlockPlaced($block)) {
            $blockManager->removePlacedBlock($block);
            return true;
        }
        return false;
    }

    public function onPlayerDamage(PracticePlayer $player, int $cause): bool
    {
        if ($cause === EntityDamageEvent::CAUSE_VOID) {
            $spawn = $this->duel->getSpawnManager()->getPlayerSpawn($player);
            $player->teleport($spawn, $spawn->yaw, $spawn->pitch);
            $this->duel->getKit()->give($player);
            return false;
        }
        return parent::onPlayerDamage($player, $cause);
    }

    public function onPlayerKillPlayer(PracticePlayer $player, PracticePlayer $killer, bool $toOpponent = false): void
    {
        $spawn = $this->duel->getSpawnManager()->getPlayerSpawn($player);
        $player->teleport($spawn, $spawn->yaw, $spawn->pitch);
        $this->duel->getKit()->give($player);
    }
}