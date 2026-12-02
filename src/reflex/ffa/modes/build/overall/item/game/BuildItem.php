<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\item\game;

use reflex\ffa\modes\build\BuildMode;
use reflex\player\PracticePlayer;

interface BuildItem
{
    public const int MAX_STACK_SIZE = 1;

    public function onUse(PracticePlayer $player, BuildMode $manager): void;
}
