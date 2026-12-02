<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\fireballfight;

use reflex\duels\block\DuelsBlockManager;
use reflex\duels\point\DuelsPointManager;
use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;

class FireballFight extends Duel
{
    protected DuelMode $mode = DuelMode::FireballFight;
    
    private DuelsBlockManager $blockManager;

    public function setup(): void
    {
        $this->eventHandler = new FireballFightEventHandler($this);
        $this->kit = DuelsKits::FIREBALLFIGHT();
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