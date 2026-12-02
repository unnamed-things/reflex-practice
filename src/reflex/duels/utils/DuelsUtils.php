<?php

declare(strict_types=1);

namespace reflex\duels\utils;

use pocketmine\utils\TextFormat;

final class DuelsUtils
{
    public const string WORLDS_FOLDER = "worlds";
    public const int MAX_DURATION = 900;

    public static function getCountdownColor(int $countdown): string
    {
        return match ($countdown) {
            10 => TextFormat::DARK_GREEN,
            9  => TextFormat::GREEN,
            8  => TextFormat::AQUA,
            7  => TextFormat::DARK_AQUA,
            6  => TextFormat::BLUE,
            5  => TextFormat::DARK_BLUE,
            4  => TextFormat::LIGHT_PURPLE,
            3  => TextFormat::YELLOW,
            2  => TextFormat::GOLD,
            1  => TextFormat::RED,
            default => TextFormat::WHITE
        };
    }
}