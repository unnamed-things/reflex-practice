<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\utils\Limits;

class Boxing extends DuelKit
{
    public function give(Player $player): void
    {
        if (!($player->isConnected())) {
            return;
        }
        $player->getInventory()->addItem(
            VanillaItems::DIAMOND_SWORD()
                ->setUnbreakable()
                ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5))
        );
        $player->getInventory()->addItem(
            VanillaItems::DIAMOND_AXE()
                ->setUnbreakable()
                ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5))
        );
        $player->getEffects()->add(new EffectInstance(VanillaEffects::RESISTANCE(), Limits::INT32_MAX, 255, false));
        $player->getEffects()->add(new EffectInstance(VanillaEffects::SPEED(), Limits::INT32_MAX, 0, false));
    }
}