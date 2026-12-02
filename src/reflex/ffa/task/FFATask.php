<?php

declare(strict_types=1);

namespace reflex\ffa\task;

use reflex\player\PracticePlayer;
use reflex\ffa\FFAManager;
use pocketmine\scheduler\Task;

final class FFATask extends Task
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
                $ffaManager->updateScoreboard($player);
                if ($ffaManager->isInCombat($player)) {
                    if ($ffaManager->getCombatTime($player) <= 0) {
                        $ffaManager->showPlayers($player);
                        $ffaManager->removeCombatStatus($player);
                        $player->sendTranslatedMessage('ffa.combat.reduced', prefix: false);
                    } else {
                        $ffaManager->decreaseCombatTime($player);
                    }
                }
            }
        }
    }
}