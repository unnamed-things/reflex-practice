<?php

declare(strict_types=1);

namespace reflex\command\defaults;

use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\permission\PermissionType;
use reflex\util\Translator;
use reflex\Reflex;
use pocketmine\command\CommandSender;

final class LobbyCommand extends ApiCommand {
    public function __construct(
        private Reflex $plugin
    ) {
        $this->setPermission(PermissionType::LOBBY->value);
        parent::__construct("lobby", "Teleport to lobby", "Usage: /lobby", ["hub", "spawn"]);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) : bool {
        if (!$this->testPermission($sender)) {
            return false;
        }

        if ($this->isConsole($sender)) {
            return true;
        }

        $ffaManager = $this->plugin->getFFAManager();
        $lobbyManager = $this->plugin->getLobbyManager();
        $duelsManager = $this->plugin->getDuelsManager();

        if ($sender->getDuel() !== null) {
            $sender->sendTranslatedMessage('command.lobby.in_duel');
            return true;
        }

        if ($duelsManager->getQueue()->hasPlayer($sender)) {
            $lobbyManager->teleportToHub($sender);
            $sender->sendTranslatedMessage('command.lobby.success');
            return true;
        }

        if ($ffaManager->isInFFA($sender)) {
            if ($ffaManager->isInCombat($sender)) {
                $sender->sendTranslatedMessage('command.lobby.in_combat');
                return true;
            }

            if ($ffaManager->hasRespawnDelay($sender)) {
                $sender->sendTranslatedMessage('command.lobby.respawn_delay');
                return true;
            }

            $ffaManager->removeFromFFA($sender);
        }

        $lobbyManager->setPlayerSettings($sender);
        $lobbyManager->sendMenuItems($sender);
        $lobbyManager->updateScoreboard($sender);
        $sender->sendTranslatedMessage('command.lobby.success');

        return true;
    }

    public function getDescriptionFor(PracticePlayer $player) : string {
        return Translator::translate('command.lobby.description', $player);
    }
}