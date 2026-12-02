<?php

declare(strict_types=1);

namespace reflex\ffa\listener;

use reflex\player\PracticePlayer;
use reflex\ffa\FFAManager;
use reflex\util\Translator;
use XeonCh\Mace\item\Wind;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerItemUseEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\player\PlayerRespawnEvent;
use pocketmine\item\Arrow;
use pocketmine\item\Bow;
use pocketmine\item\ConsumableItem;
use pocketmine\item\EnderPearl;
use pocketmine\item\SplashPotion;
use pocketmine\player\GameMode;

final class FFAListener implements Listener
{

    public function __construct(private FFAManager $ffaManager)
    {}

    /**
     * @noinspection PhpUnused
     *
     * @param EntityDamageEvent $event
     * @return void
     */
    public function handleEntityDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();
        $ffaManager = $this->ffaManager;

        if (!($entity instanceof PracticePlayer)) {
            return;
        }

        if ($event instanceof EntityDamageByEntityEvent) {
            $damager = $event->getDamager();

            if (!($damager instanceof PracticePlayer)) {
                return;
            }

            if ($ffaManager->isInFFA($entity) && $ffaManager->isInFFA($damager)) {
                if ($entity->getName() === $damager->getName()) {
                    $event->cancel();
                    return;
                }
                
                if ($ffaManager->getMidFightManager()->isInArena($entity)) {
                    $event->setModifier(0, EntityDamageEvent::MODIFIER_CRITICAL);
                }

                if ($ffaManager->isInCombat($damager) && $ffaManager->getEnemyName($damager) !== $entity->getName()) {
                    $damager->sendTip(Translator::translate('ffa.in_combat.self', $damager));
                    $event->cancel();
                    return;
                }

                if ($ffaManager->isInCombat($entity) && $ffaManager->getEnemyName($entity) !== $damager->getName()) {
                    $damager->sendTip(Translator::translate('ffa.in_combat.player', $damager, [$entity->getName(), $ffaManager->getEnemyName($entity)]));
                    $event->cancel();
                    return;
                }

                if (!($ffaManager->isInCombat($damager) && $ffaManager->isInCombat($entity))) {
                    $damager->sendTranslatedMessage('ffa.combat.started', [$entity->getName()], false);
                    $entity->sendTranslatedMessage('ffa.combat.started', [$damager->getName()], false);

                    $ffaManager->setCombatStatus($damager, $entity);

                    $ffaManager->hidePlayers($damager);
                    $ffaManager->hidePlayers($entity);
                    return;
                }

                if ($entity->getHealth() - $event->getFinalDamage() <= 0) {
                    $cooldownManager = $this->ffaManager->getPlugin()->getCooldownManager();

                    $ffaManager->showPlayers($entity);
                    $ffaManager->showPlayers($damager);

                    $ffaManager->removeCombatStatus($entity);
                    $ffaManager->removeCombatStatus($damager);

                    $entity->doDeathAnimation($damager->getLocation());

                    $ffaManager->processKill($entity, $damager);
                    $ffaManager->setSpectator($entity, $damager->getPosition());

                    if ($cooldownManager->getCooldown($entity) !== null) {
                        $cooldownManager->removeCooldown($entity);
                    }

                    if ($cooldownManager->getCooldown($damager) !== null) {
                        $cooldownManager->removeCooldown($damager);
                    }

                    $damager->sendTranslatedMessage('ffa.combat.reduced', prefix: false);

                    $event->cancel();
                    return;
                }

                $ffaManager->updateCombatTime($damager, $entity);
                return;
            }
        }

        if ($event->getCause() === EntityDamageEvent::CAUSE_VOID) {
            if ($ffaManager->isInFFA($entity)) {
                $event->cancel();

                if ($ffaManager->isInCombat($entity)) {
                    $damager = $ffaManager->getEnemy($entity);

                    if (!($damager instanceof PracticePlayer)) {
                        return;
                    }

                    $ffaManager->showPlayers($entity);
                    $ffaManager->showPlayers($damager);

                    $ffaManager->removeCombatStatus($entity);
                    $ffaManager->removeCombatStatus($damager);

                    $ffaManager->processKill($entity, $damager);
                    $ffaManager->setSpectator($entity, $damager->getPosition());

                    $damager->sendTranslatedMessage('ffa.combat.reduced', prefix: false);
                } else {
                    $ffaManager->setSpectator($entity, $ffaManager->getArenaPosition($entity));
                }
                return;
            }
        }

