<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\item\kit;

use reflex\ffa\modes\build\BuildMode;
use reflex\item\CustomItems;
use reflex\Reflex;
use pocketmine\block\VanillaBlocks;
use pocketmine\color\Color;
use pocketmine\inventory\PlayerInventory;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use reflex\player\PracticePlayer;

final class KitManager
{
    private readonly Reflex $plugin;

    /** @var array<string, PracticePlayer> */
    private array $editors = [];

    public function __construct(private readonly BuildMode $gameManager)
    {
        $this->plugin = $this->gameManager->getPlugin();
    }

    public function getData(PracticePlayer $player): array
    {
        return KitConstants::DEFAULT;
    }

    public function give(PracticePlayer $player): void
    {
            $armorInventory = $player->getArmorInventory();
            $armorInventory->setHelmet(
                VanillaItems::LEATHER_CAP()
                    ->setUnbreakable()
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION()))
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3))->setCustomColor(Color::fromARGB(1))
            );
            $armorInventory->setChestplate(
                VanillaItems::CHAINMAIL_CHESTPLATE()
                    ->setUnbreakable()
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION()))
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3))->setCustomColor(Color::fromARGB(1))
            );
            $armorInventory->setLeggings(
                VanillaItems::LEATHER_PANTS()
                    ->setUnbreakable()
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION()))
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3))->setCustomColor(Color::fromARGB(1))
            );
            $armorInventory->setBoots(
                VanillaItems::LEATHER_BOOTS()
                    ->setUnbreakable()
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION()))
                    ->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3))->setCustomColor(Color::fromARGB(1))
            );

        $inventory = $player->getInventory();
        $data = $this->getData($player);
        $inventory->setItem($data[KitConstants::GOLDEN_SWORD], VanillaItems::GOLDEN_SWORD()->setUnbreakable()->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3)));
        $inventory->setItem($data[KitConstants::SANDSTONE], VanillaBlocks::SANDSTONE()->asItem()->setCount(64));
        $inventory->setItem($data[KitConstants::STICK], VanillaItems::STICK()->addEnchantment(new EnchantmentInstance(VanillaEnchantments::KNOCKBACK(), 2)));
        $inventory->setItem($data[KitConstants::ENDER_PEARL], CustomItems::ENDER_PEARL());
        $inventory->setItem($data[KitConstants::BOW], VanillaItems::BOW()->setUnbreakable()->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3)));
        $inventory->setItem($data[KitConstants::IRON_PICKAXE], VanillaItems::IRON_PICKAXE()->setUnbreakable()->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 3)));
        $inventory->setItem($data[KitConstants::COBWEB], VanillaBlocks::COBWEB()->asItem()->setCount(3));
        $inventory->setItem($data[KitConstants::GOLDEN_APPLE], VanillaItems::GOLDEN_APPLE());
        $inventory->setItem($data[KitConstants::ARROW], VanillaItems::ARROW()->setCount(2));
    }

    private function getItemIndex(PlayerInventory $inventory, int $itemTypeId): ?int
    {
        foreach ($inventory->getContents() as $index => $item) {
            if ($item->getTypeId() === $itemTypeId) {
                return $index;
            }
        }
        return null;
    }
}
