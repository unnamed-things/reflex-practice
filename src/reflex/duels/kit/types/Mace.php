<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use reflex\item\CustomItems;
use reflex\settings\SettingsManager;
use XeonCh\Mace\ExtraItems;
use XeonCh\Mace\enchantments\MaceEnchantmentIds;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\player\Player;
use pocketmine\utils\Limits;

class Mace extends DuelKit
{
    public function give(Player $player): void
    {
        if (!($player->isConnected())) {
            return;
        }

        $armorInventory = $player->getArmorInventory();

        $helmet = VanillaItems::DIAMOND_HELMET();
        $helmet->setUnbreakable();
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setHelmet($helmet);

        $chestplate = VanillaItems::DIAMOND_CHESTPLATE();
        $chestplate->setUnbreakable();
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $chestplate->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setChestplate($chestplate);

        $leggings = VanillaItems::DIAMOND_LEGGINGS();
        $leggings->setUnbreakable();
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $leggings->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setLeggings($leggings);

        $boots = VanillaItems::DIAMOND_BOOTS();
        $boots->setUnbreakable();
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setBoots($boots);

        $inventory = $player->getInventory();

        $mace = ExtraItems::MACE();
        $mace->setUnbreakable();
        $mace->addEnchantment(new EnchantmentInstance(MaceEnchantmentIds::WIND_BURST(), 1));
        $inventory->addItem($mace);

        $windCharge = ExtraItems::WIND();
        $windCharge->setCount(64);
        $inventory->addItem($windCharge);

        $player->getEffects()->clear();
    }
}