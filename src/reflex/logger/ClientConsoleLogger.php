<?php

declare(strict_types=1);

namespace reflex\logger;

use pmmp\thread\ThreadSafeArray;
use reflex\player\PracticePlayer;
use reflex\Reflex;

final class ClientConsoleLogger
{
    private static ?ClientConsoleLoggerAttachment $attachment = null;
    private static ?int $notifierId = null;

    public static function init(Reflex $plugin): void
    {
        $server = $plugin->getServer();
        $buffer = new ThreadSafeArray();

        $sleeperEntry = $server->getTickSleeper()->addNotifier(
            static function() use ($server, $buffer): void {
                $targets = array_filter(
                    $server->getOnlinePlayers(),
                    static fn(PracticePlayer $player): bool => $player->isClientConsoleEnabled()
                );

                while (($line = $buffer->shift()) !== null) {
                    $server->broadcastMessage($line, $targets);
                }
            }
        );

        self::$notifierId = $sleeperEntry->getNotifierId();
        self::$attachment = new ClientConsoleLoggerAttachment($sleeperEntry, $buffer);

        $server->getLogger()->addAttachment(self::$attachment);
        
        $plugin->getCommandManager()->loadCommand(new ClientConsoleCommand());
    }

    public static function close(Reflex $plugin): void
    {
        $server = $plugin->getServer();

        if (self::$attachment !== null) {
            $server->getLogger()->removeAttachment(self::$attachment);
            self::$attachment = null;
        }

        if (self::$notifierId !== null) {
            $server->getTickSleeper()->removeNotifier(self::$notifierId);
            self::$notifierId = null;
        }
    }
}