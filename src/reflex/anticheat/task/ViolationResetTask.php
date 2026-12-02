<?php

namespace reflex\anticheat\task;

use pocketmine\scheduler\Task;
use reflex\anticheat\AntiCheatManager;

class ViolationResetTask extends Task {
    
    public function __construct(private AntiCheatManager $manager) {}
    
    public function onRun(): void {
        $this->manager->resetAllViolations();
    }
}