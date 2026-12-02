<?php

declare(strict_types=1);

namespace reflex\duels\modes\types\boxing;

use reflex\duels\kit\DuelsKits;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\player\PracticePlayer;
use reflex\data\KnockBackData;
use pocketmine\utils\TextFormat;

class Boxing extends Duel
{
    public const int MAX_HITS = 100;

    protected DuelMode $mode = DuelMode::Boxing;

    /** @var array<string, int> */
    private array $hits = [];

    public function setup(): void
    {
        $this->eventHandler = new BoxingEventHandler($this);
        $this->kit = DuelsKits::BOXING();
        $this->knockBackData = new KnockBackData();
    }

    public function isDamageDisabled(): bool
    {
        return true;
    }

    final public function addHit(PracticePlayer $player): void
    {
        $playerName = $player->getName();
        if (!isset($this->hits[$playerName])) {
            $this->hits[$playerName] = 0;
        }
        $this->hits[$playerName]++;
    }

    final public function getHits(PracticePlayer $player): int
    {
        return $this->hits[$player->getName()] ?? 0;
    }

    /**
     * @return array{0:int,1:int,2:string,3:string,4:int}
     */
    public function getHitsVisual(PracticePlayer $target, PracticePlayer $opponent): array
    {
        $targetHits = $this->getHits($target);
        $opponentHits = $this->getHits($opponent);

        return match (true) {
            $targetHits > $opponentHits => [
                $targetHits,
                $opponentHits,
                TextFormat::GREEN,
                "+",
                $targetHits - $opponentHits
            ],
            $opponentHits > $targetHits => [
                $targetHits,
                $opponentHits,
                TextFormat::RED,
                "-",
                $opponentHits - $targetHits
            ],
            default => [
                $targetHits,
                $opponentHits,
                TextFormat::YELLOW,
                "",
                0
            ],
        };
    }
}