<?php

declare(strict_types=1);

namespace reflex\duels\modes;

use reflex\duels\modes\types\NoDebuff;
use reflex\duels\modes\types\Mace;
use reflex\duels\modes\types\sumo\Sumo;
use reflex\duels\modes\types\boxing\Boxing;
use reflex\duels\modes\types\mlgrush\MLGRush;
use reflex\duels\modes\types\GApple;
use reflex\duels\modes\types\fireballfight\FireballFight;
use reflex\duels\modes\types\bedfight\BedFight;
use reflex\duels\modes\types\thebridge\TheBridge;
use reflex\duels\modes\types\spleef\Spleef;
use pocketmine\utils\TextFormat;

enum DuelMode: string
{
    case NoDebuff = "nodebuff";
    case Mace = "mace";
    case Sumo = "sumo";
    case Boxing = "boxing";
    case MLGRush = "mlgrush";
    case GApple = "gapple";
    case FireballFight = "fireballfight";
    case BedFight = "bedfight";
    case TheBridge = "thebridge";
    case Spleef = "spleef";

    public function newDuel(): Duel
    {
        return match ($this) {
            self::NoDebuff => new NoDebuff(),
            self::Mace => new Mace(),
            self::Sumo => new Sumo(),
            self::Boxing => new Boxing(),
            self::MLGRush => new MLGRush(),
            self::GApple => new GApple(),
            self::FireballFight => new FireballFight(),
            self::BedFight => new BedFight(),
            self::TheBridge => new TheBridge(),
            self::Spleef => new Spleef()
        };
    }

    public function getDisplayName(): string
    {
        return match ($this) {
            self::NoDebuff => TextFormat::RED . $this->name,
            self::Mace => TextFormat::LIGHT_PURPLE . $this->name,
            self::Sumo => TextFormat::GREEN . $this->name,
            self::Boxing => TextFormat::BLUE . $this->name,
            self::MLGRush => TextFormat::MINECOIN_GOLD . "MLG" . TextFormat::YELLOW . "Rush",
            self::GApple => TextFormat::YELLOW . $this->name,
            self::FireballFight => TextFormat::GOLD . "Fireball Fight",
            self::BedFight => TextFormat::RED . "Bed Fight",
            self::TheBridge => TextFormat::BLUE . "The Bridge",
            self::Spleef => TextFormat::AQUA . $this->name,
        };
    }

    public function getFormIcon(): string
    {
        return match ($this) {
            self::NoDebuff => "textures/items/potion_bottle_splash_heal",
            self::Mace => "textures/items/mace",
            self::Sumo => "textures/items/slimeball",
            self::Boxing => "textures/items/diamond_sword",
            self::MLGRush => "textures/items/stick",
            self::GApple => "textures/items/apple_golden",
            self::FireballFight => "textures/items/fireball",
            self::BedFight => "textures/items/bed_red",
            self::TheBridge => "textures/items/ender_pearl",
            self::Spleef => "textures/items/diamond_shovel"
        };
    }
}