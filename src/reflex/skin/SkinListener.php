<?php

declare(strict_types=1);

namespace reflex\skin;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\event\player\PlayerChangeSkinEvent;
use pocketmine\player\Player;
use pocketmine\entity\Skin;

class SkinListener implements Listener
{
    public function onPlayerLogin(PlayerLoginEvent $event): void
    {
        $player = $event->getPlayer();
        $skin = $player->getSkin();
       

        if (SkinManager::isInvalidSkin($skin)) {
            $this->applySkin($player, SkinManager::getSkin());
        }
    }

    public function onPlayerChangeSkin(PlayerChangeSkinEvent $event): void
    {
        $skin = $event->getNewSkin();

        if (SkinManager::isInvalidSkin($skin)) {
            $event->setNewSkin(SkinManager::getSkin());
        }
    }

    private function applySkin(Player $player, Skin $skin): void
    {
        $player->setSkin($skin);
        $player->sendSkin();
    }
}