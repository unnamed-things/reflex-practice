<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\fireballfight;

use reflex\duels\DuelsEventHandler;
use reflex\duels\modes\Duel;
use reflex\player\PracticePlayer;
use reflex\sound\VanillaSounds;
use reflex\util\Translator;
use pocketmine\block\Bed;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\Item;
use pocketmine\world\BlockTransaction;

final readonly class FireballFightEventHandler extends DuelsEventHandler
{
    /** @var FireballFight */
    protected Duel $duel;

    public function onPlayerBreakBlock(PracticePlayer $player, Block $block): bool
    {
        if ($block instanceof Bed) {
            $spawnManager = $this->duel->getSpawnManager();
            $blockPos = $block->getPosition();

            $isOwnBed = $spawnManager->getPlayerSpawn($player)->distance($blockPos) <= 10;

            if ($isOwnBed) {
                $player->sendTranslatedMessage("duel.bed.break.own", prefix: false);
                return false;
            }

            $opponent = $this->duel->getOpponentManager()->getOpponent($player);
            if ($opponent !== null) {
                $player->sendTranslatedMessage("duel.bed.break.opponent", prefix: false);
                $opponent->sendTitle(Translator::translate("duel.bed.destroyed.title", $opponent), Translator::translate("duel.bed.destroyed.subtitle", $opponent));
            }

            VanillaSounds::MOB_WITHER_DEATH()->send([$player, $opponent]);
            return true;
        }

        $blockManager = $this->duel->getBlockManager();
        if ($blockManager->isBlockPlaced($block)) {
            $blockManager->removePlacedBlock($block);
            return true;
        }

        return false;
    }

    public function onPlayerPlaceBlock(PracticePlayer $player, Item $item, BlockTransaction $blockTransaction): bool
    {
        if ($item->getTypeId() === BlockTypeIds::SANDSTONE) {
            $this->duel->getBlockManager()->addPlacedBlock($blockTransaction);
            return true;
        }
        return false;
    }

    public function onPlayerDamage(PracticePlayer $player, int $cause): bool
    {
        if ($cause === EntityDamageEvent::CAUSE_VOID) {
            $spawn = $this->duel->getSpawnManager()->getPlayerSpawn($player);
            $world = $spawn->getWorld();

            $bedFound = false;
            for ($x = -10; $x <= 10; $x++) {
                for ($y = -3; $y <= 3; $y++) {
                    for ($z = -10; $z <= 10; $z++) {
                        $block = $world->getBlock($spawn->add($x, $y, $z));
                        if ($block instanceof Bed) {
                            $bedFound = true;
                            break 3;
                        }
                    }
                }
            }

            if ($bedFound) {
                $player->teleport($spawn, $spawn->yaw, $spawn->pitch);
                $this->duel->getKit()->give($player);
            } else {
                $killer = $this->duel->getOpponentManager()->getOpponent($player);
                parent::onPlayerKillPlayer($player, $killer, true);
            }
            return false;
        }

        return parent::onPlayerDamage($player, $cause);
    }

    public function onPlayerKillPlayer(PracticePlayer $player, PracticePlayer $killer, bool $toOpponent = false): void
    {
        $spawn = $this->duel->getSpawnManager()->getPlayerSpawn($player);
        $world = $spawn->getWorld();

        $bedFound = false;
        for ($x = -10; $x <= 10; $x++) {
            for ($y = -3; $y <= 3; $y++) {
                for ($z = -10; $z <= 10; $z++) {
                    $block = $world->getBlock($spawn->add($x, $y, $z));
                    if ($block instanceof Bed) {
                        $bedFound = true;
                        break 3;
                    }
                }
            }
        }

        if (!$bedFound) {
            parent::onPlayerKillPlayer($player, $killer, true);
            return;
        }

        $player->teleport($spawn, $spawn->yaw, $spawn->pitch);
        $this->duel->getKit()->give($player);
    }
}