<?php

declare(strict_types=1);

namespace reflex\logger;

use pmmp\thread\ThreadSafeArray;
use pocketmine\snooze\SleeperHandlerEntry;
use pocketmine\snooze\SleeperNotifier;
use pocketmine\thread\log\ThreadSafeLoggerAttachment;
use function spl_object_id;

final class ClientConsoleLoggerAttachment extends ThreadSafeLoggerAttachment{

    /** @var array<int, SleeperNotifier> */
    private static array $notifiers = [];

    public function __construct(
        private readonly SleeperHandlerEntry $sleeperEntry,
        private ThreadSafeArray              $buffer
    ) {}

    public function log(string $level, string $message): void{
        $this->buffer[] = $message;
        $notifier = self::$notifiers[spl_object_id($this)] ??= $this->sleeperEntry->createNotifier();
        $notifier->wakeupSleeper();
    }

    public function __destruct(){
        unset(self::$notifiers[spl_object_id($this)]);
    }
}