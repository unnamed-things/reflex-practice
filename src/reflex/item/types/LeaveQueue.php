<?php

declare(strict_types=1);

namespace reflex\item\types;

use reflex\duels\DuelsManager;
use reflex\sound\VanillaSounds;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\ToolTier;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

class LeaveQueue extends Item implements CustomItem
{
	public function __construct(private DuelsManager $duelsManager)
	{
		parent::__construct(new ItemIdentifier(ItemTypeIds::REDSTONE_DUST), 'Leave Queue');

		$this->setCustomName(TextFormat::RESET . 'Leave Queue');
	}

	public function onUse(Player $player) : void
	{
		if (($queue = $this->duelsManager->getQueue())->hasPlayer($player)) {
		     $queue->removePlayer($player, true);
		}
	         VanillaSounds::RANDOM_POP()->send($player);
	}
}