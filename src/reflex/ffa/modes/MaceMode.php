<?php

declare(strict_types=1);

namespace reflex\ffa\modes;

use reflex\ffa\FFAManager;
use reflex\item\CustomItems;
use reflex\player\PracticePlayer;
use reflex\data\KnockBackData;
use reflex\settings\SettingsManager;
use XeonCh\Mace\ExtraItems;
use XeonCh\Mace\enchantments\MaceEnchantmentIds;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use pocketmine\utils\Limits;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\world\World;

final class MaceMode implements FFAMode {

    private string $arenaName = "ffa_mace";
    private World $arena;
    private array $playing = [];

    public function __construct(private FFAManager $ffaManager) {
        if (!($arena = $this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName))) {
            $this->ffaManager->getPlugin()->getServer()->getWorldManager()->loadWorld($this->arenaName);
            $arena = $this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName);
            $arena->setTime(World::TIME_DAY);
            $arena->stopTime();
        }
        $arena->setTime(World::TIME_DAY);
        $arena->stopTime();

        $this->arena = $arena;
    }

    public function giveKit(PracticePlayer $player): void {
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
      
    }

    public function teleportToArena(PracticePlayer $player): void {
        if (!($arena = $this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName))) {
            $this->ffaManager->getPlugin()->getServer()->getWorldManager()->loadWorld($this->arenaName);
            $arena = $this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName);
            $arena->setTime(World::TIME_DAY);
            $arena->stopTime();
        }
        $player->teleport($arena->getSpawnLocation());
    }

    public function joinArena(PracticePlayer $player): void {
        $this->ffaManager->getPlugin()->getLobbyManager()->removeFromLobby($player);
        $player->reset();
        $player->setKnockBackData($this->getKnockBackData());
        $this->teleportToArena($player);
        $this->giveKit($player);

        $this->playing[$player->getName()] = true;

        $this->ffaManager->updateScoreboard($player);
    }

    public function isInArena(PracticePlayer $player): bool {
        return isset($this->playing[$player->getName()]);
    }

    public function removeFromArena(PracticePlayer $player): void {
        unset($this->playing[$player->getName()]);
    }

    public function removeFromArenaByName(string $nickname): void {
        unset($this->playing[$nickname]);
    }

    public function getArena(): World {
        return $this->arena;
    }

    public function getArenaY(): int {
        return $this->getArena()->getSpawnLocation()->getFloorY();
    }

    public function getKnockBackData(): KnockBackData {
        return new KnockBackData(delay: 10, isVanilla: true);
    }

    public function getPlayers(): array {
        return $this->playing;
    }

    public function getOnlinePlayers(): int {
        return count($this->playing);
    }
}