<?php

declare(strict_types=1);

namespace reflex\cosmetics\cape\types;

use pocketmine\player\Player;
use reflex\Reflex;
use reflex\permission\PermissionType;
use reflex\util\Translator;

class EndermanCape implements CapeType {

    public function getPermission(): string {
        return PermissionType::COSMETICS_CAPE_ENDERMAN->value;
    }

    public function getDisplayName(Player $player): string {
        return Translator::translate("cosmetics.capes.enderman", $player);
    }

    public function getIcon(): string {
        return "textures/items/ender_pearl";
    }
}