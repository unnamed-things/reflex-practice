<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\event;

use reflex\player\PracticePlayer;
use Override;

class PlayerKillPlayerEvent extends BuildEvent
{
    public function __construct(
        private readonly PracticePlayer $killer,
        private readonly PracticePlayer $victim
    ) {
    }

    public function getKiller(): PracticePlayer
    {
        return $this->killer;
    }

    public function getVictim(): PracticePlayer
    {
        return $this->victim;
    }
}