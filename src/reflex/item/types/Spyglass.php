<?php

declare(strict_types=1);

namespace reflex\item\types;

use pocketmine\item\Spyglass as VanillaSpyglass;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\utils\TextFormat;

class Spyglass extends VanillaSpyglass
{
	public function __construct()
	{
		parent::__construct(new ItemIdentifier(ItemTypeIds::SPYGLASS), 'Spyglass');
		
		$this->setCustomName(TextFormat::RESET . 'Spyglass');
	}
}