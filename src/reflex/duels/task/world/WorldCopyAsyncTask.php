<?php

declare(strict_types=1);

namespace reflex\duels\task\world;

use pocketmine\scheduler\AsyncTask;
use pocketmine\utils\Filesystem;
use Closure;

class WorldCopyAsyncTask extends AsyncTask
{
    private const string TLS_KEY_COMPLETION = "completion";

    public function __construct(
        private readonly string $source,
        private readonly string $destination,
        Closure $onCompletion
    ) {
        $this->storeLocal(self::TLS_KEY_COMPLETION, $onCompletion);
    }

    public function onRun(): void
    {
        Filesystem::recursiveCopy($this->source, $this->destination);
    }

    public function onCompletion(): void
    {
        ($this->fetchLocal(self::TLS_KEY_COMPLETION))();
    }
}