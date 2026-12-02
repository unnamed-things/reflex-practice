<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\bedfight;

use reflex\duels\block\DuelsBlockManager;
use reflex\duels\point\DuelsPointManager;
use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;

class BedFight extends Duel
{
    protected DuelMode $mode = DuelMode::BedFight;
    
    private DuelsBlockManager $blockManager;

    public function setup(): void
    {
        $this->eventHandler = new BedFightEventHandler($this);
        $this->kit = DuelsKits::BEDFIGHT();
        $this->blockManager = new DuelsBlockManager($this);
        $this->knockBackData = new KnockBackData();
    }

    public function isDamageDisabled(): bool
    {
        return true;
    }

    public function isBlockPlacingAllowed(): bool
    {
        return true;
    }

    public function getBlockManager(): DuelsBlockManager
    {
        return $this->blockManager;
    }
}