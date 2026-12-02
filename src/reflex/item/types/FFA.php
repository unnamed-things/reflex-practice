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

class FFA extends Sword implements CustomItem
{
	public function __construct()
	{
		parent::__construct(new ItemIdentifier(ItemTypeIds::DIAMOND_SWORD), 'FFA', ToolTier::DIAMOND());

		$this->setUnbreakable();
		$this->setCustomName(TextFormat::RESET . 'FFA');
	}

	public function onUse(Player $player) : void
	{
		Reflex::getInstance()->getFFAManager()->sendFFAMenu($player);
	}
}