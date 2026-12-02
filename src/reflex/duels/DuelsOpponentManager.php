<?php

declare(strict_types=1);

namespace reflex\duels;

use reflex\duels\modes\Duel;
use reflex\player\PracticePlayer;

final class DuelsOpponentManager
{
    /** @var array<string, PracticePlayer> */
    private array $opponents = [];

    public function __construct(Duel $duel)
    {
        $players = $duel->getPlayersHolder()->getPlayers();

        foreach ($players as $player) {
            $opponent = current(array_filter($players, fn(PracticePlayer $p) => $p !== $player)) ?: null;
            if ($opponent !== null) {
                $this->opponents[$player->getName()] = $opponent;
            }
        }
    }

    public function getOpponent(PracticePlayer $player): ?PracticePlayer
    {
        return $this->opponents[$player->getName()] ?? null;
    }
}