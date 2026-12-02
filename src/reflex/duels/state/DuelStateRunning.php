<?php

declare(strict_types=1);

namespace reflex\duels\state;

use reflex\scoreboard\Scoreboard;
use reflex\scoreboard\ScoreboardType;
use reflex\duels\utils\DuelsUtils;
use reflex\player\PracticePlayer;
use reflex\settings\SettingsManager;
use reflex\util\Translator;
use reflex\configuration\Configuration;
use reflex\duels\modes\types\boxing\Boxing;

class DuelStateRunning extends DuelState
{
    private ?int $startTime = null;

    public function run(): void
    {
        if ($this->startTime === null) {
            $this->startTime = time();
        } elseif ((time() - $this->startTime) >= DuelsUtils::MAX_DURATION) {
            $players = $this->duel->getPlayersHolder()->getPlayers();
            $winner = $players[array_rand($players)];
            $this->duel->getEventHandler()->onPlayerKillPlayer($this->duel->getOpponentManager()->getOpponent($winner), $winner);
            return;
        }
        foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
            if ($player->isConnected()) {
                $this->updateScoreboard($player);
            }
        }
    }

    public function updateScoreboard(PracticePlayer $player): void
    {
        if (!SettingsManager::isEnabled($player, "scoreboard")) {
            return;
        }

        $duel = $this->duel;
        $opponent = $duel->getOpponentManager()->getOpponent($player);
        $duration = date("i:s", time() - $this->getStartTime());

        $title = Translator::translate("duel.scoreboard.running.title", $player);

        if ($this->duel instanceof Boxing) {
            [$targetHits, $opponentHits, $color, $symbol, $difference] = $this->duel->getHitsVisual($player, $opponent);
            
            $lines = [
                1 => Translator::translate("duel.scoreboard.boxing.running.line1", $player, [$duel->getMode()->getDisplayName()]),
                2 => Translator::translate("duel.scoreboard.boxing.running.line2", $player, [$duration]),
                3 => Translator::translate("duel.scoreboard.boxing.running.line3", $player),
                4 => Translator::translate("duel.scoreboard.boxing.running.line4", $player, [$color, $symbol, $difference]),
                5 => Translator::translate("duel.scoreboard.boxing.running.line5", $player, [$targetHits]),
                6 => Translator::translate("duel.scoreboard.boxing.running.line6", $player, [$opponentHits]),
                7 => Translator::translate("duel.scoreboard.boxing.running.line7", $player),
                8 => Translator::translate("duel.scoreboard.boxing.running.line8", $player, [$player->getNetworkSession()->getPing()]),
                9 => Translator::translate("duel.scoreboard.boxing.running.line9", $player, [$opponent ? $opponent->getNetworkSession()->getPing() : 0]),
                10 => Translator::translate("duel.scoreboard.boxing.running.line10", $player),
                11 => Translator::translate("duel.scoreboard.boxing.running.line11", $player, [Configuration::getSettings()["colored-website"]])
            ];
        } else {
            $lines = [
                1 => Translator::translate("duel.scoreboard.running.line1", $player, [$duel->getMode()->getDisplayName()]),
                2 => Translator::translate("duel.scoreboard.running.line2", $player, [$duration]),
                3 => Translator::translate("duel.scoreboard.running.line3", $player),
                4 => Translator::translate("duel.scoreboard.running.line4", $player, [$player->getNetworkSession()->getPing()]),
                5 => Translator::translate("duel.scoreboard.running.line5", $player, [$opponent ? $opponent->getNetworkSession()->getPing() : 0]),
                6 => Translator::translate("duel.scoreboard.running.line6", $player),
                7 => Translator::translate("duel.scoreboard.running.line7", $player, [Configuration::getSettings()["colored-website"]])
            ];
        }

        $currentScoreboard = $player->getScoreboard();

        if ($currentScoreboard === null || $currentScoreboard->getType() !== ScoreboardType::DUEL) {
            $scoreboard = new Scoreboard(
                $player->getNetworkSession(),
                ScoreboardType::DUEL,
                $title,
                $lines,
                Scoreboard::SLOT_SIDEBAR,
                Scoreboard::SORT_ASCENDING,
                true
            );
            $player->setScoreboard($scoreboard);
        } else {
            $currentScoreboard->setLines($lines);
            $currentScoreboard->setDisplayName($title);
            $currentScoreboard->update(false);
        }
    }

    public function getStartTime(): int
    {
        return $this->startTime ?? time();
    }
}