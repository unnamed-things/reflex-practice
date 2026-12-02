<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build;

use reflex\data\KnockBackData;
use reflex\ffa\FFAManager;
use reflex\ffa\modes\build\block\BlockManager;
use reflex\ffa\modes\build\config\MapConfig;
use reflex\ffa\modes\build\config\SpawnConfig;
use reflex\ffa\modes\build\listener\GameListener;
use reflex\ffa\modes\build\overall\item\kit\KitManager;
use reflex\ffa\modes\build\overall\player\PlayerCache;
use reflex\ffa\modes\build\overall\utils\BuildUtils;
use reflex\ffa\modes\build\task\GameTask;
use reflex\ffa\modes\build\task\GarbageCollectorTask;
use reflex\ffa\modes\build\world\WorldManager;
use reflex\ffa\modes\FFAMode;
use reflex\Reflex;
use pocketmine\player\GameMode;
use reflex\player\PracticePlayer;
use pocketmine\utils\Config;
use pocketmine\world\Position;
use pocketmine\world\World;

final class BuildMode implements FFAMode
{
    /**
     * @var FFAManager
     */
    private FFAManager $ffaManager;

    /**
     * @var string
     */
    private string $arenaName = "ffa_build";

    public const int DAMAGE_LIFETIME = 15;

    private readonly WorldManager $worldManager;
    private readonly BlockManager $blockManager;
    private readonly KitManager $kitManager;
    private readonly BuildEventHandler $eventHandler;

    /** @var array<string, PlayerCache> */
    private array $players = [];
    /** @var array<string, true> */
    private array $inGame = [];

    public function __construct(private readonly Reflex $plugin, FFAManager $ffaManager)
    {
        $this->ffaManager = $ffaManager;

        $configPath = $this->plugin->getDataFolder() . "ffa/build/config.json";
        $config = new Config($configPath, Config::JSON);
        $data = $config->getAll();
        $this->worldManager = new WorldManager(new MapConfig(
            $data["world-name"],
            new SpawnConfig(
                ($spawnData = $data["spawn"])["x"],
                $spawnData["y"],
                $spawnData["z"],
                $spawnData["yaw"],
                $spawnData["pitch"],
                $spawnData["radius"],
                $spawnData["center-y"],
                $spawnData["arena-radius"]
            ),
            ($limitsData = $data["limits"])["max-y"],
            $limitsData["min-y"]
        ));

        $this->blockManager = new BlockManager($this, $this->worldManager->getWorld());
        $this->kitManager = new KitManager($this);
        $this->eventHandler = new BuildEventHandler($this);
        $this->ffaManager = $ffaManager;

        $this->plugin->getServer()->getPluginManager()->registerEvents(new GameListener($this), $this->plugin);
        $this->plugin->getScheduler()->scheduleRepeatingTask(new GameTask($this), GameTask::DELAY);
        $this->plugin->getScheduler()->scheduleRepeatingTask(new GarbageCollectorTask($this->worldManager), GarbageCollectorTask::DELAY);
    }

    public function getPlugin(): Reflex
    {
        return $this->plugin;
    }

    public function getFFAManager(): FFAManager
    {
        return $this->ffaManager;
    }

    public function getWorldManager(): WorldManager
    {
        return $this->worldManager;
    }

    public function getBlockManager(): BlockManager
    {
        return $this->blockManager;
    }

    public function getKitManager(): KitManager
    {
        return $this->kitManager;
    }

    public function getEventHandler(): BuildEventHandler
    {
        return $this->eventHandler;
    }

    public function getPlayers(): array
    {
        return $this->players;
    }

    public function has(PracticePlayer $player): bool
    {
        return isset($this->players[$player->getName()]);
    }

    public function joinArena(PracticePlayer $player): void
    {
        $this->ffaManager->getPlugin()->getLobbyManager()->removeFromLobby($player);
        $this->ffaManager->setPlayerSettings($player);

        $this->ffaManager->updateScoreboard($player);
        $this->toSpawn($player);
        $this->players[$player->getName()] = new PlayerCache($player, $this);
    }

    public function getCache(PracticePlayer $player): ?PlayerCache
    {
        return $this->players[$player->getName()] ?? null;
    }

    public function isInArena(PracticePlayer $player): bool
    {
        return isset($this->inGame[$player->getName()]);
    }

    public function setInGame(PracticePlayer $player, bool $value): void
    {
        if ($value) {
            $this->inGame[$player->getName()] = true;
        } else {
            unset($this->inGame[$player->getName()]);
        }
    }

    public function removeFromArena(PracticePlayer $player): void
    {
        unset($this->players[$player->getName()]);
    }

    public function isInSpawn(PracticePlayer|Position $position): bool
    {
        $position = $position instanceof PracticePlayer ? $position->getPosition() : $position;
        return $position->distance($this->worldManager->getSpawnLocation()) <= $this->worldManager->getSpawnRadius();
    }

    public function giveKit(PracticePlayer $player): void
    {
        if ($player->isConnected()) {
            BuildUtils::setPlayerSettings($player, GameMode::SURVIVAL);
            $this->kitManager->give($player);
        }
    }

    public function toSpawn(PracticePlayer $player, bool $resetData = true): void
    {
        if ($resetData) {
            $this->setInGame($player, false);
            if (($cache = $this->getCache($player)) !== null) {
                $cache->resetKillStreak();
                $cache->setLastDamager(null);
                $cache->resetLastDamageTimer();
            }
        }
        $player->teleport($this->worldManager->getSpawnLocation());
        BuildUtils::setPlayerSettings($player, GameMode::ADVENTURE);
        BuildUtils::givePlayerItems($player);
    }

    public function announceKillStreak(PlayerCache $killer): void
    {
        foreach ($this->players as $playerCache) {
            if ($this->isInArena($killer->getPlayer()) || $this->isInSpawn($killer->getPlayer())) {
                $player = $playerCache->getPlayer();
                $player->sendTranslatedMessage('ffa.build.killstreak', [$killer->getKillstreak(), $player->getName()], false);
            }
        }
    }

    public function update(): void
    {
        foreach ($this->players as $playerCache) {
            $player = $playerCache->getPlayer();
            if ($player->isConnected()) {
                $this->ffaManager->updateScoreboard($player);
            }
        }
        $this->blockManager->update();
    }

    public function teleportToArena(PracticePlayer $player): void
    {
        if (!($this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName))) {
            $this->ffaManager->getPlugin()->getServer()->getWorldManager()->loadWorld($this->arenaName);
            $arena = $this->ffaManager->getPlugin()->getServer()->getWorldManager()->getWorldByName($this->arenaName);
            $arena->setTime(0);
            $arena->stopTime();
        }
        $this->joinArena($player);
    }

    public function getOnlinePlayers(): int
    {
        return count($this->getPlayers());
    }

    public function getArenaY(): int
    {
        return 150;
    }

    public function removeFromArenaByName(string $nickname): void
    {
        if (isset($this->players[$nickname])) {
            unset($this->players[$nickname]);
        }
    }

    public function getArena(): World
    {
        return $this->getWorldManager()->getWorld();
    }

    public function getKnockBackData(): KnockBackData
    {
        return new KnockBackData();
    }

    public function close(): void
    {
        foreach ($this->players as $playerCache) {
            $playerCache->setLastDamager(null);
        }
        $this->blockManager->reset();
    }
}