<?php

declare(strict_types=1);

namespace reflex\duels;

use reflex\duels\modes\Duel;
use reflex\duels\state\DuelStateEnd;
use reflex\duels\state\DuelStateRunning;
use reflex\player\PracticePlayer;
use pocketmine\block\Block;
use pocketmine\entity\Location;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\item\Item;
use pocketmine\player\GameMode;
use pocketmine\world\BlockTransaction;

readonly class DuelsEventHandler
{
    public function __construct(
        protected Duel $duel
    ) {
    }

    public function onPlayerQuit(PracticePlayer $player): void
    {
        if (!($this->duel->getState() instanceof DuelStateEnd)) {
            $this->onPlayerKillPlayer($player, $this->duel->getOpponentManager()->getOpponent($player));
        }
        $player->setDuel(null);
    }

    public function onPlayerDamage(PracticePlayer $player, int $cause): bool
    {
        if ($cause === EntityDamageEvent::CAUSE_VOID) {
            if (!($this->duel->getState() instanceof DuelStateEnd)) {
                $this->onPlayerKillPlayer($player, $this->duel->getOpponentManager()->getOpponent($player), true);
            }
            return false;
        }

        if ($this->duel->isDamageDisabled()) {
            $player->setHealth($player->getMaxHealth());
        }

        return !(
            $player->isSpectator() ||
            $cause === EntityDamageEvent::CAUSE_FALL ||
            !($this->duel->getState() instanceof DuelStateRunning)
        );
    }

    public function onPlayerDamageByPlayer(PracticePlayer $player, PracticePlayer $damager, int $cause): bool
    {
        return true;
    }

    public function onPlayerKillPlayer(PracticePlayer $player, PracticePlayer $killer, bool $toOpponent = false): void
    {
        $state = $this->duel->getState();
        if ($state instanceof DuelStateEnd) {
            return;
        }

        $plugin = $this->duel->getManager()->getPlugin();
        
        $killer->addWin();
        $killer->addExperience(mt_rand(30, 40));
        $player->addLoss();

        $cooldownManager = $plugin->getCooldownManager();
        
        if ($cooldownManager->getCooldown($killer) !== null) {
                        $cooldownManager->removeCooldown($killer);
                    }

                    if ($cooldownManager->getCooldown($player) !== null) {
                        $cooldownManager->removeCooldown($player);
                    }

        $this->duel->getPlayersHolder()->setWinner($killer);

        $duration = ($state instanceof DuelStateRunning) ? time() - $state->getStartTime() : 0;

        $this->duel->setState(new DuelStateEnd(
            $this->duel,
            $duration
        ));

        /*if ($this->duel->isRanked()) {
            $elo = $plugin->getStatisticsManager()->updateEloAfterDuel($killer, $player, $this->duel->getMode());

            if ($killer->isConnected()) {
                $killer->sendMessage(sprintf(
                    $this->duel->getPhase()->getTranslationManager()->translate($killer, "eloChanges"),
                    $killer->getName(),
                    $elo['winner'],
                    $player->getName(),
                    $elo['loser']
                ));
            }

            if ($player->isConnected()) {
                $player->sendMessage(sprintf(
                    $this->duel->getPhase()->getTranslationManager()->translate($player, "eloChanges"),
                    $killer->getName(),
                    $elo['winner'],
                    $player->getName(),
                    $elo['loser']
                ));
            }
        }*/

        if ($player->isConnected()) {
            $player->doDeathAnimation($killer->getLocation());
            $player->reset(GameMode::SPECTATOR);
            $player->teleport(($toOpponent ? $killer : $player)->getLocation()->add(0, 3, 0));
        }
    }

    public function onPlayerPlaceBlock(PracticePlayer $player, Item $item, BlockTransaction $blockTransaction): bool
    {
        return false;
    }

    public function onPlayerBreakBlock(PracticePlayer $player, Block $block): bool
    {
        return false;
    }

    public function onPlayerMove(PracticePlayer $player, Location $to): bool
    {
        return true;
    }
}