<?php

declare(strict_types=1);

namespace reflex\item\types;

use reflex\Reflex;
use pocketmine\item\Sword;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ToolTier;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

class Duels extends Sword implements CustomItem
{
	public function __construct()
	{
		parent::__construct(new ItemIdentifier(ItemTypeIds::IRON_SWORD), 'Duels', ToolTier::IRON());

		$this->setUnbreakable();
		$this->setCustomName(TextFormat::RESET . 'Duels');
	}

	public function onUse(Player $player) : void
	{
		Reflex::getInstance()->getDuelsManager()->getMenuManager()->sendQueueTypeMenu($player);
	}
}