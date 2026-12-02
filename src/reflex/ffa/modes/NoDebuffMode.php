<?php

declare(strict_types=1);

namespace reflex\ffa\modes;

use reflex\ffa\FFAManager;
use reflex\item\CustomItems;
use reflex\player\PracticePlayer;
use reflex\data\KnockBackData;
use reflex\settings\SettingsManager;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\ItemTypeIds;
use pocketmine\item\PotionType;
use pocketmine\item\VanillaItems;
use pocketmine\utils\Limits;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\world\sound\EndermanTeleportSound;
use pocketmine\world\World;

final class NoDebuffMode implements FFAMode
{

    private string $arenaName = "ffa_nodebuff";
    private World $arena;
    private array $playing = [];

    public function __construct(private FFAManager $ffaManager)
    {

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

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function giveKit(PracticePlayer $player): void
    {
        $armorInventory = $player->getArmorInventory();

        $helmet = VanillaItems::DIAMOND_HELMET();
        $helmet->setUnbreakable();
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $helmet->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $helmet->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1)); // 1 = lock_in_slot
        $armorInventory->setHelmet($helmet);

        $chestplate = VanillaItems::DIAMOND_CHESTPLATE();
        $chestplate->setUnbreakable();
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $chestplate->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $chestplate->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1)); // 1 = lock_in_slot
        $armorInventory->setChestplate($chestplate);

        $leggings = VanillaItems::DIAMOND_LEGGINGS();
        $leggings->setUnbreakable();
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $leggings->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $leggings->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1)); // 1 = lock_in_slot
        $armorInventory->setLeggings($leggings);

        $boots = VanillaItems::DIAMOND_BOOTS();
        $boots->setUnbreakable();
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        $boots->addEnchantment(new EnchantmentInstance(VanillaEnchantments::PROTECTION(), 1));
        $boots->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1)); // 1 = lock_in_slot
        $armorInventory->setBoots($boots);

        $inventory = $player->getInventory();

        $sword = VanillaItems::DIAMOND_SWORD();
        $sword->setUnbreakable();
        $sword->addEnchantment(new EnchantmentInstance(VanillaEnchantments::UNBREAKING(), 5));
        if (SettingsManager::isEnabled($player, 'lock_sword_pearl')) $sword->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $inventory->addItem($sword);

        $enderPearl = CustomItems::ENDER_PEARL();
        $enderPearl->setCount(16);
        if (SettingsManager::isEnabled($player, 'lock_sword_pearl')) $enderPearl->getNamedTag()->setTag("minecraft:item_lock", new ByteTag(1));
        $inventory->addItem($enderPearl);

        $healingSplashPotion = CustomItems::SPLASH_POTION();
        $healingSplashPotion->setType(PotionType::STRONG_HEALING);
        for ($i = 0; $i <= $inventory->getSize() - 2; $i++) {
            $inventory->addItem($healingSplashPotion);
        }

        $player->getEffects()->add(new EffectInstance(VanillaEffects::SPEED(), Limits::INT32_MAX, 0, false));
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function teleportToArena(PracticePlayer $player): void
    {
        if (!($arena = $this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName))) {
            $this->ffaManager->getPlugin()->getServer()->getWorldManager()->loadWorld($this->arenaName);
            $arena = $this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName);
            $arena->setTime(0);
            $arena->stopTime();
        }
        $player->teleport($arena->getSpawnLocation());
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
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

    /**
     * @param PracticePlayer $player
     * @return bool
     */
    public function isInArena(PracticePlayer $player): bool
    {
        return isset($this->playing[$player->getName()]);
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function removeFromArena(PracticePlayer $player): void
    {
        if (isset($this->playing[$player->getName()])) {
            unset($this->playing[$player->getName()]);

            $cooldownManager = $this->ffaManager->getPlugin()->getCooldownManager();
            if ($cooldownManager->getCooldown($player) !== null) {
                $cooldownManager->removeCooldown($player);
            }
        }
    }

    /**
     * @param string $nickname
     * @return void
     */
    public function removeFromArenaByName(string $nickname): void
    {
        if (isset($this->playing[$nickname])) {
            unset($this->playing[$nickname]);
        }
    }

    /**
     * @param PracticePlayer $player
     * @return int
     */
    public function countPotions(PracticePlayer $player): int
    {
        $potions = 0;
        foreach ($player->getInventory()->getContents() as $item) {
            if ($item->getTypeId() === ItemTypeIds::SPLASH_POTION) {
                $potions++;
            }
        }

        return $potions;
    }

    /**
     * @return World
     */
    public function getArena(): World
    {
        return $this->arena;
    }

    /**
     * @return int
     */
    public function getArenaY(): int
    {
        return $this->getArena()->getSpawnLocation()->getFloorY();
    }
    
    /**
     * @return KnockBackData
     */
    public function getKnockBackData(): KnockBackData
    {
        return new KnockBackData();
    }

    /**
     * @return array
     */
    public function getPlayers(): array
    {
        return $this->playing;
    }

    /**
     * @return int
     */
    public function getOnlinePlayers(): int
    {
        return count($this->getPlayers());
    }
}