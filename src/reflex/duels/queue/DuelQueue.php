<?php

declare(strict_types=1);

namespace reflex\duels\queue;

use reflex\duels\DuelsManager;
use reflex\duels\modes\DuelMode;
use reflex\player\PracticePlayer;
use reflex\item\CustomItems;
use reflex\util\Translator;

final class DuelQueue
{
    /** @var array<string, array{PracticePlayer, DuelMode, int, bool}> */
    private array $players = [];

    public function __construct(private readonly DuelsManager $duelsManager)
    {
    }

    public function addPlayer(PracticePlayer $player, DuelMode $mode, bool $ranked): void
    {
        $this->players[$player->getName()] = [$player, $mode, time(), $ranked];
        $inventory = $player->getInventory();
        $inventory->clearAll();
        $inventory->setItem(8, CustomItems::LEAVE_QUEUE()->setCustomName(
    Translator::translate('duels.item.leave_queue', $player)
));
        $player->getArmorInventory()->clearAll();
        $player->getCursorInventory()->clearAll();
        $player->getCraftingGrid()->clearAll();
        $this->updateScoreboards();
        $this->update($player);
        $type = $ranked ? "Ranked" : "Unranked";
        $player->sendTranslatedMessage('duels.joined_queue', [$mode->getDisplayName() . " " . $type]);
    }

    public function hasPlayer(PracticePlayer $player): bool
    {
        return isset($this->players[$player->getName()]);
    }

    public function getWaiting(?DuelMode $mode = null, ?bool $ranked = null): int
    {
        return count(array_filter($this->players, function (array $data) use ($mode, $ranked): bool {
            return ($mode === null || $data[1] === $mode) &&
                   ($ranked === null || $data[3] === $ranked);
        }));
    }

    public function removePlayer(PracticePlayer $player, bool $send = false): void
    {
        if (!isset($this->players[$player->getName()])) {
            return;
        }

        unset($this->players[$player->getName()]);
        if ($send) {
            $lobbyManager = $this->duelsManager->getPlugin()->getLobbyManager();
            $lobbyManager->updateScoreboard($player);
            $lobbyManager->sendMenuItems($player);
            $player->sendTranslatedMessage('duels.left_queue');
        }
        $this->updateScoreboards();
    }

    public function update(PracticePlayer $player): void
    {
        if (!isset($this->players[$player->getName()])) {
            return;
        }

        [$_, $playerMode, , $playerRanked] = $this->players[$player->getName()];

        foreach ($this->players as $opponentData) {
            [$opponent, $mode, , $ranked] = $opponentData;

            if ($opponent !== $player &&
                $mode === $playerMode &&
                $ranked === $playerRanked) {
                $this->duelsManager->create($mode, $ranked, $player, $opponent);
                $this->removePlayer($player);
                $this->removePlayer($opponent);
                return;
            }
        }
    }

    public function updateScoreboards(): void
    {
        foreach ($this->players as $data) {
            [$player, $mode, $time, $ranked] = $data;

            if (!$player->isConnected()) {
                $this->removePlayer($player);
            }

        }
    }
}