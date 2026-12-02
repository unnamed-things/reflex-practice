<?php

declare(strict_types=1);

namespace reflex\duels\team;

use reflex\player\PracticePlayer;

final class Team
{
    private string $id;
    /** @var PracticePlayer[] */
    private array $players = [];
    private ?PracticePlayer $leader = null;

    public function __construct(PracticePlayer ...$players) {
        foreach ($players as $player) {
            $this->addPlayer($player);
        }
        if (!empty($this->players)) {
            $this->leader = $this->players[0];
        }
    }

    public function getPlayers(): array {
        return $this->players;
    }

    public function addPlayer(PracticePlayer $player): void {
        $this->players[$player->getName()] = $player;
    }

    public function removePlayer(PracticePlayer $player): void {
        unset($this->players[$player->getName()]);
    }

    public function getLeader(): ?PracticePlayer {
        return $this->leader;
    }

    public function isAlive(): bool {
        foreach ($this->players as $player) {
            if ($player->isAlive() && !$player->isSpectator()) {
                return true;
            }
        }
        return false;
    }

    public function getAlivePlayers(): array {
        $alive = [];
        foreach ($this->players as $player) {
            if ($player->isAlive() && !$player->isSpectator()) {
                $alive[] = $player;
            }
        }
        return $alive;
    }

    public function getSize(): int {
        return count($this->players);
    }
}