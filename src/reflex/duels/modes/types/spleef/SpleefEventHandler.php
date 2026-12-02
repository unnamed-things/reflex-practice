<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\spleef;

use reflex\duels\DuelsEventHandler;
use reflex\player\PracticePlayer;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\entity\Location;

final readonly class SpleefEventHandler extends DuelsEventHandler
{
    public function onPlayerMove(PracticePlayer $player, Location $to): bool
    {
        if ($to->getWorld()->getBlockAt($to->getFloorX(), $to->getFloorY(), $to->getFloorZ())->getTypeId() === BlockTypeIds::WATER) {
            if (($opponent = $this->duel->getOpponentManager()->getOpponent($player)) !== null) {
                $this->onPlayerKillPlayer($player, $opponent, true);
            }
        }
        return true;
    }

    public function onPlayerBreakBlock(PracticePlayer $player, Block $block): bool
    {
        if ($block->getTypeId() === BlockTypeIds::SNOW) {
            return true;
        }

        return parent::onPlayerBreakBlock($player, $block);
    }
}