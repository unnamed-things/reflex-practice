<?php

declare(strict_types=1);

namespace reflex\item\types;

use reflex\Reflex;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

class Menu extends Item implements CustomItem
{
	public function __construct()
	{
		parent::__construct(new ItemIdentifier(ItemTypeIds::BOOK), 'Menu');
		
		$this->setCustomName(TextFormat::RESET . 'Menu');
	}

	public function onUse(Player $player) : void
	{
		Reflex::getInstance()->getLobbyManager()->sendMenuForm($player);
	}
}