<?php

declare(strict_types=1);

namespace reflex\task;

use Random\RandomException;
use reflex\configuration\Configuration;
use pocketmine\scheduler\Task;
use pocketmine\Server;
use function random_int;

final class BroadcastMessagesTask extends Task
{
    /** @var array<string, array> */
    private array $broadcastMessages;

    public function __construct() {
        $this->broadcastMessages = [
            'broadcast.message.shop'    => [Configuration::getSettings()["shop"]],
            'broadcast.message.telegram' => [Configuration::getSettings()["telegram"]],
            'broadcast.message.discord'  => [Configuration::getSettings()["discord"]]
        ];
    }

    /**
     * @throws RandomException
     */
    public function onRun() : void
    {
        $keys = array_keys($this->broadcastMessages);
        $key = $keys[random_int(0, count($keys) - 1)];
        $args = $this->broadcastMessages[$key];

        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            if ($player->isConnected()) {
                $player->sendTranslatedMessage($key, $args, false);
            }
        }
    }
}