        if ($event->getCause() !== EntityDamageEvent::CAUSE_ENTITY_ATTACK) {
            if ($ffaManager->isInFFA($entity)) {
                $event->cancel();
            }
        }
    }


    /**
     * @noinspection PhpUnused
     *
     * @param PlayerRespawnEvent $event
     * @return void
     */
    public function handlePlayerRespawn(PlayerRespawnEvent $event): void
    {
        $player = $event->getPlayer();

        if (!($player instanceof PracticePlayer)) {
            return;
        }

        $ffaManager = $this->ffaManager;
        if ($ffaManager->isInFFA($player)) {
            $ffaManager->toSpawn($player);
        }
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerDeathEvent $event
     * @return void
     */
    public function handlePlayerDeath(PlayerDeathEvent $event): void
    {
        $player = $event->getPlayer();

        if (!($player instanceof PracticePlayer)) {
            return;
        }

        $ffaManager = $this->ffaManager;
        $cooldownManager = $ffaManager->getPlugin()->getCooldownManager();

        if ($ffaManager->isInFFA($player)) {
            $lastDamageCause = $player->getLastDamageCause();

            $event->setDrops([]);
            $event->setXpDropAmount(0);
            $event->setKeepInventory(true);

            if ($lastDamageCause instanceof EntityDamageByEntityEvent) {
                $damager = $lastDamageCause->getDamager();

                if (!($damager instanceof PracticePlayer)) {
                    return;
                }

                $ffaManager->showPlayers($player);
                $ffaManager->showPlayers($damager);

                $ffaManager->removeCombatStatus($player);
                $ffaManager->removeCombatStatus($damager);

                if ($cooldownManager->getCooldown($player) !== null) {
                    $cooldownManager->removeCooldown($player);
                }

                if ($cooldownManager->getCooldown($damager) !== null) {
                    $cooldownManager->removeCooldown($damager);
                }

                $damager->sendTranslatedMessage('ffa.combat.reduced', prefix: false);

                $ffaManager->processKill($player, $damager);
            }
        }
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerItemUseEvent $event
     * @return void
     */
    public function handlePlayerItemUse(PlayerItemUseEvent $event): void
    {
        $player = $event->getPlayer();

        if (!($player instanceof PracticePlayer)) {
            return;
        }

        if ($this->ffaManager->isInFFA($player)) {
            $item = $event->getItem();
            if (!($item instanceof ConsumableItem || $item instanceof SplashPotion || $item instanceof EnderPearl || $item instanceof Arrow || $item instanceof Bow || $item instanceof Wind)) {
                $event->cancel();
            }

            if ($player->getGamemode() === GameMode::SPECTATOR) {
                $event->cancel();
            }
        }
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerJoinEvent $event
     * @return void
     */
    public function handlePlayerJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();

        if (!($player instanceof PracticePlayer)) {
            return;
        }

        foreach ($this->ffaManager->getPlugin()->getServer()->getOnlinePlayers() as $onlinePlayer) {
            if (!($onlinePlayer instanceof PracticePlayer)) {
                continue;
            }

            if (!($onlinePlayer->isConnected())) {
                continue;
            }

            $ffaManager = $this->ffaManager;
            if ($ffaManager->isInCombat($onlinePlayer)) {
                $ffaManager->hidePlayer($onlinePlayer, $player);
            }
        }
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerQuitEvent $event
     * @return void
     */
    public function handlePlayerQuit(PlayerQuitEvent $event): void
    {
        $player = $event->getPlayer();

        if (!($player instanceof PracticePlayer)) {
            return;
        }

        $ffaManager = $this->ffaManager;

        if ($ffaManager->isInFFA($player)) {
            $cooldownManager = $ffaManager->getPlugin()->getCooldownManager();

            if ($ffaManager->hasRespawnDelay($player)) {
                $ffaManager->removeRespawnDelay($player);
            }

            if ($ffaManager->isInCombat($player)) {
                $enemyName = $ffaManager->getEnemyName($player);
                $enemy = $ffaManager->getPlugin()->getServer()->getPlayerExact($enemyName);

                if ($enemy instanceof PracticePlayer) {
                    if ($cooldownManager->getCooldown($enemy) !== null) {
                        $cooldownManager->removeCooldown($enemy);
                    }

                    $ffaManager->showPlayers($enemy);
                    $ffaManager->removeCombatStatus($enemy);

                    $player->doDeathAnimation($enemy->getLocation());
                    $ffaManager->processKill($player, $enemy);

                    $enemy->sendTranslatedMessage('ffa.combat.reduced', prefix: false);
                } else {
                    $ffaManager->removeCombatStatusByName($enemyName);
                }

                $ffaManager->showPlayers($player);
                $ffaManager->removeCombatStatus($player);
            }

            $ffaManager->removeFromFFA($player);
        }
    }
}