<?php

namespace reflex\anticheat\check\impl\movement;

use reflex\anticheat\check\Check;
use reflex\anticheat\check\CheckType;
use reflex\anticheat\check\CheckSubType;
use pocketmine\player\Player;

abstract class MovementCheck extends Check {
    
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
            CheckType::MOVEMENT,
            $subType,
            $maxViolations,
            $violationDecay,
            $enabled,
            $punishable
        );
    }
    
    abstract public function check(Player $player, mixed $data): bool;
}