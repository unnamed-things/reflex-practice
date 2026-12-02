<?php

declare(strict_types=1);

namespace reflex\ffa\task;

use reflex\player\PracticePlayer;
use reflex\ffa\FFAManager;
use reflex\settings\SettingsManager;
use pocketmine\scheduler\Task;

final class FFARespawnTask extends Task
{

    public function __construct(private FFAManager $ffaManager)
    {}

    /**
     * @return void
     */
    public function onRun(): void
    {
        foreach ($this->ffaManager->getPlugin()->getServer()->getOnlinePlayers() as $player) {
            if (!($player instanceof PracticePlayer)) {
                continue;
            }

            if (!($player->isConnected())) {
                continue;
            }

            $ffaManager = $this->ffaManager;

            if ($ffaManager->isInFFA($player)) {
                if ($ffaManager->hasRespawnDelay($player)) {
                    if ($ffaManager->getRespawnDelay($player) <= 0) {
                        $ffaManager->removeRespawnDelay($player);
                        if (SettingsManager::isEnabled($player, 'arena_respawn')) {
                            $ffaManager->joinArenaAgain($player);
                        } else {
                            $ffaManager->toSpawn($player);
                        }
                    } else {
                        $ffaManager->decreaseRespawnDelay($player);
                    }
                }
            }
        }
    }
}