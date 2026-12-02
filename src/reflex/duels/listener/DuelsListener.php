<?php

declare(strict_types=1);

namespace reflex\duels\listener;

use reflex\duels\state\DuelStateEnd;
use reflex\duels\DuelsManager;
use reflex\player\PracticePlayer;
use reflex\item\types\Duels as DuelsItem;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerItemUseEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;

final readonly class DuelsListener implements Listener
{
    public function __construct(private DuelsManager $duelsManager)
    {
    }

    public function handlePlayerQuit(PlayerQuitEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            $player->getDuel()?->getPlayersHolder()->removePlayer($player);
            $inviteManager = $this->duelsManager->getInviteManager();
            $inviteManager->removeAllInvitesTo($player);
            $inviteManager->removeAllInvitesFrom($player);
            $this->duelsManager->getQueue()->removePlayer($player);
        }
    }

    public function handleEntityDamage(EntityDamageEvent $event): void
    {
        $player = $event->getEntity();
        if ($player instanceof PracticePlayer && !($event->isCancelled())) {
            if (($duel = $player->getDuel()) !== null) {
                if (!($duel->getEventHandler()->onPlayerDamage($player, $event->getCause()))) {
                    $event->cancel();
                } elseif ($duel->isDamageDisabled()) {
                    $event->setModifier(0, EntityDamageEvent::MODIFIER_CRITICAL);
                }
            }
        }
    }

    public function handleEntityDamageByEntity(EntityDamageByEntityEvent $event): void
    {
        $player = $event->getEntity();
        $damager = $event->getDamager();

        if ($player instanceof PracticePlayer && $damager instanceof PracticePlayer && !$event->isCancelled()) {
            if ($this->duelsManager->getPlugin()->getLobbyManager()->isInLobby($player) && $this->duelsManager->getPlugin()->getLobbyManager()->isInLobby($damager)) {
                $item = $damager->getInventory()->getItemInHand();
                if ($item instanceof DuelsItem) {
                    $event->cancel();
                    $this->duelsManager->getMenuManager()->sendInviteTypeMenu($damager, $player);
                    return;
                }
            }

            if (($duel = $player->getDuel()) !== null) {
                if ($duel !== $damager->getDuel()) {
                    $event->cancel();
                    return;
                }

                if (($player->getHealth() - $event->getFinalDamage()) <= 0) {
                    $event->cancel();
                    $duel->getEventHandler()->onPlayerKillPlayer($player, $damager);
                    return;
                }

                if (!($duel->getEventHandler()->onPlayerDamageByPlayer($player, $damager, $event->getCause()))) {
                    $event->cancel();
                }
            }
        }
    }

    public function handleBlockPlace(BlockPlaceEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer && ($duel = $player->getDuel()) !== null) {
            if (!($duel->isBlockPlacingAllowed())) {
                $event->cancel();
                return;
            }

            if ($duel->getWorldManager()->getWorld() !== $player->getWorld()) {
                $event->cancel();
                return;
            }

            if (!($duel->getEventHandler()->onPlayerPlaceBlock($player, $event->getItem(), $event->getTransaction()))) {
                $event->cancel();
            }
        }
    }

    public function handleBlockBreak(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer && ($duel = $player->getDuel()) !== null) {
            if (!($duel->isBlockPlacingAllowed())) {
                $event->cancel();
                return;
            }

            if ($duel->getWorldManager()->getWorld() !== $player->getWorld()) {
                $event->cancel();
                return;
            }

            if (!($duel->getEventHandler()->onPlayerBreakBlock($player, $event->getBlock()))) {
                $event->cancel();
            }
        }
    }

    public function handlePlayerMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer && ($duel = $player->getDuel()) !== null) {
            if (!($duel->getEventHandler()->onPlayerMove($player, $event->getTo()))) {
                $event->cancel();
            }
        }
    }

    public function handlePlayerItemUse(PlayerItemUseEvent $event): void
    {
        if ($event->isCancelled()) {
            return;
        }

        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            if (($duel = $player->getDuel()) !== null) {
                if ($duel->getState() instanceof DuelStateEnd) {
                    $event->cancel();
                }
            }
        }
    }
}