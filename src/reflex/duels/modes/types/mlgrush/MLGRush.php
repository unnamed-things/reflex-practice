<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\mlgrush;

use reflex\duels\block\DuelsBlockManager;
use reflex\duels\point\DuelsPointManager;
use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;

class MLGRush extends Duel
{
    public const int MAX_POINTS = 5;

    protected DuelMode $mode = DuelMode::MLGRush;
    /** @var array<string, int> */

    private DuelsPointManager $pointManager;
    private DuelsBlockManager $blockManager;

    public function setup(): void
    {
        $this->eventHandler = new MLGRushEventHandler($this);
        $this->kit = DuelsKits::MLGRUSH();
        $this->pointManager = new DuelsPointManager();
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

    public function getPointManager(): DuelsPointManager
    {
        return $this->pointManager;
    }

    public function getBlockManager(): DuelsBlockManager
    {
        return $this->blockManager;
    }
}