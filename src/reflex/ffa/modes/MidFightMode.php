<?php

declare(strict_types=1);

namespace reflex\ffa\modes;

use reflex\ffa\FFAManager;
use reflex\player\PracticePlayer;
use reflex\data\KnockBackData;
use reflex\settings\SettingsManager;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\world\World;

final class MidFightMode implements FFAMode
{
    private string $arenaName = "ffa_midfight";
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
        $armor = $player->getArmorInventory();

        $helmet = VanillaItems::DIAMOND_HELMET();
        $helmet->setUnbreakable();
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setHelmet($helmet);

        $chest = VanillaItems::DIAMOND_CHESTPLATE();
        $chest->setUnbreakable();
        $chest->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setChestplate($chest);

        $legs = VanillaItems::DIAMOND_LEGGINGS();
        $legs->setUnbreakable();
        $legs->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setLeggings($legs);

        $boots = VanillaItems::DIAMOND_BOOTS();
        $boots->setUnbreakable();
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $armor->setBoots($boots);

        $inventory = $player->getInventory();

        $sword = VanillaItems::DIAMOND_SWORD();
        $sword->setUnbreakable();
        if (SettingsManager::isEnabled($player, 'lock_sword_pearl')) {
            $sword->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        }

        $inventory->addItem($sword);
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
        unset($this->playing[$player->getName()]);
    }

    public function removeFromArenaByName(string $nickname): void
    {
        unset($this->playing[$nickname]);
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