<?php

declare(strict_types=1);

namespace reflex\duels\state;

use reflex\scoreboard\Scoreboard;
use reflex\scoreboard\ScoreboardType;
use reflex\duels\utils\DuelsUtils;
use reflex\player\PracticePlayer;
use reflex\sound\VanillaSounds;
use reflex\settings\SettingsManager;
use reflex\util\Translator;
use reflex\configuration\Configuration;

class DuelStateWaiting extends DuelState
{
    private int $countdown = 5;

    public function run(): void
    {
        if (!($this->active)) {
            return;
        }

        if ($this->countdown <= 0) {
            foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                if (!($player->isConnected())) {
                    continue;
                }
                if ($this->duel->isNoClientPredictionsOnStart()) {
                    $player->setNoClientPredictions(false);
                    $this->duel->getKit()->give($player);
                }
                VanillaSounds::NOTE_HARP()->send($player);
                $player->removeTitles();
                $player->sendTranslatedMessage('duel.started', prefix: false);
            }
            $this->duel->setState(new DuelStateRunning($this->duel));
        } else {
            $color = DuelsUtils::getCountdownColor($this->countdown);
            foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                if (!($player->isConnected())) {
                    continue;
                }
                $this->updateScoreboard($player);
                $player->sendTitle($color . $this->countdown);
                VanillaSounds::NOTE_PLING()->send($player);
            }
            $this->countdown--;
        }
    }

    public function updateScoreboard(PracticePlayer $player): void
    {
        if (!SettingsManager::isEnabled($player, "scoreboard")) {
            return;
        }
        
        $duel = $this->duel;
        $opponent = $duel->getOpponentManager()->getOpponent($player);
        
        $countdown = gmdate("i:s", $this->countdown);
        
        $title = Translator::translate("duel.scoreboard.waiting.title", $player);
        $lines = [
            1 => Translator::translate("duel.scoreboard.waiting.line1", $player, [$duel->getMode()->getDisplayName()]),
            2 => Translator::translate("duel.scoreboard.waiting.line2", $player, [$countdown]),
            3 => Translator::translate("duel.scoreboard.waiting.line3", $player),
            4 => Translator::translate("duel.scoreboard.waiting.line4", $player, [$player->getNetworkSession()->getPing()]),
            5 => Translator::translate("duel.scoreboard.waiting.line5", $player, [$opponent ? $opponent->getNetworkSession()->getPing() : 0]),
            6 => Translator::translate("duel.scoreboard.waiting.line6", $player),
            7 => Translator::translate("duel.scoreboard.waiting.line7", $player, [Configuration::getSettings()["colored-website"]])
        ];
        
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
}