<?php

declare(strict_types=1);

namespace reflex\duels\command;

use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\duels\DuelsManager;
use reflex\duels\modes\DuelMode;
use reflex\util\Translator;
use reflex\permission\PermissionType;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;

final class DuelCommand extends ApiCommand
{
    private const string INVITE_ARGUMENT = "invite";
    private const string ACCEPT_ARGUMENT = "accept";
    private const string MODE_ENUM = "mode";

    public function __construct(private readonly DuelsManager $duelsManager)
    {
        $this->setPermission(PermissionType::DUEL->value);
        parent::__construct("duel", "Duel a player", "Usage: /duel invite <player> [mode] or /duel accept [player]", []);

        $columnId = 0;

        $this->getCommandArgs()->addParameter($columnId, self::INVITE_ARGUMENT, AvailableCommandsPacket::ARG_TYPE_STRING);
        $this->getCommandArgs()->addParameter($columnId, "player", AvailableCommandsPacket::ARG_TYPE_TARGET);
        $this->getCommandArgs()->addParameter($columnId, self::MODE_ENUM, AvailableCommandsPacket::ARG_TYPE_STRING, true);

        $columnId++;

        $this->getCommandArgs()->addParameter($columnId, self::ACCEPT_ARGUMENT, AvailableCommandsPacket::ARG_TYPE_STRING);
        $this->getCommandArgs()->addParameter($columnId, "player", AvailableCommandsPacket::ARG_TYPE_TARGET, true);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool
    {
        if (!$this->testPermission($sender)) {
            return false;
        }

        if ($this->isConsole($sender)) {
            return false;
        }

        $duelsManager = $this->duelsManager;
        $lobbyManager = $duelsManager->getPlugin()->getLobbyManager();

        if (!$lobbyManager->isInLobby($sender) || $duelsManager->getQueue()->hasPlayer($sender)) {
            $sender->sendMessage(Translator::translate("duel.command.not_in_lobby", $sender));
            return false;
        }

        $inviteManager = $duelsManager->getInviteManager();
        
        switch (strtolower($args[0] ?? "")) {
            case self::INVITE_ARGUMENT:
                if (count($args) < 2) {
                    $sender->sendMessage(Translator::translate("duel.command.invite.usage", $sender));
                    return false;
                }

                $target = $this->duelsManager->getPlugin()->getServer()->getPlayerByPrefix($args[1]);
                if (!($target instanceof PracticePlayer)) {
                    $sender->sendMessage(Translator::translate("player.not_found", $sender, [$args[1]]));
                    return false;
                }

                if ($sender === $target) {
                    $sender->sendMessage(Translator::translate("duel.command.self", $sender));
                    return false;
                }

                if (!$lobbyManager->isInLobby($target) || $duelsManager->getQueue()->hasPlayer($target)) {
                    $sender->sendMessage(Translator::translate("duel.command.target_not_in_lobby", $sender));
                    return false;
                }

                if ($inviteManager->getInviteFrom($sender, $target) !== null) {
                    $sender->sendMessage(Translator::translate("duel.command.invite.already_sent", $sender));
                    return false;
                }

                if (isset($args[2])) {
                    $mode = DuelMode::tryFrom(strtolower($args[2]));
                    if ($mode === null) {
                        $sender->sendMessage(Translator::translate("duel.command.mode_not_found", $sender));
                        return false;
                    }
                    $duelsManager->getMenuManager()->sendInviteTypeMenu($sender, $target);
                } else {
                    $duelsManager->getMenuManager()->sendInviteTypeMenu($sender, $target);
                }
                return true;

            case self::ACCEPT_ARGUMENT:
                if (!isset($args[1])) {
                    $invite = $inviteManager->getLastInvite($sender);
                    if ($invite === null) {
                        $sender->sendMessage(Translator::translate("duel.command.invite.not_found", $sender));
                        return false;
                    }

                    $target = $invite->getSender();
                    if (!($target->isConnected()) || !($target instanceof PracticePlayer)) {
                        $sender->sendMessage(Translator::translate("duel.command.invite.not_found", $sender));
                        return false;
                    }

                    if (!$lobbyManager->isInLobby($target) || $duelsManager->getQueue()->hasPlayer($target)) {
                        $sender->sendMessage(Translator::translate("duel.command.target_not_in_lobby", $sender));
                        return false;
                    }

                    $inviteManager->removeInviteFrom($target, $sender);
                    $sender->sendMessage(Translator::translate("duel.command.invite.accepted", $sender, [$target->getName()]));
                    $target->sendMessage(Translator::translate("duel.command.invite.accepted_by", $target, [$sender->getName()]));
                    
                    $duelsManager->create($invite->getMode(), $invite->isRanked(), $target, $sender);
                    return true;
                }

                $target = $this->duelsManager->getPlugin()->getServer()->getPlayerByPrefix($args[1]);
                if (!($target instanceof PracticePlayer)) {
                    $sender->sendMessage(Translator::translate("player.not_found", $sender, [$args[1]]));
                    return false;
                }

                if (!$lobbyManager->isInLobby($target) || $duelsManager->getQueue()->hasPlayer($target)) {
                    $sender->sendMessage(Translator::translate("duel.command.target_not_in_lobby", $sender));
                    return false;
                }

                if (($invite = $inviteManager->getInviteFrom($target, $sender)) === null) {
                    $sender->sendMessage(Translator::translate("duel.command.invite.not_found_from", $sender, [$target->getName()]));
                    return false;
                }

                $inviteManager->removeInviteFrom($target, $sender);
                $sender->sendMessage(Translator::translate("duel.command.invite.accepted", $sender, [$target->getName()]));
                $target->sendMessage(Translator::translate("duel.command.invite.accepted_by", $target, [$sender->getName()]));
                
                $duelsManager->create($invite->getMode(), $invite->isRanked(), $target, $sender);
                return true;

            default:
                $sender->sendMessage(Translator::translate("duel.command.usage", $sender));
                return false;
        }
    }

    public function getDescriptionFor(PracticePlayer $player): string
    {
        return Translator::translate("duel.command.description", $player);
    }
}