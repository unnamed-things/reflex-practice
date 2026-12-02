<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\player;

use reflex\ffa\modes\build\BuildMode;
use reflex\player\PracticePlayer;

class PlayerCache
{
    private int $killStreak = 0;
    private ?PracticePlayer $lastDamager = null;
    private int $lastDamageTimer = 0;

    public function __construct(
        private readonly PracticePlayer $player,
        private readonly BuildMode $gameManager
    ) {
    }

    public function getPlayer(): PracticePlayer
    {
        return $this->player;
    }

    public function getKillStreak(): int
    {
        return $this->killStreak;
    }

    public function increaseKillStreak(): void
    {
        $this->killStreak++;
        if ($this->killStreak >= 5 && $this->killStreak % 5 === 0) {
            $this->gameManager->announceKillStreak($this);
        }
    }

    public function resetKillStreak(): void
    {
        $this->killStreak = 0;
    }

    public function getLastDamager(): ?PracticePlayer
    {
        return (time() - $this->lastDamageTimer) <= BuildMode::DAMAGE_LIFETIME ? $this->lastDamager : null;
    }

    public function setLastDamager(?PracticePlayer $lastDamager): void
    {
        $this->lastDamager = $lastDamager;
    }

    public function updateLastDamageTimer(): void
    {
        $this->lastDamageTimer = time();
    }

    public function resetLastDamageTimer(): void
    {
        $this->lastDamageTimer = 0;
    }
}