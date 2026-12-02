<?php

declare(strict_types=1);

namespace reflex\cooldown;

use reflex\Reflex;
use reflex\cooldown\listener\CooldownListener;
use reflex\cooldown\task\CooldownTask;
use pocketmine\player\Player;

final class CooldownManager
{
	public const int ENDER_PEARL = 300;

	/** @var array<string, Cooldown> */
	private array $cooldowns = [];

	public function __construct(Reflex $plugin)
	{
		$plugin->getServer()->getPluginManager()->registerEvents(new CooldownListener($this), $plugin);
		$plugin->getScheduler()->scheduleRepeatingTask(new CooldownTask($this), 1);
	}

	public function getCooldowns() : array
	{
		return $this->cooldowns;
	}

	public function setCooldown(Player $player, CooldownType $type = CooldownType::EnderPearl) : void
	{
		$this->cooldowns[$player->getName()] = new Cooldown($player, $type);
	}

	public function getCooldown(Player $player) : ?Cooldown
	{
		return $this->cooldowns[$player->getName()] ?? null;
	}

	public function removeCooldown(Player $player) : void
	{
		unset($this->cooldowns[$player->getName()]);
	}
}