<?php

declare(strict_types=1);

namespace reflex\ffa\modes;

use reflex\ffa\FFAManager;
use reflex\player\PracticePlayer;
use reflex\data\KnockBackData;
use reflex\settings\SettingsManager;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\world\World;
use pocketmine\utils\Limits;

final class GAppleMode implements FFAMode
{
    private string $arenaName = "ffa_gapple";
    private World $arena;
    private array $playing = [];

    public function __construct(private FFAManager $ffaManager)
    {
        $worldManager = $this->ffaManager->getPlugin()->getServer()->getWorldManager();
        if (!($arena = $worldManager->getWorldByName($this->arenaName))) {
            $worldManager->loadWorld($this->arenaName);
            $arena = $worldManager->getWorldByName($this->arenaName);
        }
        $arena->setTime(World::TIME_DAY);
        $arena->stopTime();
        $this->arena = $arena;
    }

    public function giveKit(PracticePlayer $player): void
    {
        $armorInventory = $player->getArmorInventory();

        $helmet = VanillaItems::DIAMOND_HELMET();
        $helmet->setUnbreakable();
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setHelmet($helmet);

        $chestplate = VanillaItems::DIAMOND_CHESTPLATE();
        $chestplate->setUnbreakable();
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $chestplate->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setChestplate($chestplate);

        $leggings = VanillaItems::DIAMOND_LEGGINGS();
        $leggings->setUnbreakable();
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $leggings->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setLeggings($leggings);

        $boots = VanillaItems::DIAMOND_BOOTS();
        $boots->setUnbreakable();
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armorInventory->setBoots($boots);

        $inventory = $player->getInventory();

        $sword = VanillaItems::DIAMOND_SWORD();
        $sword->setUnbreakable();
        $sword->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        if (SettingsManager::isEnabled($player, 'lock_sword_pearl')) {
            $sword->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        }
        $inventory->addItem($sword);

        $inventory->addItem(VanillaItems::GOLDEN_APPLE()->setCount(16));
    }

    public function teleportToArena(PracticePlayer $player): void
    {
        $worldManager = $this->ffaManager->getPlugin()->getServer()->getWorldManager();
        if (!($arena = $worldManager->getWorldByName($this->arenaName))) {
            $worldManager->loadWorld($this->arenaName);
            $arena = $worldManager->getWorldByName($this->arenaName);
            $arena->setTime(World::TIME_DAY);
            $arena->stopTime();
        }
        $player->teleport($arena->getSpawnLocation());
    }

    public function joinArena(PracticePlayer $player): void
    {
        $this->ffaManager->getPlugin()->getLobbyManager()->removeFromLobby($player);
        $player->reset();
        $player->setKnockBackData($this->getKnockBackData());
        $this->teleportToArena($player);
        $this->giveKit($player);
        $this->playing[$player->getName()] = true;
        $this->ffaManager->updateScoreboard($player);
    }

    public function isInArena(PracticePlayer $player): bool
    {
        return isset($this->playing[$player->getName()]);
    }

    public function removeFromArena(PracticePlayer $player): void
    {
        if (isset($this->playing[$player->getName()])) {
            unset($this->playing[$player->getName()]);
        }
    }

    public function removeFromArenaByName(string $nickname): void
    {
        unset($this->playing[$nickname]);
    }

    public function countGapples(PracticePlayer $player): int
    {
        $gapples = 0;
        foreach ($player->getInventory()->getContents() as $item) {
            if ($item->getTypeId() === ItemTypeIds::GOLDEN_APPLE) {
                $gapples += $item->getCount();
            }
        }
        return $gapples;
    }

    public function getArena(): World
    {
        return $this->arena;
    }

    public function getArenaY(): int
    {
        return $this->getArena()->getSpawnLocation()->getFloorY();
    }

    public function getKnockBackData(): KnockBackData
    {
        return new KnockBackData();
    }

    public function getPlayers(): array
    {
        return $this->playing;
    }

    public function getOnlinePlayers(): int
    {
        return count($this->playing);
    }
}