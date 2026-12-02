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

final class PingCommand extends ApiCommand
{
    public function __construct(private Reflex $plugin)
    {
        $this->setPermission(PermissionType::PING->value);
        parent::__construct("ping", "Check your or another player's ping", "Usage: /ping [player]", []);

        $this->getCommandArgs()->addParameter(0, "player", AvailableCommandsPacket::ARG_TYPE_TARGET, true);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool
    {
        if (!$this->testPermission($sender)) {
            return false;
        }

        if (count($args) === 0) {
            if ($this->isConsole($sender)) {
                return true;
            }

            /** @var PracticePlayer $sender */
            $ping = $sender->getNetworkSession()->getPing();
            $sender->sendMessage(
                Translator::translate('command.ping.self', $sender, [$ping])
            );
            return true;
        }

        $targetName = $args[0];
        $target = $this->plugin->getServer()->getPlayerByPrefix($targetName);

        if (!$target instanceof PracticePlayer) {
            $sender->sendMessage(
                Translator::translate('command.ping.player_not_found', $sender, [$targetName])
            );
            return true;
        }

        $ping = $target->getNetworkSession()->getPing();
        $sender->sendMessage(
            Translator::translate('command.ping.other', $sender, [
                $target->getName(),
                $ping
            ])
        );

        return true;
    }

    public function getDescriptionFor(PracticePlayer $player): string
    {
        return Translator::translate('command.ping.description', $player);
    }
}