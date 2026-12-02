<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle\types;

use pocketmine\world\Position;
use pocketmine\player\Player;

interface ParticleType {
    public function spawn(Position $position, Player $player): void;
    public function getPermission(): string;
    public function getDisplayName(Player $player): string;
    public function getIcon(): string;
}