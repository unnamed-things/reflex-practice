<?php

declare(strict_types=1);

namespace reflex\duels\task\world;

use pocketmine\scheduler\AsyncTask;
use pocketmine\utils\Filesystem;

class WorldDeleteAsyncTask extends AsyncTask
{
    public function __construct(private readonly string $target)
    {
    }

    public function onRun(): void
    {
        Filesystem::recursiveUnlink($this->target);
    }
}