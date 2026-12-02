<?php

declare(strict_types=1);

namespace reflex\duels\modes\types;

use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;
use pocketmine\inventory\Inventory;
use pocketmine\item\ItemTypeIds;

class GApple extends Duel
{
    protected DuelMode $mode = DuelMode::GApple;

    public function setup(): void
    {
        $this->kit = DuelsKits::GAPPLE();
        $this->knockBackData = new KnockBackData();
    }

    public static function countGapples(Inventory $inventory): int
    {
        $gapples = 0;
        foreach ($inventory->getContents() as $item) {
            if ($item->getTypeId() === ItemTypeIds::GOLDEN_APPLE) {
                $gapples++;
            }
        }
        return $gapples;
    }
}