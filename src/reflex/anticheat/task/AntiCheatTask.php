<?php

namespace reflex\anticheat\task;

use pocketmine\scheduler\Task;
use pocketmine\player\Player;
use reflex\anticheat\AntiCheatManager;

class AntiCheatTask extends Task {
    
    public function __construct(private AntiCheatManager $manager) {}
    
    public function onRun(): void {
        foreach ($this->manager->getPlugin()->getServer()->getOnlinePlayers() as $player) {
            $violationData = $this->manager->getViolationData($player->getName());
            
            foreach ($this->manager->getCheckManager()->getEnabledChecks() as $check) {
                $violationData->decayViolation(
                    $check->getIdentifier(),
                    $check->getViolationDecay()
                );
            }
        }
    }
}