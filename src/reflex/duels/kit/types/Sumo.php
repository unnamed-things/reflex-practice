<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\player\Player;
use pocketmine\utils\Limits;

class Sumo extends DuelKit
{
    public function give(Player $player): void
    {
        if (!($player->isConnected())) {
            return;
        }
        $player->getEffects()->add(new EffectInstance(VanillaEffects::RESISTANCE(), Limits::INT32_MAX, 255, false));
    }
}