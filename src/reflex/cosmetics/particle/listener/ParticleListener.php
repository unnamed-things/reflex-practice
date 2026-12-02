<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle\listener;

use reflex\player\PracticePlayer;
use reflex\cosmetics\particle\ParticleManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use IvanCraft623\RankSystem\event\UserPermissionSetEvent;
use IvanCraft623\RankSystem\event\UserPermissionRemoveEvent;

final readonly class ParticleListener implements Listener {

    public function __construct(private ParticleManager $particleManager) {}

    /**
     * @priority MONITOR
     */
    public function onPlayerJoin(PlayerJoinEvent $event): void {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkParticlePermission($player);
        }
    }

    /**
     * @priority MONITOR
     */
    public function onPermissionSet(UserPermissionSetEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkParticlePermission($player);
        }
    }

    /**
     * @priority MONITOR
     */
    public function onPermissionRemove(UserPermissionRemoveEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkParticlePermission($player);
        }
    }

    private function checkParticlePermission(PracticePlayer $player): void {
        $currentParticle = $this->particleManager->getCurrentParticle($player);

        if ($currentParticle !== null) {
            $particleType = $currentParticle->getType();

            if (!$player->hasPermission($particleType->getPermission())) {
                $this->particleManager->removeParticle($player);
            }
        }
    }
}