<?php

declare(strict_types=1);

namespace reflex\lobby\task;

use pocketmine\scheduler\Task;
use reflex\lobby\LobbyManager;
use reflex\player\PracticePlayer;

final class LobbyTask extends Task
{
    public function __construct(
        private readonly LobbyManager $lobbyManager
    ) {}

    public function onRun(): void
    {
        foreach ($this->lobbyManager->getPlugin()->getServer()->getOnlinePlayers() as $player) {
            if (!$player instanceof PracticePlayer || !$player->isConnected()) {
                continue;
            }

            if ($this->lobbyManager->isInLobby($player)) {
                $this->lobbyManager->updateScoreboard($player);
            }
        }
    }
}