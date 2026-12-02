<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\item\VanillaItems;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\player\Player;

class TheBridge extends DuelKit
{
    public function give(Player $player): void
    {
        if (!$player->isConnected()) {
            return;
        }

        $armor = $player->getArmorInventory();

        $helmet = VanillaItems::LEATHER_HELMET();
        $helmet->setUnbreakable();
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setHelmet($helmet);

        $chest = VanillaItems::LEATHER_CHESTPLATE();
        $chest->setUnbreakable();
        $chest->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setChestplate($chest);

        $legs = VanillaItems::LEATHER_LEGGINGS();
        $legs->setUnbreakable();
        $legs->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setLeggings($legs);

        $boots = VanillaItems::LEATHER_BOOTS();
        $boots->setUnbreakable();
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setBoots($boots);

        $inv = $player->getInventory();
        $inv->clearAll();

        $sword = VanillaItems::IRON_SWORD();
        $sword->setUnbreakable();
        $inv->addItem($sword);

        $bow = VanillaItems::BOW();
        $bow->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3));
        $inv->addItem($bow);

        $pickaxe = VanillaItems::DIAMOND_PICKAXE();
        $pickaxe->addEnchantment(new EnchantmentInstance(VanillaEnchantments::EFFICIENCY(), 3));
        $pickaxe->setUnbreakable();
        $inv->addItem($pickaxe);

        $terracotta = VanillaBlocks::TERRACOTTA()->asItem()->setCount(64);
        $inv->addItem($terracotta);
        $inv->addItem($terracotta->setCount(64));

        $apples = VanillaItems::GOLDEN_APPLE()->setCount(8);
        $inv->addItem($apples);

        $inv->setItem(8, VanillaItems::ARROW()->setCount(1));
    }
}