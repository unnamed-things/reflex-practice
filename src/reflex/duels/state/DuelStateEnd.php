<?php

declare(strict_types=1);

namespace reflex\duels\state;

use reflex\scoreboard\Scoreboard;
use reflex\scoreboard\ScoreboardType;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\duels\modes\types\NoDebuff;
use reflex\duels\modes\types\GApple;
use reflex\player\PracticePlayer;
use reflex\settings\SettingsManager;
use reflex\util\Translator;
use reflex\configuration\Configuration;

class DuelStateEnd extends DuelState
{
    private int $countdown = 10;

    public function __construct(Duel $duel, int $duration)
    {
        parent::__construct($duel);

        $mode = $this->duel->getMode();
        $ranked = $this->duel->isRanked();
        $opponentManager = $duel->getOpponentManager();
        $playersHolder = $this->duel->getPlayersHolder();
        $winner = $playersHolder->getWinner();
        $loser = $opponentManager->getOpponent($winner);
        switch ($mode) {
            case DuelMode::NoDebuff:
                foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                    if ($player->isConnected()) {      
                        $player->sendTranslatedMessage('duel.ended.nodebuff', [
                            date("i:s", $duration),
                            $mode->getDisplayName() . " " . ($ranked ? "Ranked" : "Unranked"),
                            $winner->getName(),
                            NoDebuff::countPotions($winner->getInventory()),
                            $loser->getName(),
                            NoDebuff::countPotions($loser->getInventory())
                        ], false);
                        $player->setScoreTag("");
                    }
                }
                break;
                
            case DuelMode::GApple:
                foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                    if ($player->isConnected()) {      
                        $player->sendTranslatedMessage('duel.ended.gapple', [
                            date("i:s", $duration),
                            $mode->getDisplayName() . " " . ($ranked ? "Ranked" : "Unranked"),
                            $winner->getName(),
                            GApple::countGapples($winner->getInventory()),
                            $loser->getName(),
                            GApple::countGapples($loser->getInventory())
                        ], false);
                        $player->setScoreTag("");
                    }
                }
                break;
                
            case DuelMode::Boxing:
                foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                    if ($player->isConnected()) {      
                        $player->sendTranslatedMessage('duel.ended.boxing', [
                            date("i:s", $duration),
                            $mode->getDisplayName() . " " . ($ranked ? "Ranked" : "Unranked"),
                            $winner->getName(),
                            $this->duel->getHits($winner),
                            $loser->getName(),
                            $this->duel->getHits($loser)
                        ], false);
                        $player->setScoreTag("");
                    }
                }
                break;
                
             case DuelMode::MLGRush:
                foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                    if ($player->isConnected()) {      
                        $player->sendTranslatedMessage('duel.ended.mlgrush', [
                            date("i:s", $duration),
                            $mode->getDisplayName() . " " . ($ranked ? "Ranked" : "Unranked"),
                            $winner->getName(),
                            $this->duel->getPointManager()->getPoints($winner),
                            $loser->getName(),
                            $this->duel->getPointManager()->getPoints($loser)
                        ], false);
                        $player->setScoreTag("");
                    }
                }
                break;
                
             case DuelMode::TheBridge:
                foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                    if ($player->isConnected()) {      
                        $player->sendTranslatedMessage('duel.ended.thebridge', [
                            date("i:s", $duration),
                            $mode->getDisplayName() . " " . ($ranked ? "Ranked" : "Unranked"),
                            $winner->getName(),
                            $this->duel->getPointManager()->getPoints($winner),
                            $loser->getName(),
                            $this->duel->getPointManager()->getPoints($loser)
                        ], false);
                        $player->setScoreTag("");
                    }
                }
                break;

            default:
                foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
                    if ($player->isConnected()) {
                        $player->sendTranslatedMessage('duel.ended.default', [
                            date("i:s", $duration),
                            $mode->getDisplayName() . " " . ($ranked ? "Ranked" : "Unranked"),
                            $winner->getName(),
                            $loser->getName()
                        ], false);
                        $player->setScoreTag("");
                    }
                }
                break;
        }
    }

    public function run(): void
    {
        if (--$this->countdown <= 0) {
            $this->duel->getManager()->closeDuel($this->duel);
        } else {
            foreach ($this->duel->getPlayersHolder()->getPlayers() as $player) {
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
        $winner = $duel->getPlayersHolder()->getWinner();
        
        $countdown = gmdate("i:s", $this->countdown);
        
        $title = Translator::translate("duel.scoreboard.end.title", $player);
        $lines = [
            1 => Translator::translate("duel.scoreboard.end.line1", $player, [$duel->getMode()->getDisplayName()]),
            2 => Translator::translate("duel.scoreboard.end.line2", $player),
            3 => Translator::translate("duel.scoreboard.end.line3", $player, [$winner ? $winner->getName() : "..."]),
            4 => Translator::translate("duel.scoreboard.end.line4", $player),
            5 => Translator::translate("duel.scoreboard.end.line5", $player, [$countdown]),
            6 => Translator::translate("duel.scoreboard.end.line6", $player),
            7 => Translator::translate("duel.scoreboard.end.line7", $player, [Configuration::getSettings()["colored-website"]])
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