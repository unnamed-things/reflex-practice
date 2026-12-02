<?php

declare(strict_types=1);

namespace reflex\cosmetics\tags\listener;

use reflex\player\PracticePlayer;
use reflex\cosmetics\tags\TagManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use IvanCraft623\RankSystem\event\UserPermissionSetEvent;
use IvanCraft623\RankSystem\event\UserPermissionRemoveEvent;

final readonly class TagListener implements Listener {

    public function __construct(private TagManager $tagManager) {}

    /**
     * @priority MONITOR
     */
    public function onPlayerJoin(PlayerJoinEvent $event): void {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkTagPermission($player);
        }
    }

    /**
     * @priority MONITOR
     */
    public function onPermissionSet(UserPermissionSetEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkTagPermission($player);
        }
    }

    /**
     * @priority MONITOR
     */
    public function onPermissionRemove(UserPermissionRemoveEvent $event): void {
        $player = $event->getSession()->getPlayer();
        if ($player instanceof PracticePlayer) {
            $this->checkTagPermission($player);
        }
    }

    private function checkTagPermission(PracticePlayer $player): void {
        $currentTag = $this->tagManager->getCurrentTag($player);

        if ($currentTag !== null) {
            if (!$player->hasPermission($currentTag->getPermission())) {
                $this->tagManager->removeTag($player);
            }
        }
    }
}