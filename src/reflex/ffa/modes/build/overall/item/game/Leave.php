<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\item\game;

use reflex\ffa\modes\build\BuildMode;
use reflex\ffa\modes\build\overall\item\BuildItemTypeIds;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use reflex\player\PracticePlayer;
use Override;

class Leave extends Item implements BuildItem
{
    public function __construct()
    {
        parent::__construct(new ItemIdentifier(BuildItemTypeIds::LEAVE), "Leave");
    }

    #[Override]
    public function onUse(PracticePlayer $player, BuildMode $manager): void
    {
        if ($manager->isInArena($player)) {
            return;
        }

        $manager->getFFAManager()->removeFromFFA($player);
    }

    #[Override]
    public function getMaxStackSize(): int
    {
        return self::MAX_STACK_SIZE;
    }
}