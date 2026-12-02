<?php

declare(strict_types=1);

namespace reflex\entity\types;

use pocketmine\block\Block;
use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Location;
use pocketmine\entity\projectile\Throwable;
use pocketmine\math\RayTraceResult;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\types\entity\EntityIds;
use pocketmine\player\Player;
use pocketmine\world\particle\CriticalParticle;
use pocketmine\world\particle\HugeExplodeSeedParticle;
use pocketmine\world\sound\ExplodeSound;

final class PracticeFireball extends Throwable {

    protected float $gravity = 0.0;
    protected float $drag = 0.0;
    private bool $explode = false;
    private float $strength = 3.2;

    public static function getNetworkTypeId(): string {
        return EntityIds::FIREBALL;
    }

    public function __construct(Location $location, ?Entity $shooter, ?CompoundTag $nbt = null) {
        parent::__construct($location, $shooter, $nbt);
        $this->setScale(0.3);
    }

    protected function getInitialSizeInfo(): EntitySizeInfo {
        return new EntitySizeInfo(0.3, 0.3);
    }

    public function onUpdate(int $tick): bool {
        if ($this->closed) return false;
        $this->timings->startTiming();
        $updated = parent::onUpdate($tick);

        if (!$this->explode) {
            $l = $this->location;
            $this->getWorld()->addParticle(
                $l->add(0.25 + rand(-100, 100) / 500, 0.25 + rand(-100, 100) / 500, 0.25 + rand(-100, 100) / 500),
                new CriticalParticle(2)
            );
        }

        if ($this->onGround) $this->explode = true;

        if ($this->ticksLived > 1200 || $this->explode) {
            foreach ($this->getWorld()->getNearbyEntities($this->getBoundingBox()->expandedCopy(2, 2, 2)) as $e) {
                if ($e instanceof Player) {
                    $dir = $e->getPosition()->subtractVector($this->location->asVector3())->normalize();
                    $e->setMotion(new Vector3($dir->x * $this->strength, 0.3 * $this->strength, $dir->z * $this->strength));
                }
            }
            $this->kill();
            $updated = true;
        }

        $this->timings->stopTiming();
        return $updated;
    }

    public function onHitEntity(Entity $entityHit, RayTraceResult $hitResult): void {
        parent::onHitEntity($entityHit, $hitResult);
        $this->explode = true;
        $this->getWorld()->addSound($entityHit->getPosition(), new ExplodeSound());
    }

    public function onHitBlock(Block $blockHit, RayTraceResult $hitResult): void {
        parent::onHitBlock($blockHit, $hitResult);
        $this->explode = true;
        $p = $blockHit->getPosition();
        $this->getWorld()->addParticle($p, new HugeExplodeSeedParticle());
        $this->getWorld()->addSound($p, new ExplodeSound());
    }
}