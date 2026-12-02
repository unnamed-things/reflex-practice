<?php

declare(strict_types=1);

namespace reflex\item\types;

use reflex\shop\ShopManager;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

class Shop extends Item implements CustomItem
{
	public function __construct()
	{
		parent::__construct(new ItemIdentifier(ItemTypeIds::EMERALD), 'Shop');
		
		$this->setCustomName(TextFormat::RESET . 'Shop');
	}

	public function onUse(Player $player) : void
	{
		ShopManager::sendMainMenu($player);
	}
}