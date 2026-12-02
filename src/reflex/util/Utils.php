<?php

declare(strict_types=1);

namespace reflex\util;

use DateTimeInterface;
use reflex\Reflex;
use reflex\player\PracticePlayer;
use reflex\settings\SettingsManager;
use pocketmine\entity\Entity;

final class Utils
{

    /**
     * @param int $timestamp
     * @return string
     */
    public static function timestampToDate(int $timestamp): string
    {
        return date('d.m.Y H:i:s', $timestamp);
    }

    /**
     * @param DateTimeInterface $dateTime
     * @return string
     */
    public static function dateTimeToDate(DateTimeInterface $dateTime): string
    {
        return $dateTime->format('d.m.Y H:i:s');
    }

    /**
     * @param Entity $entity
     * @return array
     */
    public static function getViewersFor(Entity $entity): array
    {
        $entityPlayer = $entity->getOwningEntity();
        $plugin = Reflex::getInstance();
        $ffaManager = $plugin->getFFAManager();
        $viewers = $entity->getWorld()->getViewersForPosition($entity->getLocation());

        $newViewers = [];
        foreach ($viewers as $player) {
            if (!$player instanceof PracticePlayer || !$player->isConnected()) {
                continue;
            }

            if ($entity->getOwningEntityId() === $player->getId()) {
                $newViewers[] = $player;
                continue;
            }

            if ($entityPlayer instanceof PracticePlayer && $ffaManager->getEnemyName($entityPlayer) === $player->getName()) {
                $newViewers[] = $player;
                continue;
            }

            if (!SettingsManager::isEnabled($player, "hide_non_opponents") || !$ffaManager->isInCombat($player)) {
                $newViewers[] = $player;
            }
        }
        
        return $newViewers;
    }
}