<?php

declare(strict_types=1);

namespace reflex\command\defaults;

use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\Reflex;
use reflex\util\Translator;
use reflex\permission\PermissionType;
use reflex\settings\SettingsManager;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;

final class TellCommand extends ApiCommand
{
    public function __construct(private Reflex $plugin)
    {
        $this->setPermission(PermissionType::TELL->value);
        parent::__construct("tell", "Send a private message to a player", "Usage: /tell <player> <message>", ["dm", "ls", "whisper", "m", "msg"]);
        
        $this->getCommandArgs()->addParameter(0, "player", AvailableCommandsPacket::ARG_TYPE_TARGET);
        $this->getCommandArgs()->addParameter(0, "message");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool
    {
        if (!$this->testPermission($sender)) {
            return false;
        }

        if ($this->isConsole($sender)) {
            return true;
        }

        if (count($args) < 2) {
            $sender->sendMessage(Translator::translate('command.tell.usage', $sender));
            return true;
        }

        /** @var PracticePlayer $sender */
        $targetName = array_shift($args);
        $message = implode(" ", $args);
        
        $target = $this->plugin->getServer()->getPlayerByPrefix($targetName);
        
        if (!$target instanceof PracticePlayer) {
            $sender->sendTranslatedMessage('command.tell.player_not_found', [$targetName]);
            return true;
        }
        
        if ($target->getName() === $sender->getName()) {
            $sender->sendTranslatedMessage('command.tell.self_message');
            return true;
        }
        
        if (!SettingsManager::isEnabled($target, 'direct_messages')) {
             $sender->sendTranslatedMessage('command.tell.disabled');
        }
      
        $senderFormat = Translator::translate('command.tell.sender_format', $sender, [
            $target->getName(),
            $message
        ]);
        
        $targetFormat = Translator::translate('command.tell.receiver_format', $target, [
            $sender->getName(),
            $message
        ]);
        
        $sender->sendMessage($senderFormat);
        $target->sendMessage($targetFormat);
        
        return true;
    }

    public function getDescriptionFor(PracticePlayer $player): string
    {
        return Translator::translate('command.tell.description', $player);
    }
}