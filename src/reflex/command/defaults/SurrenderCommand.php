<?php

declare(strict_types=1);

namespace reflex\command\defaults;

use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\Reflex;
use reflex\util\Translator;
use reflex\permission\PermissionType;
use pocketmine\command\CommandSender;

final class SurrenderCommand extends ApiCommand
{
    public function __construct(private Reflex $plugin)
    {
        $this->setPermission(PermissionType::SURRENDER->value);
        parent::__construct("surrender", "Leave from a fight", "Usage: /surrender", ["suicide"]);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool
    {
        if (!$this->testPermission($sender)) {
            return false;
        }

        if ($this->isConsole($sender)) {
            return true;
        }

        /** @var PracticePlayer $sender */
        $ffaManager = $this->plugin->getFFAManager();

        if ($ffaManager->isInFFA($sender)) {
            if (!$ffaManager->isInCombat($sender)) {
                $sender->sendTranslatedMessage('command.surrender.not_in_combat');
                return true;
            }

            $enemyName = $ffaManager->getEnemyName($sender);
            $enemy = $this->plugin->getServer()->getPlayerExact($enemyName);

            if (!($enemy instanceof PracticePlayer)) {
                $sender->sendTranslatedMessage('command.surrender.not_in_combat');
                return true;
            }

            $cooldownManager = $this->plugin->getCooldownManager();

            $ffaManager->showPlayers($sender);
            $ffaManager->showPlayers($enemy);

            $ffaManager->removeCombatStatus($sender);
            $ffaManager->removeCombatStatus($enemy);

            $sender->doDeathAnimation($enemy->getLocation());

            $ffaManager->processKill($sender, $enemy);
            $ffaManager->setSpectator($sender, $enemy->getPosition());

            if ($cooldownManager->getCooldown($sender) !== null) {
                $cooldownManager->removeCooldown($sender);
            }

            if ($cooldownManager->getCooldown($enemy) !== null) {
                $cooldownManager->removeCooldown($enemy);
            }

            $enemy->sendTranslatedMessage('ffa.combat.reduced', prefix: false);
            $sender->sendTranslatedMessage('command.surrender.success');

            return true;
        } elseif (($duel = $sender->getDuel()) !== null) {
            if (($opponent = $duel->getOpponentManager()->getOpponent($sender)) !== null) {
                $duel->getEventHandler()->onPlayerKillPlayer($sender, $opponent);
                $sender->sendTranslatedMessage('command.surrender.success');
            }
            return true;
        } else {
            $sender->sendTranslatedMessage('command.surrender.not_in_combat');
            return true;
        }
    }

    public function getDescriptionFor(PracticePlayer $player): string
    {
        return Translator::translate('command.surrender.description', $player);
    }
}