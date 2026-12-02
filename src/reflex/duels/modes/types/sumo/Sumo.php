<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\sumo;

use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\data\KnockBackData;

class Sumo extends Duel
{
    protected DuelMode $mode = DuelMode::Sumo;

    public function setup(): void
    {
        $this->eventHandler = new SumoEventHandler($this);
        $this->kit = DuelsKits::SUMO();
        $this->knockBackData = new KnockBackData();
    }

    public function isDamageDisabled(): bool
    {
        return true;
    }
}