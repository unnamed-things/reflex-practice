<?php

declare(strict_types=1);

namespace reflex\duels\modes\types;

use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;
use pocketmine\inventory\Inventory;
use pocketmine\item\ItemTypeIds;

class NoDebuff extends Duel
{
    protected DuelMode $mode = DuelMode::NoDebuff;

    public function setup(): void
    {
        $this->kit = DuelsKits::NODEBUFF();
        $this->knockBackData = new KnockBackData();
    }

    public static function countPotions(Inventory $inventory): int
    {
        $potions = 0;
        foreach ($inventory->getContents() as $item) {
            if ($item->getTypeId() === ItemTypeIds::SPLASH_POTION) {
                $potions++;
            }
        }
        return $potions;
    }
}