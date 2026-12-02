<?php

declare(strict_types=1);

namespace reflex\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use reflex\command\ApiCommand;
use reflex\player\PracticePlayer;
use reflex\provider\SQLiteProvider;
use reflex\util\Translator;
use reflex\Reflex;
use reflex\permission\PermissionType;
use function array_key_exists;
use function array_keys;
use function count;
use function implode;
use function is_bool;
use function is_float;
use function is_int;
use function is_numeric;

final class DataCommand extends ApiCommand {

    public function __construct(
        private readonly Reflex $plugin
    ) {
        $this->setPermission(PermissionType::DATA->value);
        parent::__construct("data", "Edit player data in DB", "Usage: /data <player> <section> <key> <value>");

        $this->getCommandArgs()->addParameter(0, "player", AvailableCommandsPacket::ARG_TYPE_TARGET);
        $this->getCommandArgs()->addParameter(0, "section", AvailableCommandsPacket::ARG_TYPE_STRING, false, "sections", array_keys(SQLiteProvider::DEFAULT_DATA));
        $this->getCommandArgs()->addParameter(0, "key", AvailableCommandsPacket::ARG_TYPE_STRING);
        $this->getCommandArgs()->addParameter(0, "value", AvailableCommandsPacket::ARG_TYPE_RAWTEXT);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool {
        if (!$this->testPermission($sender)) {
            return false;
        }

        if (count($args) < 4) {
            $sender->sendMessage(Translator::translate('command.data.usage', $sender));
            return true;
        }

        [$playerName, $section, $key, $value] = $args;

        $provider = $this->plugin->getProvider();

        if (!isset(SQLiteProvider::DEFAULT_DATA[$section])) {
            $sender->sendMessage(Translator::translate('command.data.invalid_section', $sender, [implode(', ', array_keys(SQLiteProvider::DEFAULT_DATA))]));
            return true;
        }

        if (!array_key_exists($key, SQLiteProvider::DEFAULT_DATA[$section])) {
            $sender->sendMessage(Translator::translate('command.data.invalid_key', $sender, [$section, implode(', ', array_keys(SQLiteProvider::DEFAULT_DATA[$section]))]));
            return true;
        }

        $defaultValue = SQLiteProvider::DEFAULT_DATA[$section][$key];
        if (is_bool($defaultValue)) {
            $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($parsed === null) {
                $sender->sendMessage(Translator::translate('command.data.invalid_bool', $sender));
                return true;
            }
            $value = $parsed;
        } elseif (is_int($defaultValue)) {
            if (!is_numeric($value)) {
                $sender->sendMessage(Translator::translate('command.data.invalid_number', $sender));
                return true;
            }
            $value = (int)$value;
        } elseif (is_float($defaultValue)) {
            if (!is_numeric($value)) {
                $sender->sendMessage(Translator::translate('command.data.invalid_number', $sender));
                return true;
            }
            $value = (float)$value;
        }

        if (!$provider->isRegisteredByNickname($playerName)) {
            $sender->sendMessage(Translator::translate('command.data.player_not_found', $sender, [$playerName]));
            return true;
        }

        $provider->setValueByNickname($playerName, $section, $key, $value);
        $sender->sendMessage(Translator::translate('command.data.success', $sender, [$playerName, $section, $key, (string)$value]));

        return true;
    }

    public function getDescriptionFor(PracticePlayer $player): string {
        return Translator::translate('command.data.description', $player);
    }
}