<?php

declare(strict_types=1);

namespace reflex\command\defaults;

use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\Reflex;
use reflex\util\Translator;
use reflex\permission\PermissionType;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use jojoe77777\FormAPI\SimpleForm;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

final class RulesCommand extends ApiCommand
{
    public function __construct(private Reflex $plugin)
    {
        $this->setPermission(PermissionType::RULES->value);
        parent::__construct("rules", "View server rules", "Usage: /rules", []);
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
        $form = new SimpleForm(function (Player $player, ?int $data) {});

        $form->setTitle(Translator::translate('rules.menu.title', $sender));
        $form->setContent(Translator::translate('rules.menu.content', $sender));
        $form->addButton(Translator::translate('rules.menu.button_close', $sender));

        $sender->sendForm($form);
        return true;
    }

    public function getDescriptionFor(PracticePlayer $player): string
    {
        return Translator::translate('command.rules.description', $player);
    }
}