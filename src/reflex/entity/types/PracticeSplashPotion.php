<?php

declare(strict_types=1);

namespace reflex\entity\types;

use reflex\Reflex;
use reflex\util\Utils;
use pocketmine\block\BlockTypeTags;
use pocketmine\block\VanillaBlocks;
use pocketmine\color\Color;
use pocketmine\entity\effect\InstantEffect;
use pocketmine\entity\Entity;
use pocketmine\entity\Living;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\SplashPotion;
use pocketmine\event\entity\ProjectileHitBlockEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\item\PotionType;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\player\Player;
use pocketmine\world\particle\PotionSplashParticle;
use pocketmine\world\sound\PotionSplashSound;

class PracticeSplashPotion extends SplashPotion {
    protected float $gravity = 0.065;
    protected float $drag = 0.01;
    protected float $range = 3.50;
    protected float $fullEffectRange = 1.50;

    public function entityBaseTick(int $tickDiff = 1): bool {
        if ($this->isCollided) {
            $this->flagForDespawn();
        }
        return parent::entityBaseTick($tickDiff);
    }

    public function canCollideWith(Entity $entity): bool {
        return true;
    }

    public function __construct(Location $location, ?Entity $shootingEntity, PotionType $potionType, ?CompoundTag $nbt = null) {
        parent::__construct($location, $shootingEntity, $potionType, $nbt);
        $this->setScale(0.4);
    }
    
    public function spawnToAll() : void
{
	foreach (Utils::getViewersFor($this) as $p) {
		$this->spawnTo($p);
	}
}

    protected function onHit(ProjectileHitEvent $event): void {
        $effects = $this->getPotionEffects();
        $hasEffects = true;
        $owner = $this->getOwningEntity();
        $viewers = Utils::getViewersFor($this);

        if (!$owner instanceof Player) {
            $this->flagForDespawn();
            return;
        }

        if (empty($effects)) {
            $particle = new PotionSplashParticle(PotionSplashParticle::DEFAULT_COLOR());
            $hasEffects = false;
        } else {
            $colors = [];
            foreach ($effects as $effect) {
                for ($j = 0; $j < $effect->getEffectLevel(); ++$j) {
                    $colors[] = $effect->getColor();
                }
            }
            $particle = new PotionSplashParticle(Color::mix(...$colors));
        }

        $this->getWorld()->addParticle($this->location, $particle, $viewers);
        $this->broadcastSound(new PotionSplashSound(), $viewers);

        if ($hasEffects) {
            foreach ($this->getWorld()->getCollidingEntities($this->boundingBox->expandedCopy($this->range, $this->range, $this->range), $this) as $entity) {
                if ($entity instanceof Living && $entity->isAlive()) {
                    if ($entity->getId() === $owner->getId() || ($entity instanceof Player && Reflex::getInstance()->getFFAManager()->canAttack($entity, $owner))) {
                        $distanceSquared = $entity->getPosition()->distanceSquared($this->location);
                        if ($distanceSquared > $this->range ** 2) {
                            continue;
                        }
                        $distance = sqrt($distanceSquared);
                        $distanceMultiplier = $distance <= $this->fullEffectRange ? 1 : 1 - (($distance - $this->fullEffectRange) / $this->range);

                        foreach ($effects as $effect) {
                            if ($effect->getType() instanceof InstantEffect) {
                                $effect->getType()->applyEffect($entity, $effect, $distanceMultiplier, $this);
                            } else {
                                $newDuration = (int) round($effect->getDuration() * 0.75 * $distanceMultiplier);
                                if ($newDuration >= 20) {
                                    $effect->setDuration($newDuration);
                                    $entity->getEffects()->add($effect);
                                }
                            }
                        }
                    }
                }
            }
        } elseif ($event instanceof ProjectileHitBlockEvent && $this->getPotionType()->equals(PotionType::WATER())) {
            $blockIn = $event->getBlockHit()->getSide($event->getRayTraceResult()->getHitFace());
            if ($blockIn->hasTypeTag(BlockTypeTags::FIRE)) {
                $this->getWorld()->setBlock($blockIn->getPosition(), VanillaBlocks::AIR());
            }
            foreach ($blockIn->getHorizontalSides() as $horizontalSide) {
                if ($horizontalSide->hasTypeTag(BlockTypeTags::FIRE)) {
                    $this->getWorld()->setBlock($horizontalSide->getPosition(), VanillaBlocks::AIR());
                }
            }
        }
    }
}