<?php

declare(strict_types=1);

namespace reflex\configuration;

use pocketmine\utils\Config;
use reflex\Reflex;

class Configuration {
    private static array $settings = [];

    public static function init(Reflex $plugin): void {
        $config = new Config(
            $plugin->getDataFolder() . "config.json",
            Config::JSON,
            self::getDefaultSettings()
        );

        self::$settings = $config->getAll();
    }

    public static function getDefaultSettings(): array {
        return [
            "server-motd" => "§5§lSova",
            "server-name" => "Sova",
            "website" => "sovamc.com",
            "colored-website" => "§5sovamc.com",
            "shop" => "shop.sovamc.com",
            "telegram" => "t.me/sovapractice",
            "discord" => "sovamc.com/discord",
            "message-prefix" => "§5§lSova§r §7»",
            "broadcast-delay" => 12000,
            "lobby-yaw" => 0,
            "lobby-pitch" => 0,
            "telegram-bot-token" => "",
            "telegram-chat-id" => "0",
            "resourcepack-encryption-key" => "",
            "auto-encrypt-packs" => false
        ];
    }

    public static function getSettings(): array {
        return self::$settings;
    }
}