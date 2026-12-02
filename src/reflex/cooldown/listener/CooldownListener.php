<?php

declare(strict_types=1);

namespace reflex\cooldown\listener;

use reflex\cooldown\CooldownManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerQuitEvent;

final readonly class CooldownListener implements Listener
{
	public function __construct(private CooldownManager $cooldownManager)
	{
	}

	/**
	 * @noinspection PhpUnused
	 */
	public function handlePlayerQuit(PlayerQuitEvent $event) : void
	{
		$this->getCooldownManager()->removeCooldown($event->getPlayer());
	}

	private function getCooldownManager() : CooldownManager
	{
		return $this->cooldownManager;
	}
}