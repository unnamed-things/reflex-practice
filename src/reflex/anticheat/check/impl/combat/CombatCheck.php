<?php

namespace reflex\anticheat\check\impl\combat;

use reflex\anticheat\check\Check;
use reflex\anticheat\check\CheckType;
use reflex\anticheat\check\CheckSubType;
use pocketmine\player\Player;

abstract class CombatCheck extends Check {
    
    public function __construct(
        string $name,
        CheckSubType $subType,
        int $maxViolations = 10,
        float $violationDecay = 0.1,
        bool $enabled = true,
        bool $punishable = true
    ) {
        parent::__construct(
            $name,
            CheckType::COMBAT,
            $subType,
            $maxViolations,
            $violationDecay,
            $enabled,
            $punishable
        );
    }
    
    abstract public function check(Player $player, mixed $data): bool;
}