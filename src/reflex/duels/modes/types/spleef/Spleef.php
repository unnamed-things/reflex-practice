<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\spleef;

use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;

class Spleef extends Duel
{
    protected DuelMode $mode = DuelMode::Spleef;

    public function setup(): void
    {
        $this->eventHandler = new SpleefEventHandler($this);
        $this->kit = DuelsKits::SPLEEF();
        $this->knockBackData = new KnockBackData();
    }

    public function isDamageDisabled(): bool
    {
        return true;
    }
}