<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\task;

use reflex\ffa\modes\build\BuildMode;
use pocketmine\scheduler\Task;
use Override;

final class GameTask extends Task
{
    public const int DELAY = 20;

    public function __construct(private readonly BuildMode $manager)
    {
    }

    #[Override]
    public function onRun(): void
    {
        $this->manager->update();
    }
}