<?php

declare(strict_types=1);

namespace reflex\logger;

use pocketmine\command\CommandSender;
use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\util\Translator;
use reflex\permission\PermissionType;

final class ClientConsoleCommand extends ApiCommand {

    public function __construct() {
        parent::__construct(
            "clientconsole",
            "Toggle client console",
            "Usage: /clientconsole",
            ["console"]
        );
        
        $this->setPermission(PermissionType::CLIENT_CONSOLE->value);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool {
        if ($this->isConsole($sender)) {
            return true;
        }

        $enabled = $sender->isClientConsoleEnabled();
        $sender->setClientConsoleEnabled(!$enabled);

        $sender->sendTranslatedMessage(
            $enabled ? "command.clientconsole.disabled" : "command.clientconsole.enabled"
        );

        return true;
    }

    public function getDescriptionFor(PracticePlayer $player): string {
        return Translator::translate("command.clientconsole.description", $player);
    }
}