<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\item\VanillaItems;
use pocketmine\player\Player;

class Spleef extends DuelKit
{
    public function give(Player $player): void
    {
        if (!$player->isConnected()) {
            return;
        }

        $inventory = $player->getInventory();

        $shovel = VanillaItems::DIAMOND_SHOVEL();
        $shovel->setUnbreakable();

        $inventory->addItem($shovel);
    }
}