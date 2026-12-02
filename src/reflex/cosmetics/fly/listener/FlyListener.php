<?php

declare(strict_types=1);

namespace reflex\cosmetics\fly\listener;

use reflex\player\PracticePlayer;
use reflex\cosmetics\fly\FlyManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use IvanCraft623\RankSystem\event\UserPermissionSetEvent;
use IvanCraft623\RankSystem\event\UserPermissionRemoveEvent;

final class FlyListener implements Listener {

    public function __construct(private FlyManager $flyManager) {}

    /**
     * @priority MONITOR
     */
    public function onPlayerJoin(PlayerJoinEvent $event): void {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->flyManager->checkFlyPermission($player);
            $this->flyManager->updateFlyStatus($player);
        }
    }

    /**
     * @priority MONITOR
     */
    public function onPermissionSet(UserPermissionSetEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->flyManager->checkFlyPermission($player);
            $this->flyManager->updateFlyStatus($player);
        }
    }

    /**
     * @priority MONITOR
     */
    public function onPermissionRemove(UserPermissionRemoveEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->flyManager->checkFlyPermission($player);
            $this->flyManager->updateFlyStatus($player);
        }
    }
}