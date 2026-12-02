<?php

declare(strict_types=1);

namespace reflex\entity\types;

use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\entity\Living;
use pocketmine\entity\projectile\EnderPearl;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\ProjectileHitEntityEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\NetworkBroadcastUtils;
use pocketmine\network\mcpe\protocol\MoveActorAbsolutePacket;
use pocketmine\player\Player;
use pocketmine\world\particle\EndermanTeleportParticle;
use pocketmine\world\sound\EndermanTeleportSound;
use reflex\player\PracticePlayer;
use reflex\util\Utils;

class PracticeEnderPearl extends EnderPearl {
    protected float $gravity = 0.065;
    protected float $drag = 0.0085;

    public function __construct(Location $location, ?Entity $shootingEntity, ?CompoundTag $nbt = null) {
        parent::__construct($location, $shootingEntity, $nbt);
        $this->setScale(0.4);
        
        if($shootingEntity !== null){
            $this->setMotion($shootingEntity->getDirectionVector()->multiply(2.35));
        }
    }

    protected function getInitialSizeInfo(): EntitySizeInfo {
        return new EntitySizeInfo(0.1, 0.1);
    }
    
    public function canCollideWith(Entity $entity): bool {
        $owner = $this->getOwningEntity();
        if ($owner instanceof Player && $entity instanceof Player) {
            if (!$owner->canSee($entity)) {
                return false;
            }
        }
        return parent::canCollideWith($entity);
    }
    
    public function spawnToAll() : void
{
	foreach (Utils::getViewersFor($this) as $p) {
		$this->spawnTo($p);
	}
}

    protected function onHit(ProjectileHitEvent $event): void {
        $entity = $this->getOwningEntity();
        $viewers = Utils::getViewersFor($this);
        if ($entity instanceof Player) {
            $world = $this->getWorld();
            $hitVector = $event->getRayTraceResult()->getHitVector();

            if ($event instanceof ProjectileHitEntityEvent) {
                $hitEntity = $event->getEntityHit();
                if ($hitEntity instanceof Player && !$entity->canSee($hitEntity)) {
                    return;
                }
            }

            $world->addParticle($entity->getPosition(), new EndermanTeleportParticle(), $viewers);
            $world->addSound($entity->getPosition(), new EndermanTeleportSound(), $viewers);
          

            if ($entity->getWorld() === $world) {
                $entity->teleport($hitVector);
                NetworkBroadcastUtils::broadcastPackets(
                    $entity->getViewers(),
                    [MoveActorAbsolutePacket::create(
                        $entity->getId(),
                        $entity->getOffsetPosition($location = $entity->getLocation()),
                        $location->pitch,
                        $location->yaw,
                        $location->yaw,
                        MoveActorAbsolutePacket::FLAG_TELEPORT | ($entity->onGround ? MoveActorAbsolutePacket::FLAG_GROUND : 0)
                    )]
                );
            }
            
            
                if ($event instanceof ProjectileHitEntityEvent) {
                    $entity->attack(new EntityDamageEvent($entity, EntityDamageEvent::CAUSE_CUSTOM, 0));
                }

            $world->addSound($hitVector, new EndermanTeleportSound(), $viewers);
        } else {
            parent::onHit($event);
        }
    }
}