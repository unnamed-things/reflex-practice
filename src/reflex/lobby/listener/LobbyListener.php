<?php

declare(strict_types=1);

namespace reflex\lobby\listener;

use reflex\player\PracticePlayer;
use reflex\lobby\LobbyManager;
use reflex\sound\VanillaSounds;
use reflex\configuration\Configuration;
use reflex\util\Translator;
use IvanCraft623\RankSystem\RankSystem;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerEntityInteractEvent;
use pocketmine\event\player\PlayerItemUseEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\player\PlayerRespawnEvent;

final readonly class LobbyListener implements Listener
{

    public function __construct(private LobbyManager $lobbyManager)
    {}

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


        $this->lobbyManager->setPlayerSettings($player);
        $this->lobbyManager->sendMenuItems($player);
        $this->lobbyManager->updateScoreboard($player);
        
        $nameColor = RankSystem::getInstance()->getSessionManager()->get($player)->getHighestRank()->getNameTagFormat()["nameColor"];
        
        $coloredName = $nameColor . $player->getName();

        $player->sendTranslatedMessage("join.message", [Configuration::getSettings()["server-motd"]], false);
        $player->sendTitle(Configuration::getSettings()["server-motd"], Translator::translate("join.subtitle", $player, [$coloredName]));
        VanillaSounds::MOB_CAT_MEOW()->send($player);

        $event->setJoinMessage("§a+ §7| " . $coloredName);
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerMoveEvent $event
     * @return void
     */
    public function handlePlayerMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();

        if (!($player instanceof PracticePlayer)) {
            return;
        }

        if ($this->lobbyManager->isInLobby($player)) {
            if ($player->getLocation()->distance($this->lobbyManager->getPlugin()->getServer()->getWorldManager()->getDefaultWorld()->getSpawnLocation()) > 200) {
                $this->lobbyManager->setPlayerSettings($player);
                $this->lobbyManager->sendMenuItems($player);
                $this->lobbyManager->updateScoreboard($player);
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

        if ($this->lobbyManager->isInLobby($player)) {
            $this->lobbyManager->removeFromLobby($player);
        }
        
        $nameColor = RankSystem::getInstance()->getSessionManager()->get($player)->getHighestRank()->getNameTagFormat()["nameColor"];

        $event->setQuitMessage("§c- §7| " . $nameColor . $player->getName());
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

        if ($this->lobbyManager->isInLobby($player)) {
            $this->lobbyManager->setPlayerSettings($player);
            $this->lobbyManager->sendMenuItems($player);
            $this->lobbyManager->updateScoreboard($player);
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

        if ($this->lobbyManager->isInLobby($player)) {
            $event->setDrops([]);
            $event->setXpDropAmount(0);
        }
    }

    /**
 * @noinspection PhpUnused
 *
 * @param EntityDamageEvent $event
 * @return void
 */
public function handleEntityDamage(EntityDamageEvent $event): void
{
    $entity = $event->getEntity();

    if ($event instanceof EntityDamageByEntityEvent) {
        $damager = $event->getDamager();
        if ($damager instanceof PracticePlayer && $this->lobbyManager->isInLobby($damager)) {
            $event->cancel();
            return;
        }
    }

    if (!($entity instanceof PracticePlayer)) {
        return;
    }

    if ($this->lobbyManager->isInLobby($entity)) {
        if ($event->getCause() === EntityDamageEvent::CAUSE_VOID) {
            $this->lobbyManager->setPlayerSettings($entity);
            $this->lobbyManager->sendMenuItems($entity);
            $this->lobbyManager->updateScoreboard($entity);
        }
        $event->cancel();
    }
}

    /**
     * @noinspection PhpUnused
     *
     * @param InventoryTransactionEvent $event
     * @return void
     */
    public function handleInventoryTransaction(InventoryTransactionEvent $event): void
    {
        $player = $event->getTransaction()->getSource();

        if (!($player instanceof PracticePlayer)) {
            return;
        }

        if ($this->lobbyManager->isInLobby($player)) {
            $event->cancel();
        }
    }
}