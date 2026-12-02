<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\thebridge;

use reflex\duels\block\DuelsBlockManager;
use reflex\duels\point\DuelsPointManager;
use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;

class TheBridge extends Duel
{
    public const int MAX_POINTS = 5;

    protected DuelMode $mode = DuelMode::TheBridge;
    private DuelsPointManager $pointManager;
    private DuelsBlockManager $blockManager;

    public function setup(): void
    {
        $this->eventHandler = new TheBridgeEventHandler($this);
        $this->kit = DuelsKits::THEBRIDGE();
        $this->pointManager = new DuelsPointManager();
        $this->blockManager = new DuelsBlockManager($this);
        $this->knockBackData = new KnockBackData();
    }

    public function isDamageDisabled(): bool
    {
        return false;
    }

    public function isBlockPlacingAllowed(): bool
    {
        return true;
    }

    public function getPointManager(): DuelsPointManager
    {
        return $this->pointManager;
    }

    public function getBlockManager(): DuelsBlockManager
    {
        return $this->blockManager;
    }
}