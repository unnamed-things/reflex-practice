<?php

declare(strict_types=1);

namespace reflex\duels\task;

use reflex\duels\DuelsManager;
use pocketmine\scheduler\Task;

final class DuelsTask extends Task
{
    public function __construct(private readonly DuelsManager $duelsManager)
    {
    }

    public function onRun(): void
    {
        foreach ($this->duelsManager->getDuels() as $duel) {
            $duel->getState()->run();
        }
        $this->duelsManager->getQueue()->updateScoreboards();
    }
}