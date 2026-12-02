<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\block\VanillaBlocks;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\utils\Limits;

class MLGRush extends DuelKit
{
    public function give(Player $player): void
    {
        if (!($player->isConnected())) {
            return;
        }
        $player->getInventory()->addItem(
            VanillaItems::STICK()
                ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::KNOCKBACK(), 3))
        );
        $player->getInventory()->addItem(
            VanillaBlocks::SANDSTONE()->asItem()->setCount(64)
        );
        $player->getInventory()->addItem(
            VanillaItems::IRON_PICKAXE()
                ->setUnbreakable()
                ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5))
        );
        $player->getEffects()->add(new EffectInstance(VanillaEffects::RESISTANCE(), Limits::INT32_MAX, 255, false));
    }
}