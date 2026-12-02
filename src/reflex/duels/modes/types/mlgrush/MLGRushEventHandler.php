<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\mlgrush;

use reflex\duels\DuelsEventHandler;
use reflex\duels\modes\Duel;
use reflex\player\PracticePlayer;
use reflex\sound\VanillaSounds;
use pocketmine\block\Bed;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\Item;
use pocketmine\world\BlockTransaction;
use pocketmine\entity\Location;
use pocketmine\player\Player;

final readonly class MLGRushEventHandler extends DuelsEventHandler
{
    /** @var MLGRush */
    protected Duel $duel;

    public function onPlayerBreakBlock(PracticePlayer $player, Block $block): bool
    {
        if ($block instanceof Bed) {
            $spawnManager = $this->duel->getSpawnManager();
            if ($spawnManager->getPlayerSpawn($player)->distance($block->getPosition()) > 20) {
                $pointManager = $this->duel->getPointManager();
                $pointManager->addPoint($player);
                
                VanillaSounds::RANDOM_ORB()->send($player);

                $this->duel->getBlockManager()->clear();

                if ($pointManager->getPoints($player) >= MLGRush::MAX_POINTS) {
                    parent::onPlayerKillPlayer($player, $this->duel->getOpponentManager()->getOpponent($player), true);
                    return false;
                }

                foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                    $spawn = $spawnManager->getPlayerSpawn($player);
                    $player->teleport($spawn, $spawn->yaw, $spawn->pitch);
                    $player->getInventory()->clearAll();
                    $this->duel->getKit()->give($player);
                }
            }
            return false;
        }

        $blockManager = $this->duel->getBlockManager();
        $hasBlock = $blockManager->isBlockPlaced($block);
        if ($hasBlock) {
            $blockManager->removePlacedBlock($block);
        }

        return $hasBlock;
    }

    public function onPlayerPlaceBlock(PracticePlayer $player, Item $item, BlockTransaction $blockTransaction): bool
    {
        if ($item->getTypeId() === -BlockTypeIds::SANDSTONE) {
            $this->duel->getBlockManager()->addPlacedBlock($blockTransaction);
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