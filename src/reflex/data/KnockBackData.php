<?php

declare(strict_types=1);

namespace reflex\data;

class KnockBackData {
	public bool $activeVerticalLimit = false;

	public function __construct(
		public readonly float $x = 0.395,
		public readonly float $y = 0.3955,
		public readonly int $delay = 10,
		public readonly bool $verticalLimitEnabled = false,
		public readonly float $verticalLimit = 3.0,
		public readonly float $vericalLimitMultiplier = 0.041,
		public readonly bool $horizontalLimiterEnabled = false,
		public readonly float $horizontalLimiterKnockback = 0.015,
		public readonly bool $isVanilla = false
	) {
	}

	public function getX(): float {
		return $this->x;
	}

	public function getY(): float {
		return $this->y;
	}

	public function getDelay(): int {
		return $this->delay;
	}

	public function isVerticalLimitEnabled(): bool {
		return $this->verticalLimitEnabled;
	}

	public function getVerticalLimit(): float {
		return $this->verticalLimit;
	}

	public function getVericalLimitMultiplier(): float {
		return $this->vericalLimitMultiplier;
	}

	public function isHorizontalLimiterEnabled(): bool {
		return $this->horizontalLimiterEnabled;
	}

	public function getHorizontalLimiterKnockback(): float {
		return $this->horizontalLimiterKnockback;
	}

	public function isActiveVerticalLimit(): bool {
		return $this->activeVerticalLimit;
	}

	public function isVanilla(): bool {
		return $this->isVanilla;
	}
}
