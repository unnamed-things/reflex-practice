<?php

declare(strict_types=1);

namespace reflex\duels\kit\types;

use reflex\item\CustomItems;
use reflex\player\PracticePlayer;
use reflex\settings\SettingsManager;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\PotionType;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\player\Player;
use pocketmine\utils\Limits;

class NoDebuff extends DuelKit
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
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setHelmet($helmet);

        $chestplate = VanillaItems::DIAMOND_CHESTPLATE();
        $chestplate->setUnbreakable();
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $chestplate->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setChestplate($chestplate);

        $leggings = VanillaItems::DIAMOND_LEGGINGS();
        $leggings->setUnbreakable();
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $leggings->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setLeggings($leggings);

        $boots = VanillaItems::DIAMOND_BOOTS();
        $boots->setUnbreakable();
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setBoots($boots);

        $inventory = $player->getInventory();

        $sword = VanillaItems::DIAMOND_SWORD();
        $sword->setUnbreakable();
        $sword->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        /** @var PracticePlayer $player */
        if (SettingsManager::isEnabled($player, 'lock_sword_pearl')) {
            $sword->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        }
        $inventory->addItem($sword);

        $enderPearl = CustomItems::ENDER_PEARL()->setCount(16);
        /** @var PracticePlayer $player */
        if (SettingsManager::isEnabled($player, 'lock_sword_pearl')) {
            $enderPearl->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        }
        $inventory->addItem($enderPearl);

        $healingSplashPotion = CustomItems::SPLASH_POTION()->setType(PotionType::STRONG_HEALING);
        for ($i = 0; $i <= $inventory->getSize() - 2; $i++) {
            $inventory->addItem($healingSplashPotion);
        }

        $player->getEffects()->add(new EffectInstance(VanillaEffects::SPEED(), Limits::INT32_MAX, 0, false));
    }
}