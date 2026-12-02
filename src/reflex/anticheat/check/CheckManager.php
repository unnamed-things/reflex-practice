<?php

namespace reflex\anticheat\check;

use pocketmine\player\Player;
use reflex\anticheat\AntiCheatManager;

class CheckManager {
    
    private array $checks = [];
    
    public function __construct(private AntiCheatManager $manager) {}
    
    public function registerCheck(Check $check): void {
        $this->checks[$check->getIdentifier()] = $check;
    }
    
    public function getCheck(string $identifier): ?Check {
        return $this->checks[$identifier] ?? null;
    }
    
    public function getChecksByType(CheckType $type): array {
        return array_filter($this->checks, fn($check) => $check->getType() === $type);
    }
    
    public function getChecksByName(string $name): array {
        return array_filter($this->checks, fn($check) => $check->getName() === $name);
    }
    
    public function runCheck(Player $player, CheckType $type, mixed $data): void {
        foreach ($this->getChecksByType($type) as $check) {
            if (!$check->isEnabled()) continue;
            
            try {
                $check->check($player, $data);
            } catch (\Throwable $e) {
                $this->manager->getPlugin()->getLogger()->error("Check {$check->getIdentifier()} failed: " . $e->getMessage());
            }
        }
    }
    
    public function getEnabledChecks(): array {
        return array_filter($this->checks, fn($check) => $check->isEnabled());
    }
    
    public function disableCheck(string $identifier): void {
        $check = $this->getCheck($identifier);
        if ($check !== null) {
            $check->enabled = false;
        }
    }
    
    public function enableCheck(string $identifier): void {
        $check = $this->getCheck($identifier);
        if ($check !== null) {
            $check->enabled = true;
        }
    }
}