<?php

namespace reflex\anticheat\check;

use pocketmine\player\Player;

abstract class Check {
    
    public function __construct(
        protected string $name,
        protected CheckType $type,
        protected CheckSubType $subType,
        protected int $maxViolations = 10,
        protected float $violationDecay = 0.1,
        protected bool $enabled = true,
        protected bool $punishable = true
    ) {}
    
    abstract public function check(Player $player, mixed $data): bool;
    
    public function getFullName(): string {
        return sprintf("%s %s", $this->name, $this->subType->getDisplayName());
    }
    
    public function getIdentifier(): string {
        return sprintf("%s:%s", $this->name, $this->subType->value);
    }
    
    public function getType(): CheckType {
        return $this->type;
    }
    
    public function getSubType(): CheckSubType {
        return $this->subType;
    }
    
    public function isEnabled(): bool {
        return $this->enabled;
    }
    
    public function isPunishable(): bool {
        return $this->punishable;
    }
    
    public function getMaxViolations(): int {
        return $this->maxViolations;
    }
    
    public function getViolationDecay(): float {
        return $this->violationDecay;
    }
}