<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\player\Player;

class GApple extends DuelKit
{
    public function give(Player $player): void
    {
        if (!$player->isConnected()) {
            return;
        }

        $armorInventory = $player->getArmorInventory();

        $helmet = VanillaItems::DIAMOND_HELMET();
        $helmet->setUnbreakable();
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 2));
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setHelmet($helmet);

        $chestplate = VanillaItems::DIAMOND_CHESTPLATE();
        $chestplate->setUnbreakable();
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 2));
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $chestplate->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setChestplate($chestplate);

        $leggings = VanillaItems::DIAMOND_LEGGINGS();
        $leggings->setUnbreakable();
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 2));
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $leggings->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setLeggings($leggings);

        $boots = VanillaItems::DIAMOND_BOOTS();
        $boots->setUnbreakable();
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 2));
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setBoots($boots);

        $inventory = $player->getInventory();

        $sword = VanillaItems::DIAMOND_SWORD();
        $sword->setUnbreakable();
        $sword->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $sword->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $inventory->addItem($sword);

        $gapple = VanillaItems::GOLDEN_APPLE()->setCount(16);
        $inventory->addItem($gapple);
    }
}