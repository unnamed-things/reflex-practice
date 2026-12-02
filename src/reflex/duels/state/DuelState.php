<?php

declare(strict_types=1);

namespace reflex\duels\state;

use reflex\duels\modes\Duel;
use reflex\player\PracticePlayer;

abstract class DuelState
{
    protected bool $active = true;

    public function __construct(
        protected readonly Duel $duel
    ) {
        if ($this instanceof DuelStateWaiting) {
            $this->active = false;
        }
        $this->run();
    }

    public function getDuel(): Duel
    {
        return $this->duel;
    }

    public function setActive(bool $active = true): void
    {
        $this->active = $active;
    }

    abstract public function run(): void;

    abstract public function updateScoreboard(PracticePlayer $player): void;
}