<?php

declare(strict_types=1);

namespace reflex\item\types;

use pocketmine\player\Player;

interface CustomItem
{
	public function onUse(Player $player) : void;
}