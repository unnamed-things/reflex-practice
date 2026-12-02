<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\listener;

use reflex\ffa\modes\build\block\BlockManager;
use reflex\ffa\modes\build\BuildMode;
use reflex\ffa\modes\build\overall\item\game\BuildItem;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\block\BlockUpdateEvent;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerExhaustEvent;
use pocketmine\event\player\PlayerItemUseEvent;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;
use reflex\player\PracticePlayer;

final readonly class GameListener implements Listener
{
    public function __construct(private BuildMode $manager)
    {
    }

    /** @noinspection PhpUnused */
    public function handlePlayerQuit(PlayerQuitEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            if ($this->manager->has($player)) {
                $this->manager->getEventHandler()->onPlayerQuit($player);
            }
        }
    }

    /** @noinspection PhpUnused */
    public function handleEntityDamage(EntityDamageEvent $event): void
    {
        $entity = $event->getEntity();
        if ($entity instanceof PracticePlayer && $this->manager->has($entity)) {
            $cause = $event->getCause();
            if ($cause !== EntityDamageEvent::CAUSE_ENTITY_ATTACK && $cause !== EntityDamageEvent::CAUSE_PROJECTILE) {
                $event->cancel();
                return;
            }
        }

        $eventHandler = $this->manager->getEventHandler();
        if ($event instanceof EntityDamageByEntityEvent) {
            $damager = $event->getDamager();
            if (!($entity instanceof PracticePlayer && $damager instanceof PracticePlayer)) {
                return;
            }

            if ($this->manager->has($entity) xor $this->manager->has($damager)) {
                $event->cancel();
                return;
            }

            if (!($this->manager->has($entity) && $this->manager->has($damager))) {
                return;
            }

            if ($this->manager->isInSpawn($entity) || $this->manager->isInSpawn($damager)) {
                $event->cancel();
                return;
            }

            if ($entity === $damager) {
                $event->cancel();
                return;
            }

            if ($entity->getHealth() - $event->getFinalDamage() <= 0) {
                $event->cancel();
                $eventHandler->onPlayerKillPlayer($damager, $entity);
            } elseif (!($eventHandler->onPlayerDamageByPlayer($damager, $entity))) {
                $event->cancel();
            }
        }
    }

    /** @noinspection PhpUnused */
    public function handlePlayerMove(PlayerMoveEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer) {
            if (!($event->isCancelled()) && $this->manager->has($player)) {
                if (!($this->manager->getEventHandler()->onPlayerMove($player, $event->getTo()))) {
                    $event->cancel();
                }
            }
        }
    }

    /** @noinspection PhpUnused */
    public function handleBlockPlace(BlockPlaceEvent $event): void
    {
        $player = $event->getPlayer();
        /** @var $player PracticePlayer */
        if (!($this->manager->has($player))) {
            return;
        }

        /** @var Block $block */
        foreach ($event->getTransaction()->getBlocks() as [$x, $y, $z, $block]) {
            if (!($this->manager->getEventHandler()->onBlockPlace($player, $block))) {
                $event->cancel();
                BlockManager::sendForceFieldParticle($player, $block->getPosition());
                break;
            }
        }
    }

    /** @noinspection PhpUnused */
    public function handleBlockBreak(BlockBreakEvent $event): void
    {
        $player = $event->getPlayer();
        /** @var $player PracticePlayer */
        if ($this->manager->has($player)) {
            $block = $event->getBlock();
            if (!($this->manager->getEventHandler()->onBlockBreak($player, $block))) {
                $event->cancel();
                BlockManager::sendForceFieldParticle($player, $block->getPosition());
            } else {
                $event->setDrops([]);
            }
        }
    }

    /** @noinspection PhpUnused */
    public function handleBlockUpdate(BlockUpdateEvent $event): void
    {
        $block = $event->getBlock();
        if ($block->getPosition()->getWorld() === $this->manager->getWorldManager()->getWorld() && $block->getTypeId() === BlockTypeIds::LADDER) {
            $event->cancel();
        }
    }

    /** @noinspection PhpUnused */
    public function handlePlayerItemUse(PlayerItemUseEvent $event): void
    {
        $player = $event->getPlayer();
        $item = $event->getItem();
        if ($player instanceof PracticePlayer) {
            if ($item instanceof BuildItem && $this->manager->has($player)) {
                $event->cancel();
                $item->onUse($player, $this->manager);
            }
        }
    }

    /** @noinspection PhpUnused */
    public function handlePlayerExhaust(PlayerExhaustEvent $event): void
    {
        $player = $event->getPlayer();
        if ($player instanceof PracticePlayer && $this->manager->has($player)) {
            $event->cancel();
        }
    }

    /** @noinspection PhpUnused */
    public function handleInventoryTransaction(InventoryTransactionEvent $event): void
    {
        $source = $event->getTransaction()->getSource();
        if ($source instanceof PracticePlayer) {
            if ($this->manager->has($source) && !($this->manager->isInArena($source)) && !($this->manager->getKitManager()->isEditing($source))) {
                $event->cancel();
            }
        }
    }
}