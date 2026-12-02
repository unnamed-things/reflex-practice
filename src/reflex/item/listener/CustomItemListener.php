<?php

declare(strict_types=1);

namespace reflex\item\listener;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerItemUseEvent;
use reflex\item\types\CustomItem;

class CustomItemListener implements Listener
{
    public function handleItemUse(PlayerItemUseEvent $event): void
    {
        $item = $event->getItem();
        $player = $event->getPlayer();
        
        if ($item instanceof CustomItem) {
            $event->cancel();
            $item->onUse($player);
        }
    }
}