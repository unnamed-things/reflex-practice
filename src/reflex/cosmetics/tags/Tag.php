<?php

declare(strict_types=1);

namespace reflex\cosmetics\tags;

enum Tag: string {
    case Shinigami = '§8Shinigami';
    case Eva01 = '§5EVA-01';
    case Titan = '§cTitan';
    case Pirate = '§6Pirate';
    case Hollow = '§7Hollow';
    case Cursed = '§4Cursed';
    case Hero = '§bHero';
    case Slayer = '§cSlayer';
    case Skibidi = '§eSkibidi';

    case Glitch = '§5Glitch';
    case Voidwalker = '§0Voidwalker';
    case Umbra = '§8Umbra';
    case Reaper = '§7Reaper';
    case Ragnarok = '§5Ragnarok';
    case Blood = '§cBlood';
    case Venom = '§2Venom';
    case Rogue = '§6Rogue';
    case Chaotic = '§5Chaotic';
    case Zen = '§aZen';

    case X = '§4X';
    case Zero = '§7Zero';
    case One = '§fOne';
    case Goat = '§6GOAT';
    case Kingpin = '§cKingpin';
    case Godmode = '§dGodmode';

    public function getPermission(): string {
        return "cosmetics.tag." . strtolower($this->name);
    }

    public function getDisplayName(): string {
        return $this->value;
    }

    public function getChatFormat(): string {
        return ' §l' . $this->value . '§r';
    }
}