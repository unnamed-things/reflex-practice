<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\player\Player;

abstract class DuelKit
{
    abstract public function give(Player $player): void;
}