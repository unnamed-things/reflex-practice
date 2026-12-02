<?php

declare(strict_types=1);

namespace reflex\ffa\command;

use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\util\Translator;
use reflex\ffa\FFAManager;
use reflex\permission\PermissionType;
use pocketmine\command\CommandSender;

final class RekitCommand extends ApiCommand
{
    public function __construct(private FFAManager $ffaManager)
    {
        $this->setPermission(PermissionType::REKIT->value);
        parent::__construct("rekit", "Get a new kit on arena", "Usage: /rekit");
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
        $ffaManager = $this->ffaManager;
        
        if (!$ffaManager->isInFFA($sender)) {
            $sender->sendTranslatedMessage('command.rekit.not_in_ffa');
            return true;
        }

        if ($ffaManager->isInCombat($sender)) {
            $sender->sendTranslatedMessage('command.rekit.in_combat');
            return true;
        }

        if ($ffaManager->hasRespawnDelay($sender)) {
            $sender->sendTranslatedMessage('command.rekit.in_respawn_delay');
            return true;
        }

        $ffaManager->reKit($sender);
        $sender->sendTranslatedMessage('command.rekit.success');
        return true;
    }

    public function getDescriptionFor(PracticePlayer $player): string
    {
        return Translator::translate('command.rekit.description', $player);
    }
}