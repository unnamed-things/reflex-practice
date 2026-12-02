<?php

declare(strict_types=1);

namespace reflex\duels\modes;

use reflex\duels\DuelsEventHandler;
use reflex\duels\DuelsManager;
use reflex\duels\DuelsOpponentManager;
use reflex\duels\DuelsPlayersHolder;
use reflex\duels\DuelsSpawnManager;
use reflex\duels\DuelsWorldManager;
use reflex\duels\kit\types\DuelKit;
use reflex\duels\configuration\DuelMapConfiguration;
use reflex\duels\state\DuelState;
use reflex\duels\state\DuelStateWaiting;
use reflex\data\KnockBackData;
use reflex\player\PracticePlayer;

abstract class Duel
{
    protected int $id;
    protected bool $ranked;
    protected DuelMode $mode;
    protected DuelKit $kit;
    protected DuelMapConfiguration $configuration;
    protected DuelsPlayersHolder $playersHolder;
    protected DuelState $state;
    protected DuelsManager $manager;
    protected DuelsWorldManager $worldManager;
    protected DuelsSpawnManager $spawnManager;
    protected DuelsEventHandler $eventHandler;
    protected DuelsOpponentManager $opponentManager;
    protected KnockBackData $knockBackData;

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setRanked(bool $ranked): void
    {
        $this->ranked = $ranked;
    }

    public function isRanked(): bool
    {
        return $this->ranked;
    }

    public function getMode(): DuelMode
    {
        return $this->mode;
    }

    public function setKit(DuelKit $kit): void
    {
        $this->kit = $kit;
    }

    public function getKit(): DuelKit
    {
        return $this->kit;
    }

    public function setConfiguration(DuelMapConfiguration $configuration): void
    {
        $this->configuration = $configuration;
    }

    public function getConfiguration(): DuelMapConfiguration
    {
        return $this->configuration;
    }

    public function setPlayersHolder(DuelsPlayersHolder $playersHolder): void
    {
        $this->playersHolder = $playersHolder;
    }

    public function getPlayersHolder(): DuelsPlayersHolder
    {
        return $this->playersHolder;
    }

    public function setState(DuelState $state): void
    {
        $this->state = $state;
    }

    public function getState(): DuelState
    {
        return $this->state;
    }

    public function setManager(DuelsManager $manager): void
    {
        $this->manager = $manager;
    }

    public function getManager(): DuelsManager
    {
        return $this->manager;
    }

    public function setWorldManager(DuelsWorldManager $worldManager): void
    {
        $this->worldManager = $worldManager;
    }

    public function getWorldManager(): DuelsWorldManager
    {
        return $this->worldManager;
    }

    public function setSpawnManager(DuelsSpawnManager $spawnManager): void
    {
        $this->spawnManager = $spawnManager;
    }

    public function getSpawnManager(): DuelsSpawnManager
    {
        return $this->spawnManager;
    }

    public function getEventHandler(): DuelsEventHandler
    {
        return $this->eventHandler;
    }

    public function setOpponentManager(DuelsOpponentManager $opponentManager): void
    {
        $this->opponentManager = $opponentManager;
    }

    public function getOpponentManager(): DuelsOpponentManager
    {
        return $this->opponentManager;
    }
    
    public function setKnockBackData(KnockBackData $knockBackData): void
    {
        $this->knockBackData = $knockBackData;
    }

    public function getKnockBackData(): KnockBackData
    {
        return $this->knockBackData;
    }

    public function isBlockPlacingAllowed(): bool
    {
        return false;
    }

    public function isNoClientPredictionsOnStart(): bool
    {
        return true;
    }

    public function isDamageDisabled(): bool
    {
        return false;
    }

    final public function close(): void
    {
        $plugin = $this->manager->getPlugin();
        $lobbyManager = $plugin->getLobbyManager();
        $world = $this->worldManager->getWorld();
        foreach ($this->playersHolder->getPlayers() as $player) {
            $this->playersHolder->removePlayer($player);
        }
        foreach ($this->worldManager->getWorld()->getPlayers() as $player) {
            if ($player instanceof PracticePlayer) {
                    //TODO: if player is spectator teleport to hub
                    $lobbyManager->setPlayerSettings($player);
                    $lobbyManager->sendMenuItems($player);
                    $lobbyManager->updateScoreboard($player);
            }
        }
        foreach ($world->getEntities() as $entity) {
            $entity->close();
        }
        $this->worldManager->close();
    }

    final public function init(): void
    {
        $this->eventHandler = new DuelsEventHandler($this);
        $this->state = new DuelStateWaiting($this);
        $this->setup();
    }

    abstract public function setup(): void;
}