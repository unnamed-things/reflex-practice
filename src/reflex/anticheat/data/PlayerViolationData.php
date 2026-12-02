<?php

namespace reflex\anticheat\data;

class PlayerViolationData {
    
    private array $violations = [];
    private array $violationHistory = [];
    
    public function addViolation(string $checkIdentifier, int $amount = 1): void {
        $this->violations[$checkIdentifier] = ($this->violations[$checkIdentifier] ?? 0) + $amount;
        $this->violationHistory[] = [
            'check' => $checkIdentifier,
            'time' => time(),
            'amount' => $amount
        ];
    }
    
    public function getViolation(string $checkIdentifier): int {
        return $this->violations[$checkIdentifier] ?? 0;
    }
    
    public function setViolation(string $checkIdentifier, int $amount): void {
        $this->violations[$checkIdentifier] = $amount;
    }
    
    public function decayViolation(string $checkIdentifier, float $decayAmount): void {
        if (isset($this->violations[$checkIdentifier])) {
            $this->violations[$checkIdentifier] = max(0, $this->violations[$checkIdentifier] - $decayAmount);
        }
    }
    
    public function getTotalViolations(): int {
        return array_sum($this->violations);
    }
    
    public function getViolationHistory(): array {
        return $this->violationHistory;
    }
    
    public function clearViolations(): void {
        $this->violations = [];
    }
    
    public function clearHistory(): void {
        $this->violationHistory = [];
    }
}