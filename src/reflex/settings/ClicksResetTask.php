<?php

declare(strict_types=1);

namespace reflex\settings;

use reflex\player\PracticePlayer;
use pocketmine\Server;
use pocketmine\scheduler\Task;

final class ClicksResetTask extends Task
{
	public function onRun() : void
	{
		/** @var PracticePlayer $player */
		foreach (Server::getInstance()->getOnlinePlayers() as $player) {
			if (0 === $player->getClicksData()->getClicks()) {
				$player->getClicksData()->resetClicks();
			}
		}
	}
}