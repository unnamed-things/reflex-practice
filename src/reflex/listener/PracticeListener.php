<?php

declare(strict_types=1);

namespace reflex\listener;

use reflex\player\PracticePlayer;
use reflex\Reflex;
use reflex\configuration\Configuration;
use IvanCraft623\RankSystem\event\UserRankSetEvent;
use pocketmine\event\block\BlockBurnEvent;
use pocketmine\event\block\BlockUpdateEvent;
use pocketmine\event\block\LeavesDecayEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\EntityExplodeEvent;
use pocketmine\event\inventory\CraftItemEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerBlockPickEvent;
use pocketmine\event\player\PlayerBucketEmptyEvent;
use pocketmine\event\player\PlayerBucketFillEvent;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\event\player\PlayerDropItemEvent;
use pocketmine\event\player\PlayerExhaustEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\event\server\QueryRegenerateEvent;
use pocketmine\network\mcpe\protocol\GameRulesChangedPacket;
use pocketmine\network\mcpe\protocol\InteractPacket;
use pocketmine\network\mcpe\protocol\types\BoolGameRule;
use pocketmine\player\GameMode;

final readonly class PracticeListener implements Listener
{
    public function __construct(private Reflex $plugin) {}

    /**
     * @param PlayerJoinEvent $event
     * @return void
     */
    public function onPlayerJoin(PlayerJoinEvent $event): void
    {
        $player = $event->getPlayer();
        $player->getNetworkSession()->sendDataPacket(GameRulesChangedPacket::create([
            "doImmediateRespawn" => new BoolGameRule(true, false),
            "showtags" => new BoolGameRule(false, false)
        ]));
    }

    /**
     * @noinspection PhpUnused
     *
     * @param UserRankSetEvent $event
     * @return void
     */
    public function handleUserRankSet(UserRankSetEvent $event): void
    {
        $session = $event->getSession();
        $newRank = $event->getRank();
        
        $oldRanks = $session->getRanks();
        
        foreach ($oldRanks as $rank) {
            if ($rank->getName() !== $newRank->getName()) {
                $session->removeRank($rank);
            }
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

        if (!($entity instanceof PracticePlayer)) {
            return;
        }

        $cause = $event->getCause();
        if ($cause === EntityDamageEvent::CAUSE_SUFFOCATION || $cause === EntityDamageEvent::CAUSE_STARVATION) {
            $event->cancel();
        }

        if ($event instanceof EntityDamageByEntityEvent) {
            $damager = $event->getDamager();
            if (!($damager instanceof PracticePlayer)) {
                return;
            }

            if ($damager->getGamemode() !== GameMode::ADVENTURE) {
                $event->cancel();
            }
        }
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerInteractEvent $event
     * @return void
     */
    public function handlePlayerInteract(PlayerInteractEvent $event): void
    {
        /* @var $player PracticePlayer */
        $player = $event->getPlayer();

        if ($this->plugin->getLobbyManager()->isInLobby($player)) {
            $event->cancel();
        }
    }

    /**
     * @noinspection PhpUnused
     *
     * @param DataPacketReceiveEvent $event
     * @return void
     */
    public function handleDataPacketReceive(DataPacketReceiveEvent $event): void
    {
        $packet = $event->getPacket();
        $player = $event->getOrigin()->getPlayer();

        if ($player !== null) {
            if ($packet instanceof InteractPacket) {
                if ($player->getGamemode() === GameMode::SPECTATOR) {
                    if ($packet->action === InteractPacket::ACTION_OPEN_INVENTORY) {
                        $event->cancel();
                    }
                }
            }
        }
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerDropItemEvent $event
     * @return void
     */
    public function handlePlayerDropItem(PlayerDropItemEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerDeathEvent $event
     * @return void
     */
    public function handlePlayerDeath(PlayerDeathEvent $event): void
    {
        $event->setDeathMessage("");
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerExhaustEvent $event
     * @return void
     */
    public function handlePlayerExhaust(PlayerExhaustEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerBucketEmptyEvent $event
     * @return void
     */
    public function handlePlayerBucketEmpty(PlayerBucketEmptyEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerBucketFillEvent $event
     * @return void
     */
    public function handlePlayerBucketFill(PlayerBucketFillEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param PlayerBlockPickEvent $event
     * @return void
     */
    public function handlePlayerBlockPick(PlayerBlockPickEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param EntityExplodeEvent $event
     * @return void
     */
    public function handleEntityExplode(EntityExplodeEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param BlockBurnEvent $event
     * @return void
     */
    public function handleBlockBurn(BlockBurnEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param BlockUpdateEvent $event
     * @return void
     */
    public function handleBlockUpdate(BlockUpdateEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param CraftItemEvent $event
     * @return void
     */
    public function handleCraftItem(CraftItemEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param LeavesDecayEvent $event
     * @return void
     */
    public function handleLeavesDecay(LeavesDecayEvent $event): void
    {
        $event->cancel();
    }

    /**
     * @noinspection PhpUnused
     *
     * @param QueryRegenerateEvent $event
     * @return void
     */
    public function handleQueryRegenerate(QueryRegenerateEvent $event): void
    {
        $query = $event->getQueryInfo();

        $query->setMaxPlayerCount(count($this->plugin->getServer()->getOnlinePlayers()) + 1);
        $query->setServerName(Configuration::getSettings()["server-name"]);
        $query->setWorld(Configuration::getSettings()["website"]);
        $query->setListPlugins(false);
        $query->setPlugins([]);
    }
}