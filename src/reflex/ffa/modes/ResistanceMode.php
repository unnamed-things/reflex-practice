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
use pocketmine\world\World;

final class ResistanceMode implements FFAMode
{

    private string $arenaName = "ffa_resistance";
    private World $arena;
    private array $playing = [];

    public function __construct(private readonly FFAManager $ffaManager)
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
        $inventory = $player->getInventory();

        $player->getInventory()->addItem(VanillaItems::STEAK());

        $player->getEffects()->add(new EffectInstance(VanillaEffects::RESISTANCE(), Limits::INT32_MAX, 255, false));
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