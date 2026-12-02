<?php

declare(strict_types=1);

namespace reflex\duels\modes\types;

use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;
use pocketmine\inventory\Inventory;
use pocketmine\item\ItemTypeIds;

class Mace extends Duel
{
    protected DuelMode $mode = DuelMode::Mace;

    public function setup(): void
    {
        $this->kit = DuelsKits::MACE();
        $this->knockBackData = new KnockBackData(isVanilla: true, delay: 10);
    }
}