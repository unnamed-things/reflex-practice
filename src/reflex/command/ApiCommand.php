<?php

declare(strict_types=1);

namespace reflex\command;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\player\Player;
use reflex\player\PracticePlayer;
use reflex\command\args\CommandArgs;
use pmmp\RconServer\RconCommandSender;

abstract class ApiCommand extends Command {
    private CommandArgs $commandArgs;

    public function __construct(string $name, string $description = "", string|null $usageMessage = null, array $aliases = []) {
        $this->commandArgs = CommandArgs::empty();
        parent::__construct($name, $description, $usageMessage, $aliases);
    }

    final protected function isConsole(CommandSender $sender): bool {
        return !$sender instanceof Player && $sender instanceof ConsoleCommandSender || $sender instanceof RconCommandSender;
    }

    final public function getCommandArgs(): CommandArgs {
        return $this->commandArgs;
    }

    abstract public function getDescriptionFor(PracticePlayer $player): string;
}