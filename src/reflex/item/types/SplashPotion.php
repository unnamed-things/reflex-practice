<?php

declare(strict_types=1);

namespace reflex\item\types;

use reflex\entity\types\PracticeSplashPotion as SplashPotionEntity;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\item\SplashPotion as VanillaSplashPotion;
use pocketmine\player\Player;

class SplashPotion extends VanillaSplashPotion {
	public function getThrowForce(): float {
		return 0.5;
	}

	protected function createEntity(Location $location, Player $thrower): Throwable {
		return new SplashPotionEntity($location, $thrower, $this->getType());
	}
}
