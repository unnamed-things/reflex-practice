<?php

declare(strict_types=1);

namespace reflex\duels;

use reflex\player\PracticePlayer;
use pocketmine\utils\Utils;
use Closure;

final class DuelsPlayersHolder
{
    /** @var array<string, PracticePlayer> */
    private array $players = [];
    private ?PracticePlayer $winner = null;

    public function __construct(
        private readonly Closure $postJoinCallback,
        private readonly Closure $postRemoveCallback
    ) {
        $signature = static function(PracticePlayer $player) {};
        Utils::validateCallableSignature($signature, $this->postJoinCallback);
        Utils::validateCallableSignature($signature, $this->postRemoveCallback);
    }

    /** @return array<string, PracticePlayer> */
    public function getPlayers(): array
    {
        return $this->players;
    }

    public function addPlayer(PracticePlayer $player): void
    {
        $this->players[$player->getName()] = $player;
        ($this->postJoinCallback)($player);
    }

    public function removePlayer(PracticePlayer $player): void
    {
        unset($this->players[$player->getName()]);
        ($this->postRemoveCallback)($player);
    }

    public function hasPlayer(PracticePlayer $player): bool
    {
        return isset($this->players[$player->getName()]);
    }

    public function setWinner(?PracticePlayer $winner): void
    {
        $this->winner = $winner;
    }

    public function getWinner(): ?PracticePlayer
    {
        return $this->winner;
    }
}