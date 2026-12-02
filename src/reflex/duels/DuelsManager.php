<?php

declare(strict_types=1);

namespace reflex\duels;

use reflex\duels\invite\DuelsInviteManager;
use reflex\duels\menu\DuelsMenuManager;
use reflex\duels\modes\Duel;
use reflex\duels\modes\DuelMode;
use reflex\duels\queue\DuelQueue;
use reflex\duels\listener\DuelsListener;
use reflex\duels\task\DuelsTask;
use reflex\duels\task\world\WorldCopyAsyncTask;
use reflex\duels\task\world\WorldDeleteAsyncTask;
use reflex\duels\command\DuelCommand;
use reflex\duels\promise\DuelCreationPromise;
use reflex\duels\utils\DuelsUtils;
use reflex\player\PracticePlayer;
use reflex\Reflex;
use pocketmine\entity\Location;
use pocketmine\player\GameMode;
use pocketmine\utils\Filesystem;
use Symfony\Component\Filesystem\Path;

final class DuelsManager
{
    private const string DUEL_WORLD_NAME = "duel_";

    private static int $id = 0;

    private readonly DuelsInviteManager $inviteManager;
    private readonly DuelsMenuManager $menuManager;
    private readonly DuelsPool $pool;
    private readonly DuelQueue $queue;

    /** @var array<int, Duel> */
    private array $duels = [];

    public function __construct(private readonly Reflex $plugin)
    {
        $this->inviteManager = new DuelsInviteManager();
        $this->menuManager = new DuelsMenuManager($this);
        $this->pool = new DuelsPool(Path::join($this->plugin->getDataFolder(), "duels"));
        $this->queue = new DuelQueue($this);

        $this->plugin->getServer()->getPluginManager()->registerEvents(new DuelsListener($this), $this->plugin);
        $this->plugin->getScheduler()->scheduleRepeatingTask(new DuelsTask($this), 20);
        $this->plugin->getCommandManager()->loadCommand(new DuelCommand($this));
    }

    public function getPlugin(): Reflex
    {
        return $this->plugin;
    }

    public function getInviteManager(): DuelsInviteManager
    {
        return $this->inviteManager;
    }

    public function getMenuManager(): DuelsMenuManager
    {
        return $this->menuManager;
    }

    public function getPool(): DuelsPool
    {
        return $this->pool;
    }

    public function getQueue(): DuelQueue
    {
        return $this->queue;
    }

    /** @return array<int, Duel> */
    public function getDuels(): array
    {
        return $this->duels;
    }

    public function create(DuelMode $mode, bool $ranked = false, PracticePlayer ...$players): DuelCreationPromise
    {
        $configuration = $this->pool->getRandomConfiguration($mode);
        $server = $this->plugin->getServer();
        $folderName = self::DUEL_WORLD_NAME . $id = self::nextId();

        foreach ($players as $player) {
            $player->reset();
        }

        $promise = new DuelCreationPromise();

        $server->getAsyncPool()->submitTask(new WorldCopyAsyncTask(
            $configuration->getMapLocation(),
            Path::join($server->getDataPath(), "worlds", $folderName),
            function () use ($players, $configuration, $mode, $folderName, $id, $ranked, $promise): void {
                $duel = $mode->newDuel();
                $duel->setId($id);
                $duel->setRanked($ranked);
                $duel->setManager($this);
                $duel->setConfiguration($configuration);
                $duel->setWorldManager($worldManager = new DuelsWorldManager($folderName));
                $duel->setSpawnManager(new DuelsSpawnManager(array_map(
                    fn(array $spawn) => new Location(
                        $spawn["x"],
                        $spawn["y"],
                        $spawn["z"],
                        $worldManager->getWorld(),
                        $spawn["yaw"],
                        $spawn["pitch"]
                    ),
                    $configuration->getSpawns()
                )));
                $duel->setPlayersHolder(new DuelsPlayersHolder(
                    fn(PracticePlayer $player) => $this->onPlayerJoinDuel($duel, $player),
                    fn(PracticePlayer $player) => $this->onPlayerLeaveDuel($duel, $player)
                ));
                $duel->init();

                $playerManager = $duel->getPlayersHolder();
                foreach ($players as $player) {
                    $playerManager->addPlayer($player);
                }

                $duel->setOpponentManager(new DuelsOpponentManager($duel));

                foreach ($players as $player) {
                    $player->sendTranslatedMessage(
                        'duel.starting',
                        [$mode->getDisplayName() . " " . ($ranked ? "Ranked" : "Unranked"),
                        $duel->getOpponentManager()->getOpponent($player)?->getName() ?? "..."],
                        false
                    );
                }

                $duel->getState()->setActive();
                $this->duels[$id] = $duel;

                $promise->resolve($duel);
            }
        ));

        return $promise;
    }

    private function onPlayerJoinDuel(Duel $duel, PracticePlayer $player): void
    {
        $this->plugin->getLobbyManager()->removeFromLobby($player);
        $player->setDuel($duel);
        $player->setKnockBackData($duel->getKnockBackData());
        $player->reset($duel->isBlockPlacingAllowed() ? GameMode::SURVIVAL : GameMode::ADVENTURE);

        if ($duel->isNoClientPredictionsOnStart()) {
            $player->setNoClientPredictions();
        } else {
            $duel->getKit()->give($player);
        }

        $spawn = $duel->getSpawnManager()->select($player);
        $player->teleport($spawn, $spawn->yaw, $spawn->pitch);
    }

    private function onPlayerLeaveDuel(Duel $duel, PracticePlayer $player): void
    {
        $duel->getEventHandler()->onPlayerQuit($player);

        if ($duel->isNoClientPredictionsOnStart()) {
            $player->setNoClientPredictions(false);
        }

        $lobbyManager = $this->plugin->getLobbyManager();
        $lobbyManager->setPlayerSettings($player);
        $lobbyManager->sendMenuItems($player);
        $lobbyManager->updateScoreboard($player);
    }

    public function closeDuel(Duel $duel, bool $force = false): void
    {
        $id = $duel->getId();
        if (!isset($this->duels[$id])) return;

        $path = Path::join($this->plugin->getServer()->getDataPath(), DuelsUtils::WORLDS_FOLDER, $duel->getWorldManager()->getFolderName());

        $duel->close();
        unset($this->duels[$id]);

        if ($force) {
            Filesystem::recursiveUnlink($path);
        } else {
            $this->plugin->getServer()->getAsyncPool()->submitTask(new WorldDeleteAsyncTask($path));
        }
    }

    public function close(): void
    {
        foreach ($this->duels as $duel) {
            $this->closeDuel($duel, true);
        }
    }

    public function getPlayingCount(?DuelMode $mode = null, ?bool $ranked = null): int
    {
        return array_sum(array_map(
            fn(Duel $duel) => ($mode !== null && $duel->getMode() !== $mode) || ($ranked !== null && $duel->isRanked() !== $ranked)
                ? 0
                : count($duel->getPlayersHolder()->getPlayers()),
            $this->duels
        ));
    }

    public static function nextId(): int
    {
        return self::$id++;
    }
}