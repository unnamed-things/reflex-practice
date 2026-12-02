<?php

declare(strict_types=1);

namespace reflex\cooldown\task;

use reflex\cooldown\CooldownManager;
use reflex\sound\VanillaSounds;
use pocketmine\scheduler\Task;

final class CooldownTask extends Task
{
	public function __construct(private readonly CooldownManager $cooldownManager)
	{
	}

	public function getCooldownManager() : CooldownManager
	{
		return $this->cooldownManager;
	}

	public function onRun() : void
	{
		$cooldownManager = $this->getCooldownManager();
		foreach ($cooldownManager->getCooldowns() as $cooldown) {
			$player = $cooldown->getPlayer();
			$duration = $cooldown->getDuration();
			if ($duration <= 0) {
				$cooldownManager->removeCooldown($player);
				$player->getXpManager()->setXpAndProgress(0, 0);
				VanillaSounds::NOTE_HAT()->send($player);
				$player->sendTranslatedMessage('cooldown.ready', prefix: false);
			} else {
				$player->getXpManager()->setXpAndProgress((int) (($duration / 20) + 0.9), (float) ($duration / $cooldown->getFixedDuration()));
				$cooldown->decreaseDuration();
			}
		}
	}
}