<?php

declare(strict_types=1);

namespace reflex\cooldown;

use pocketmine\player\Player;

class Cooldown
{
	private int $duration;
	private readonly int $fixedDuration;

	public function __construct(
		private readonly Player $player,
		private readonly CooldownType $type
	) {
		$this->fixedDuration = $this->duration = match ($this->type) {
			CooldownType::EnderPearl => CooldownManager::ENDER_PEARL
		};
	}

	public function getPlayer() : Player
	{
		return $this->player;
	}

	public function getType() : CooldownType
	{
		return $this->type;
	}

	public function getDuration() : int
	{
		return $this->duration;
	}

	public function getFixedDuration() : int
	{
		return $this->fixedDuration;
	}

	public function decreaseDuration() : void
	{
		--$this->duration;
	}
}