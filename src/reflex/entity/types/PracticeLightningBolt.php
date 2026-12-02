<?php

declare(strict_types=1);

namespace reflex\entity\types;

use reflex\settings\SettingsManager;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;

class PracticeLightningBolt extends Entity
{
	public static function getNetworkTypeId() : string
	{
		return EntityIds::LIGHTNING_BOLT;
	}

	public function spawnToAll() : void
	{
		$position = $this->getPosition();
		foreach ($this->getWorld()->getViewersForPosition($this->location) as $viewer) {
			if (!$viewer->isConnected()) {
				continue;
			}

			if (SettingsManager::isEnabled($viewer, 'lightning_kill')) {
				$this->spawnTo($viewer);
				$viewer->getNetworkSession()->sendDataPacket(PlaySoundPacket::create(
					'ambient.weather.thunder',
					$position->getX(),
					$position->getY(),
					$position->getZ(),
					0.3,
					1
				));
			}
		}
	}

	public function onUpdate(int $currentTick) : bool
	{
		parent::onUpdate($currentTick);
		if ($this->ticksLived >= 25) {
			$this->close();

			return false;
		}

		return true;
	}

	protected function getInitialSizeInfo() : EntitySizeInfo
	{
		return new EntitySizeInfo(0.1, 0.1);
	}

	protected function getInitialDragMultiplier() : float
	{
		return 0.0;
	}

	protected function getInitialGravity() : float
	{
		return 0.0;
	}
}