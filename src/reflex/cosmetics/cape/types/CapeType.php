<?php

declare(strict_types=1);

namespace reflex\cosmetics\cape\types;

use pocketmine\player\Player;

interface CapeType {
    public function getPermission(): string;
    public function getDisplayName(Player $player): string;
    public function getIcon(): string;
}