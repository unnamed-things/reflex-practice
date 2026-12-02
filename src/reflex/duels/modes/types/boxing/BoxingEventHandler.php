<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\boxing;

use reflex\duels\DuelsEventHandler;
use reflex\duels\modes\Duel;
use reflex\player\PracticePlayer;

final readonly class BoxingEventHandler extends DuelsEventHandler
{
    /** @var Boxing */
    protected Duel $duel;

    public function onPlayerDamageByPlayer(PracticePlayer $player, PracticePlayer $damager, int $cause): bool
    {
        $this->duel->addHit($damager);
        $this->duel->getState()->updateScoreboard($damager);
        $this->duel->getState()->updateScoreboard($player);
        if ($this->duel->getHits($damager) >= Boxing::MAX_HITS) {
            $this->onPlayerKillPlayer($player, $damager);
            return false;
        }
        return true;
    }
}