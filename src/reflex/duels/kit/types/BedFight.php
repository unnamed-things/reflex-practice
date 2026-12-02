<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use pocketmine\item\VanillaItems;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\block\VanillaBlocks;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\player\Player;

class BedFight extends DuelKit
{
    public function give(Player $player): void
    {
        if (!$player->isConnected()) {
            return;
        }

        $armorInventory = $player->getArmorInventory();

        $helmet = VanillaItems::LEATHER_HELMET();
        $helmet->setUnbreakable();
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setHelmet($helmet);

        $chestplate = VanillaItems::LEATHER_CHESTPLATE();
        $chestplate->setUnbreakable();
        $chestplate->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setChestplate($chestplate);

        $leggings = VanillaItems::LEATHER_LEGGINGS();
        $leggings->setUnbreakable();
        $leggings->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setLeggings($leggings);

        $boots = VanillaItems::LEATHER_BOOTS();
        $boots->setUnbreakable();
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setBoots($boots);

        $inventory = $player->getInventory();

        $inventory->addItem(VanillaItems::WOODEN_SWORD());

        $wool = VanillaBlocks::WOOL()->asItem()->setCount(64);
        $inventory->addItem($wool);

        $shears = VanillaItems::SHEARS();
        $inventory->addItem($shears);

        $pickaxe = VanillaItems::WOODEN_PICKAXE();
        $pickaxe->addEnchantment(new EnchantmentInstance(VanillaEnchantments::EFFICIENCY(), 1));
        $inventory->addItem($pickaxe);

        $axe = VanillaItems::WOODEN_AXE();
        $axe->addEnchantment(new EnchantmentInstance(VanillaEnchantments::EFFICIENCY(), 1));
        $inventory->addItem($axe);
    }
}