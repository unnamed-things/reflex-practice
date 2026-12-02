<?php

namespace reflex\anticheat;

use reflex\Reflex;
use reflex\anticheat\check\CheckManager;
use reflex\anticheat\data\PlayerViolationData;

final class AntiCheatManager {
    
    private CheckManager $checkManager;
    private array $violationData = [];
    
    public function __construct(private Reflex $plugin) {
        $this->checkManager = new CheckManager($this);
    }
    
    public function getPlugin(): Reflex {
        return $this->plugin;
    }
    
    public function getCheckManager(): CheckManager {
        return $this->checkManager;
    }
    
    public function getViolationData(string $player): PlayerViolationData {
        if (!isset($this->violationData[$player])) {
            $this->violationData[$player] = new PlayerViolationData();
        }
        return $this->violationData[$player];
    }
    
    public function removeViolationData(string $player): void {
        unset($this->violationData[$player]);
    }
    
    public function resetAllViolations(): void {
        $this->violationData = [];
    }
}