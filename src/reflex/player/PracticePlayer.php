<?php

declare(strict_types=1);

namespace reflex\player;

use reflex\Reflex;
use reflex\data\KnockBackData;
use reflex\data\ClicksData;
use reflex\configuration\Configuration;
use reflex\util\Translator;
use reflex\scoreboard\Scoreboard;
use reflex\duels\modes\Duel;
use reflex\entity\types\PracticeDeadPlayer;
use reflex\entity\types\PracticeLightningBolt;
use reflex\sound\VanillaSounds;
use reflex\util\ExperienceUtils;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\types\DeviceOS;
use pocketmine\player\Player;
use pocketmine\player\GameMode;
use pocketmine\player\PlayerInfo;
use pocketmine\entity\Location;
use pocketmine\Server;

class PracticePlayer extends Player {
    private KnockBackData $knockBackData;
    private ClicksData $clicksData;
    private ?Scoreboard $scoreboard = null;
    private ?Duel $duel = null;
    private int $deviceOS;
    private string $deviceModel;
    private string $gameVersion;
    private bool $clientConsoleEnabled = false;

    public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedTag, ?KnockBackData $knockBackData = null, ?ClicksData $clicksData = null) {
        parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedTag);
        $this->knockBackData = $knockBackData ?? new KnockBackData();
        $this->clicksData = $clicksData ?? new ClicksData();
        
        $extraData = $playerInfo->getExtraData();
        $this->deviceOS = $extraData['DeviceOS'];
        $this->deviceModel = $extraData['DeviceModel'];
        $this->gameVersion = $extraData['GameVersion'];
    }

    public function getKnockBackData(): KnockBackData {
        return $this->knockBackData;
    }

    public function setKnockBackData(KnockBackData $knockBackData): void {
        $this->knockBackData = $knockBackData;
    }
    
    public function getClicksData(): ClicksData {
        return $this->clicksData;
    }

    public function knockBack(float $x, float $z, float $force = 0.4, ?float $verticalLimit = 0.4): void {
        if ($this->knockBackData->isVanilla) {
            parent::knockBack($x, $z);
            return;
        }

        $f = sqrt($x * $x + $z * $z);
        if ($f <= 0) {
            return;
        }

        $f = 1 / $f;

        $motionX = $this->motion->x / 2;
        $motionY = $this->motion->y / 2;
        $motionZ = $this->motion->z / 2;

        $motionX += $x * $f * $this->knockBackData->x;
        $motionY += $this->knockBackData->y;
        $motionZ += $z * $f * $this->knockBackData->x;

        if ($motionY > $this->knockBackData->y) {
            $motionY = $this->knockBackData->y;
        }

        if ($this->knockBackData->horizontalLimiterEnabled) {
            $motionX *= $this->knockBackData->horizontalLimiterKnockback;
            $motionZ *= $this->knockBackData->horizontalLimiterKnockback;
        }

        if ($this->knockBackData->verticalLimitEnabled && $this->knockBackData->activeVerticalLimit) {
            $this->knockBackData->activeVerticalLimit = false;
            $motionY *= $this->knockBackData->vericalLimitMultiplier;
        }

        $this->setMotion(new Vector3($motionX, $motionY, $motionZ));
    }

    public function attack(EntityDamageEvent $source): void {
        if ($this->knockBackData->isVanilla) {
            parent::attack($source);
            return;
        }

        if ($this->attackTime > 0) {
            $source->cancel();
            return;
        }

        if ($this->knockBackData->verticalLimitEnabled
            && $source instanceof EntityDamageByEntityEvent
            && abs($source->getDamager()->getPosition()->y - $this->location->y) > $this->knockBackData->verticalLimit
            && $this->inAirTicks > 30
        ) {
            $this->knockBackData->activeVerticalLimit = true;
        }

        parent::attack($source);
        if ($source->isCancelled()) {
            return;
        }
        $this->attackTime = $this->knockBackData->delay;
    }

    public function sendTranslatedMessage(string $key, array $args = [], bool $prefix = true): void {
        $this->sendMessage(($prefix ? Configuration::getSettings()['message-prefix'] . ' ' : '') . Translator::translate($key, $this, $args));
    }
    
    public function reset(GameMode $gameMode = GameMode::ADVENTURE): void {
        if (!$this->isConnected()) {
            return;
        }

        $this->setGamemode($gameMode);
        $this->setAllowFlight(false);
        $this->setFlying(false);

        $this->setMaxHealth(20);
        $this->setHealth($this->getMaxHealth());

        $hungerManager = $this->getHungerManager();
        $hungerManager->setFood($hungerManager->getMaxFood());
        $hungerManager->setSaturation(20.0);

        $this->getXpManager()->setXpAndProgress(0, 0.0);
        $this->getInventory()->clearAll();
        $this->getOffHandInventory()->clearAll();
        $this->getArmorInventory()->clearAll();
        $this->getCursorInventory()->clearAll();
        $this->getCraftingGrid()->clearAll();
        $this->getEffects()->clear();
        $this->extinguish();
    }

    public function getScoreboard(): ?Scoreboard {
        return $this->scoreboard;
    }

    public function setScoreboard(?Scoreboard $scoreboard): void {
        $this->scoreboard = $scoreboard;
    }
    
    public function getDuel(): ?Duel {
        return $this->duel;
    }

    public function setDuel(?Duel $duel): void {
        $this->duel = $duel;
    }
    
    public function doDeathAnimation(Location $killerLocation): void {
        (new PracticeDeadPlayer($location = $this->getLocation(), $killerLocation, $this->getSkin()))
            ->spawnToAll();
        (new PracticeLightningBolt($location))->spawnToAll();
    }
    
    public function getPlatformName(): string {
        return match (true) {
            $this->deviceOS === DeviceOS::ANDROID && $this->deviceModel === "" => "Linux",
            $this->deviceOS === DeviceOS::ANDROID => "Android",
            $this->deviceOS === DeviceOS::IOS => "iOS",
            $this->deviceOS === DeviceOS::OSX => "macOS",
            $this->deviceOS === DeviceOS::AMAZON => "Fire OS",
            $this->deviceOS === DeviceOS::GEAR_VR => "Gear VR",
            $this->deviceOS === DeviceOS::HOLOLENS => "Hololens",
            $this->deviceOS === DeviceOS::WINDOWS_10 => "Windows",
            $this->deviceOS === DeviceOS::WIN32 => "Windows 32",
            $this->deviceOS === DeviceOS::DEDICATED => "Dedicated",
            $this->deviceOS === DeviceOS::TVOS => "tvOS",
            $this->deviceOS === DeviceOS::PLAYSTATION => "PlayStation",
            $this->deviceOS === DeviceOS::NINTENDO => "Nintendo Switch",
            $this->deviceOS === DeviceOS::XBOX => "Xbox",
            $this->deviceOS === DeviceOS::WINDOWS_PHONE => "Windows Phone",
            default => "Unknown",
        };
    }

    public function getPlatformIcon(): string {
        return match ($this->getPlatformName()) {
            "Linux" => "",
            "Android" => "",
            "iOS", "tvOS" => "",
            "macOS" => "",
            "Fire OS" => "",
            "Gear VR", "Hololens" => "",
            "Windows", "Windows 32" => "",
            "PlayStation" => "",
            "Nintendo Switch" => "",
            "Xbox" => "",
            default => "?"
        };
    }
    
    public function getKills(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'kills',
            0
        );
    }

    public function getDeaths(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'deaths',
            0
        );
    }

    public function addKill(): void {
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'kills'
        );
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'killstreak'
        );
    }

    public function addDeath(): void {
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'deaths'
        );
        Reflex::getInstance()->getProvider()->setValue(
            $this,
            'statistics',
            'killstreak',
            0
        );
    }

    public function getKillstreak(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'killstreak',
            0
        );
    }
    
    public function addWin(): void {
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'wins'
        );
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'winstreak'
        );
    }

    public function addLoss(): void {
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'losses'
        );
        Reflex::getInstance()->getProvider()->setValue(
            $this,
            'statistics',
            'winstreak',
            0
        );
    }

    public function getWinstreak(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'winstreak',
            0
        );
    }
    
    public function getWins(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'wins',
            0
        );
    }

    public function getLosses(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'losses',
            0
        );
    }
    
    public function getRegistrationTime(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'registration',
            0
        );
    }

    public function getCoins(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'coins',
            0
        );
    }

    public function addCoins(int $amount): void {
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'coins',
            $amount
        );
    }

    public function removeCoins(int $amount): bool {
        $current = $this->getCoins();
        if ($current < $amount) {
            return false;
        }
        
        Reflex::getInstance()->getProvider()->setValue(
            $this,
            'statistics',
            'coins',
            $current - $amount
        );
        return true;
    }

    public function addExperience(int $amount): void {
        $oldLevel = $this->getLevel();
        
        Reflex::getInstance()->getProvider()->increaseValue(
            $this,
            'statistics',
            'experience',
            $amount
        );
        
        $this->updateLevel($oldLevel);
    }

    public function getExperience(): int {
        return Reflex::getInstance()->getProvider()->getValue(
            $this,
            'statistics',
            'experience',
            0
        );
    }

    public function getMaxExperience(): int {
        $currentLevel = $this->getLevel();
        return ExperienceUtils::getXpToReachLevel($currentLevel + 1);
    }

    public function getLevel(): int {
        $experience = $this->getExperience();
        return ExperienceUtils::getLevelFromXp($experience);
    }
    
    private function updateLevel(int $oldLevel): void {
        $newLevel = ExperienceUtils::getLevelFromXp($this->getExperience());
        
        if ($newLevel > $oldLevel) {
            $this->onLevelUp($oldLevel, $newLevel);
        }
    }
    
    private function onLevelUp(int $oldLevel, int $newLevel): void {
        $levelsGained = $newLevel - $oldLevel;
        $coinsReward = $levelsGained * 2;
        
        $this->addCoins($coinsReward);
        $this->sendTranslatedMessage("level.up", [
            $newLevel,
            $coinsReward,
            $oldLevel
        ], false);
        
        VanillaSounds::RANDOM_LEVELUP()->send($this);
    }

    public function getExperienceProgress(): float {
    $currentExp = $this->getExperience();
    $currentLevel = $this->getLevel();
    
    $expForCurrentLevel = ExperienceUtils::getXpToReachLevel($currentLevel);
    $expForNextLevel = ExperienceUtils::getXpToReachLevel($currentLevel + 1);
    
    $expInLevel = $currentExp - $expForCurrentLevel;
    $expNeeded = $expForNextLevel - $expForCurrentLevel;
    
    $progress = $expInLevel / $expNeeded;
    
    return round($progress, 1);
}

    public function setExperience(int $amount): void {
        Reflex::getInstance()->getProvider()->setValue(
            $this,
            'statistics',
            'experience',
            $amount
        );
        $this->updateLevel($this->getLevel());
    }
    
    public function setClientConsoleEnabled(bool $clientConsoleEnabled): void {
        $this->clientConsoleEnabled = $clientConsoleEnabled;
    }
    
    public function isClientConsoleEnabled(): bool {
        return $this->clientConsoleEnabled;
    }
}