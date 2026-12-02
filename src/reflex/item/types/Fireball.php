<?php

declare(strict_types=1);

namespace reflex\item\types;

use reflex\entity\types\PracticeFireball as FireballEntity;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\item\ProjectileItem;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\player\Player;

class Fireball extends ProjectileItem {

       public function __construct()
	{
		parent::__construct(new ItemIdentifier(ItemTypeIds::FIRE_CHARGE), 'Fire Charge');
	}
	
	public function getThrowForce(): float {
		return 0.5;
	}

	protected function createEntity(Location $location, Player $thrower): Throwable {
		return new FireballEntity($location, $thrower);
	}
}
