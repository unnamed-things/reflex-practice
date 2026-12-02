<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\task;

use reflex\ffa\modes\build\overall\utils\BuildUtils;
use reflex\ffa\modes\build\world\WorldManager;
use pocketmine\entity\Living;
use pocketmine\scheduler\Task;
use Override;

final class GarbageCollectorTask extends Task
{
    public const int DELAY = 40;

    public function __construct(private readonly WorldManager $manager)
    {
    }

    #[Override]
    public function onRun(): void
    {
        foreach ($this->manager->getWorld()->getEntities() as $entity) {
            if (!($entity instanceof Living) && $entity->ticksLived >= BuildUtils::MAX_ENTITY_TICKS) {
                $entity->flagForDespawn();
                $entity->close();
            }
        }
    }
}