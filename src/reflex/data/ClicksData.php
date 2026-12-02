<?php

declare(strict_types=1);

namespace reflex\data;

class ClicksData {
    private array $clicks = [];

    public function __construct(
        public readonly int $clickLimit = 20
    ) {
    }

    public function addClick(): void {
        $this->clicks[] = microtime(true);
    }

    public function getClicks() : int {
        return count(array_filter($this->clicks, function (float $value) : bool {
		return (microtime(true) - $value) <= 1;
	 }));
    }

    public function isClicksLimit(): bool {
        return $this->getClicks() >= $this->clickLimit;
    }

    public function resetClicks(): void {
        $this->clicks = [];
    }

    public function getClickLimit(): int {
        return $this->clickLimit;
    }
}