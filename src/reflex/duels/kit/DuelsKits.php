<?php

declare(strict_types=1);

namespace reflex\duels\kit;

use reflex\duels\kit\types\DuelKit;
use reflex\duels\kit\types\NoDebuff;
use reflex\duels\kit\types\Mace;
use reflex\duels\kit\types\Sumo;
use reflex\duels\kit\types\Boxing;
use reflex\duels\kit\types\MLGRush;
use reflex\duels\kit\types\GApple;
use reflex\duels\kit\types\FireballFight;
use reflex\duels\kit\types\BedFight;
use reflex\duels\kit\types\TheBridge;
use reflex\duels\kit\types\Spleef;
use pocketmine\utils\RegistryTrait;

/**
 * @method static NoDebuff NODEBUFF()
 * @method static Mace MACE()
 * @method static Sumo SUMO()
 * @method static Boxing BOXING()
 * @method static MLGRush MLGRUSH()
 * @method static GApple GAPPLE()
 * @method static FireballFight FIREBALLFIGHT()
 * @method static BedFight BEDFIGHT()
 * @method static TheBridge THEBRIDGE()
 * @method static Spleef SPLEEF()
 */
final class DuelsKits
{
    use RegistryTrait;

    private function __construct()
    {
    }

    protected static function register(string $name, DuelKit $kit): void
    {
        self::_registryRegister($name, $kit);
    }

    /** @return array<string, DuelKit> */
    public static function getAll(): array
    {
        return self::_registryGetAll();
    }

    protected static function setup(): void
    {
        self::register("nodebuff", new NoDebuff());
        self::register("mace", new Mace());
        self::register("sumo", new Sumo());
        self::register("boxing", new Boxing());
        self::register("mlgrush", new MLGRush());
        self::register("gapple", new GApple());
        self::register("fireballfight", new FireballFight());
        self::register("bedfight", new BedFight());
        self::register("thebridge", new TheBridge());
        self::register("spleef", new Spleef());
    }
}