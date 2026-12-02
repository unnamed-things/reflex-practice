<?php

declare(strict_types=1);

namespace reflex\cosmetics\cape\listener;

use reflex\player\PracticePlayer;
use reflex\cosmetics\cape\CapeManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerChangeSkinEvent;
use IvanCraft623\RankSystem\event\UserPermissionSetEvent;
use IvanCraft623\RankSystem\event\UserPermissionRemoveEvent;

final class CapeListener implements Listener {

    public function __construct(private CapeManager $capeManager) {}

    /**
     * @priority MONITOR
     */
    public function onJoin(PlayerJoinEvent $event): void {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            $cape = $this->capeManager->getCurrentCape($player);
            if ($cape !== null) {
                if ($player->hasPermission($cape->getType()->getPermission())) {
                    $this->capeManager->updateSkin($player, $cape);
                } else {
                    $this->capeManager->removeCape($player);
                }
            }
        }
    }

    /**
     * @priority MONITOR
     */
    /*public function onChangeSkin(PlayerChangeSkinEvent $event): void {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            $cape = $this->capeManager->getCurrentCape($player);
            if ($cape !== null) {
                $event->cancel();
                $this->capeManager->updateSkin($player, $cape);
            }
        }
    }*/

    /**
     * @priority MONITOR
     */
    public function onPermissionSet(UserPermissionSetEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkCapePermission($player);
        }
    }

    /**
     * @priority MONITOR
     */
    public function onPermissionRemove(UserPermissionRemoveEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkCapePermission($player);
        }
    }

    private function checkCapePermission(PracticePlayer $player): void {
        $currentCape = $this->capeManager->getCurrentCape($player);

        if ($currentCape !== null) {
            $capeType = $currentCape->getType();

            if (!$player->hasPermission($capeType->getPermission())) {
                $this->capeManager->removeCape($player);
            } else {
                $this->capeManager->updateSkin($player, $currentCape);
            }
        }
    }
}