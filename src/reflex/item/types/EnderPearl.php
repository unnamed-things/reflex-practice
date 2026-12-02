<?php

declare(strict_types=1);

namespace reflex\item\types;

use reflex\entity\types\PracticeEnderPearl as EnderPearlEntity;
use reflex\cooldown\CooldownManager;
use reflex\cooldown\CooldownType;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\item\EnderPearl as VanillaEnderPearl;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemUseResult;
use pocketmine\math\Vector3;
use pocketmine\player\Player;

class EnderPearl extends VanillaEnderPearl
{
	public function __construct(private readonly CooldownManager $cooldownManager, ItemIdentifier $identifier, string $name)
	{
		parent::__construct($identifier, $name);
	}

	public function getThrowForce() : float
	{
		return 2.2;
	}

	public function getCooldownTicks() : int
	{
		return 1;
	}

	public function onClickAir(Player $player, Vector3 $directionVector, array &$returnedItems) : ItemUseResult
	{
		if (($cooldown = $this->cooldownManager->getCooldown($player))?->getType() === CooldownType::EnderPearl) {
			$player->sendTranslatedMessage('cooldown.wait', [(string) (int) (($cooldown->getDuration() / 20) + 0.9)], false);

			return ItemUseResult::FAIL();
		}
		$this->cooldownManager->setCooldown($player);
		$player->sendTranslatedMessage('cooldown.started', prefix: false);

		return parent::onClickAir($player, $directionVector, $returnedItems);
	}

	protected function createEntity(Location $location, Player $thrower) : Throwable
	{
		return new EnderPearlEntity($location, $thrower);
	}
}