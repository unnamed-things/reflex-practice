<?php

declare(strict_types=1);

namespace reflex\ffa;

use jojoe77777\FormAPI\SimpleForm;
use pocketmine\math\Vector3;
use pocketmine\player\GameMode;
use pocketmine\player\Player;
use pocketmine\world\Position;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use reflex\ffa\command\RekitCommand;
use reflex\ffa\listener\FFAListener;
use reflex\ffa\modes\build\BuildMode;
use reflex\ffa\modes\NoDebuffMode;
use reflex\ffa\modes\MaceMode;
use reflex\ffa\modes\GAppleMode;
use reflex\ffa\modes\MidFightMode;
use reflex\ffa\modes\ResistanceMode;
use reflex\ffa\task\FFARespawnTask;
use reflex\ffa\task\FFATask;
use reflex\player\PracticePlayer;
use reflex\Reflex;
use reflex\configuration\Configuration;
use reflex\scoreboard\Scoreboard;
use reflex\scoreboard\ScoreboardType;
use reflex\settings\SettingsManager;
use reflex\util\Translator;

final class FFAManager
{

    public const int COMBAT_TIME = 15;
    public const int RESPAWN_DELAY = 3;

    private NoDebuffMode $noDebuffManager;
    private MaceMode $maceManager;
    private GAppleMode $gappleManager;
    private MidFightMode $midFightManager;
    private ResistanceMode $resistanceManager;
    private BuildMode $buildManager;

    private array $combat = [];
    private array $combatTime = [];
    private array $respawnDelay = [];

    private function registerManagers(): void
    {
        $this->noDebuffManager = new NoDebuffMode($this);
        $this->maceManager = new MaceMode($this);
        $this->gappleManager = new GAppleMode($this);
        $this->midFightManager = new MidFightMode($this);
        $this->resistanceManager = new ResistanceMode($this);
        $this->buildManager = new BuildMode($this->plugin, $this);
    }

	public function __construct(private readonly Reflex $plugin)
	{
		$this->registerManagers();

		$plugin->getServer()->getPluginManager()->registerEvents(
			new FFAListener($this),
			$plugin
		);

		$plugin->getScheduler()->scheduleRepeatingTask(
			new FFATask($this),
			20
		);

		$plugin->getScheduler()->scheduleRepeatingTask(
			new FFARespawnTask($this),
			20
		);

		$plugin->getCommandManager()->loadCommand(new RekitCommand($this));
	}

    public function getNoDebuffManager(): NoDebuffMode
    {
        return $this->noDebuffManager;
    }
    
    public function getMaceManager(): MaceMode
    {
        return $this->maceManager;
    }
    
    public function getGAppleManager(): GAppleMode
    {
        return $this->gappleManager;
    }
    
    public function getMidFightManager(): MidFightMode
    {
        return $this->midFightManager;
    }

    public function getResistanceManager(): ResistanceMode
    {
        return $this->resistanceManager;
    }

    public function getBuildManager(): BuildMode
    {
        return $this->buildManager;
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function toSpawn(PracticePlayer $player): void
    {
        if (!($player->isConnected())) {
            return;
        }

        $player->reset();
        $this->removeFromFFA($player);
    }

    /**
     * @param PracticePlayer $player
     * @param Position $position
     * @return void
     */
    public function setSpectator(PracticePlayer $player, Position $position): void
    {
        if (!($player->isConnected())) {
            return;
        }

        $player->reset(GameMode::SPECTATOR());

        $player->teleport(new Vector3($position->getX(), $position->getY() + 3, $position->getZ()));

        $this->setRespawnDelay($player);
    }

    /**
     * @param PracticePlayer $player
     * @param PracticePlayer $enemy
     * @return void
     */
    public function updateCombatTime(PracticePlayer $player, PracticePlayer $enemy): void
    {
        $this->combatTime[$player->getName()] = self::COMBAT_TIME;
        $this->combatTime[$enemy->getName()] = self::COMBAT_TIME;
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function decreaseCombatTime(PracticePlayer $player): void
    {
        $this->combatTime[$player->getName()]--;
    }

    /**
     * @param PracticePlayer $player
     * @param PracticePlayer $enemy
     * @return void
     */
    public function setCombatStatus(PracticePlayer $player, PracticePlayer $enemy): void
    {
        $this->combat[$player->getName()] = $enemy->getName();
        $this->combat[$enemy->getName()] = $player->getName();

        $this->updateCombatTime($player, $enemy);

        $this->updateScoreboard($player);
        $this->updateScoreboard($enemy);
    }

    /**
     * @param PracticePlayer $player
     * @return bool
     */
    public function isInCombat(PracticePlayer $player): bool
    {
        return isset($this->combat[$player->getName()]);
    }
    
    public function canAttack(PracticePlayer $attacker, PracticePlayer $target): bool
    {
        if ($this->isInCombat($attacker)) {
            return $this->getEnemyName($attacker) === $target->getName();
        }
        
        return !$this->isInCombat($attacker) && !$this->isInCombat($target);
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function removeCombatStatus(PracticePlayer $player): void
    {
        if (isset($this->combat[$player->getName()])) {
            unset($this->combat[$player->getName()]);
        }

        if (isset($this->combatTime[$player->getName()])) {
            unset($this->combatTime[$player->getName()]);
        }

        $this->updateScoreboard($player);

        //TODO: when add spectator system remove reach here
    }

    /**
     * @param string $nickname
     * @return void
     */
    public function removeCombatStatusByName(string $nickname): void
    {
        if (isset($this->combat[$nickname])) {
            unset($this->combat[$nickname]);
        }

        if (isset($this->combatTime[$nickname])) {
            unset($this->combatTime[$nickname]);
        }
    }

    /**
     * @param PracticePlayer $player
     * @return string
     */
    public function getEnemyName(PracticePlayer $player): string
    {
        return $this->combat[$player->getName()] ?? "";
    }

    /**
     * @param PracticePlayer $player
     * @return Player|null
     */
    public function getEnemy(PracticePlayer $player): ?Player
    {
        $enemyName = $this->getEnemyName($player);
        foreach ($this->plugin->getServer()->getOnlinePlayers() as $onlinePlayer) {
            if ($onlinePlayer->getName() === $enemyName) {
                return $onlinePlayer;
            }
        }
        return null;
    }

    /**
     * @param PracticePlayer $player
     * @return int
     */
    public function getEnemyPing(PracticePlayer $player): int
    {
        if ($this->isInCombat($player)) {
            $enemy = $this->plugin->getServer()->getPlayerExact($this->combat[$player->getName()]);
            if (!($enemy)) {
                $this->removeCombatStatus($player);
                return 0;
            } elseif (!($enemy->isConnected())) {
                return 0;
            } else {
                return $enemy->getNetworkSession()->getPing() === null ? 0 : $enemy->getNetworkSession()->getPing();
            }
        } else {
            return 0;
        }
    }

    /**
     * @param PracticePlayer $player
     * @return int
     */
    public function getCombatTime(PracticePlayer $player): int
    {
        return $this->isInCombat($player) ? $this->combatTime[$player->getName()] : 0;
    }

    /**
     * @param PracticePlayer $player
     * @return bool
     */
	public function isInFFA(PracticePlayer $player): bool
	{
		return $this->getNoDebuffManager()->isInArena($player) || $this->getMaceManager()->isInArena($player) || $this->getGAppleManager()->isInArena($player) || $this->getMidFightManager()->isInArena($player) || $this->getResistanceManager()->isInArena($player) || $this->getBuildManager()->isInArena($player) || $this->getBuildManager()->isInSpawn($player);
	}

    /**
     * @param PracticePlayer $player
     * @return bool
     */
    public function hasRespawnDelay(PracticePlayer $player): bool
    {
        return isset($this->respawnDelay[$player->getName()]);
    }

    /**
     * @param PracticePlayer $player
     * @return int
     */
    public function getRespawnDelay(PracticePlayer $player): int
    {
        return $this->respawnDelay[$player->getName()];
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function setRespawnDelay(PracticePlayer $player): void
    {
        $this->respawnDelay[$player->getName()] = self::RESPAWN_DELAY;
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function decreaseRespawnDelay(PracticePlayer $player): void
    {
        if (isset($this->respawnDelay[$player->getName()])) {
            $this->respawnDelay[$player->getName()]--;
        }
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function removeRespawnDelay(PracticePlayer $player): void
    {
        if (isset($this->respawnDelay[$player->getName()])) {
            unset($this->respawnDelay[$player->getName()]);
        }
    }

    /**
     * @param PracticePlayer $player
     * @param PracticePlayer $target
     * @return void
     */
    public function hidePlayer(PracticePlayer $player, PracticePlayer $target): void
    {
        if ($this->isInCombat($player)) {
            if (SettingsManager::isEnabled($player, 'hide_non_opponents')) {
                if ($target->getName() === $player->getName() || $target->getName() === $this->getEnemyName($player)) {
                    return;
                }
                $player->hidePlayer($target);
            }
        }
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function hidePlayers(PracticePlayer $player): void
    {
        if ($this->isInCombat($player)) {
            if (SettingsManager::isEnabled($player, 'hide_non_opponents')) {
                foreach ($this->plugin->getServer()->getOnlinePlayers() as $onlinePlayer) {
                    if ($onlinePlayer->getName() === $player->getName() || $onlinePlayer->getName() === $this->getEnemyName($player)) {
                        continue;
                    }
                    $player->hidePlayer($onlinePlayer);
                }
            }
        }
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function showPlayers(PracticePlayer $player): void
    {
        if ($this->isInCombat($player)) {
            if (SettingsManager::isEnabled($player, 'hide_non_opponents')) {
                foreach ($this->plugin->getServer()->getOnlinePlayers() as $onlinePlayer) {
                    if ($onlinePlayer->getName() === $player->getName() || $onlinePlayer->getName() === $this->getEnemyName($player)) {
                        continue;
                    }
                    $player->showPlayer($onlinePlayer);
                }
            }
        }
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function removeFromFFA(PracticePlayer $player): void
    {
        if ($this->getNoDebuffManager()->isInArena($player)) {
            $this->getNoDebuffManager()->removeFromArena($player);
        } elseif ($this->getMaceManager()->isInArena($player)) {
            $this->getMaceManager()->removeFromArena($player);
        } elseif ($this->getGAppleManager()->isInArena($player)) {
            $this->getGAppleManager()->removeFromArena($player);
        } elseif ($this->getMidFightManager()->isInArena($player)) {
            $this->getMidFightManager()->removeFromArena($player);
        } elseif ($this->getResistanceManager()->isInArena($player)) {
            $this->getResistanceManager()->removeFromArena($player);
        } elseif ($this->getBuildManager()->isInSpawn($player) || $this->getBuildManager()->isInArena($player)) {
            $this->getBuildManager()->removeFromArena($player);
        }

        if ($this->isInCombat($player)) {
            $this->removeCombatStatus($player);
            $this->showPlayers($player);
        }

        $lobbyManager = $this->plugin->getLobbyManager();
        $lobbyManager->setPlayerSettings($player);
        $lobbyManager->sendMenuItems($player);
        $lobbyManager->updateScoreboard($player);
    }
    
    /**
     * @param PracticePlayer $dead
     * @param PracticePlayer $killer
     * @return void
     */
    public function processKill(PracticePlayer $dead, PracticePlayer $killer): void
    {
        $noDebuffManager = $this->getNoDebuffManager();
        $maceManager = $this->getMaceManager();
        $gappleManager = $this->getGAppleManager();
        $midFightManager = $this->getMidFightManager();
        $resistanceManager = $this->getResistanceManager();
        $buildManager = $this->getBuildManager();

        $statisticsFlag = true;

        if ($noDebuffManager->isInArena($dead) && $noDebuffManager->isInArena($killer)) {
            foreach ($noDebuffManager->getPlayers() as $arenaPlayerName => $_) {
                if (!($arenaPlayer = $this->plugin->getServer()->getPlayerExact($arenaPlayerName))) {
                    return;
                }
                if (!($arenaPlayer instanceof PracticePlayer)) {
                    return;
                }

                $arenaPlayer->sendTranslatedMessage(
                    'ffa.kill.nodebuff',
                    [$dead->getName(), $noDebuffManager->countPotions($dead), $killer->getName(), $noDebuffManager->countPotions($killer)],
                    false
                );
            }

            $killer->reset();
            $noDebuffManager->giveKit($killer);
        }
        
        if ($gappleManager->isInArena($dead) && $gappleManager->isInArena($killer)) {
            foreach ($gappleManager->getPlayers() as $arenaPlayerName => $_) {
                if (!($arenaPlayer = $this->plugin->getServer()->getPlayerExact($arenaPlayerName))) {
                    return;
                }
                if (!($arenaPlayer instanceof PracticePlayer)) {
                    return;
                }

                $arenaPlayer->sendTranslatedMessage(
                    'ffa.kill.gapple',
                    [$dead->getName(), $gappleManager->countGapples($dead), $killer->getName(), $gappleManager->countGapples($killer)],
                    false
                );
            }

            $killer->reset();
            $gappleManager->giveKit($killer);
        }
        
        if ($midFightManager->isInArena($dead) && $midFightManager->isInArena($killer)) {
            foreach ($midFightManager->getPlayers() as $arenaPlayerName => $_) {
                if (!($arenaPlayer = $this->plugin->getServer()->getPlayerExact($arenaPlayerName))) {
                    return;
                }
                if (!($arenaPlayer instanceof PracticePlayer)) {
                    return;
                }

                $arenaPlayer->sendTranslatedMessage(
                    'ffa.kill.midfight',
                    [$dead->getName(), $killer->getName()],
                    false
                );
            }

            $killer->reset();
            $midFightManager->giveKit($killer);
        }

        if ($maceManager->isInArena($dead) && $maceManager->isInArena($killer)) {
            foreach ($maceManager->getPlayers() as $arenaPlayerName => $_) {
                if (!($arenaPlayer = $this->plugin->getServer()->getPlayerExact($arenaPlayerName))) {
                    return;
                }
                if (!($arenaPlayer instanceof PracticePlayer)) {
                    return;
                }

                $arenaPlayer->sendTranslatedMessage(
                    'ffa.kill.mace',
                    [$dead->getName(), $killer->getName()],
                    false
                );
            }

            $killer->reset();
            $maceManager->giveKit($killer);
        }

        if ($resistanceManager->isInArena($dead) && $resistanceManager->isInArena($killer)) {
            foreach ($resistanceManager->getPlayers() as $arenaPlayerName => $_) {
                if (!($arenaPlayer = $this->plugin->getServer()->getPlayerExact($arenaPlayerName))) {
                    return;
                }
                if (!($arenaPlayer instanceof PracticePlayer)) {
                    return;
                }

                $arenaPlayer->sendTranslatedMessage(
                    'ffa.kill.resistance',
                    [$dead->getName(), $killer->getName()],
                    false
                );
            }

            $killer->reset();
            $resistanceManager->giveKit($killer);
        }

        if ($buildManager->isInArena($dead) && $buildManager->isInArena($killer)) {
            foreach ($buildManager->getPlayers() as $arenaPlayerName => $_) {
                if (!($arenaPlayer = $this->plugin->getServer()->getPlayerExact($arenaPlayerName))) {
                    return;
                }
                if (!($arenaPlayer instanceof PracticePlayer)) {
                    return;
                }

                $buildManager->getEventHandler()->onPlayerKillPlayer($killer, $dead);
            }
        }

        if ($statisticsFlag) {
            $killer->addKill();
            $killer->addExperience(mt_rand(15, 20));
            $dead->addDeath();
        }
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function reKit(PracticePlayer $player): void
    {
        if ($this->getNoDebuffManager()->isInArena($player)) {
            if ($this->plugin->getCooldownManager()->getCooldown($player) !== null) {
                $this->plugin->getCooldownManager()->removeCooldown($player);
            }
            $player->reset();
            $this->getNoDebuffManager()->giveKit($player);
        } elseif ($this->getMaceManager()->isInArena($player)) {
            $player->reset();
            $this->getMaceManager()->giveKit($player);
        } elseif ($this->getGAppleManager()->isInArena($player)) {
            $player->reset();
            $this->getGAppleManager()->giveKit($player);
        } elseif ($this->getMidFightManager()->isInArena($player)) {
            $player->reset();
            $this->getMidFightManager()->giveKit($player);
        } elseif ($this->getResistanceManager()->isInArena($player)) {
            $player->reset();
            $this->getResistanceManager()->giveKit($player);
        } elseif ($this->getBuildManager()->isInArena($player)) {
            $player->reset();
            $this->getBuildManager()->giveKit($player);
        }
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function joinArenaAgain(PracticePlayer $player): void
    {
        $player->reset();

        if ($this->isInCombat($player)) {
            $this->removeCombatStatus($player);
            $this->showPlayers($player);
        }

        if ($this->getNoDebuffManager()->isInArena($player)) {
            $this->getNoDebuffManager()->removeFromArena($player);
            $this->getNoDebuffManager()->joinArena($player);
        } elseif ($this->getMaceManager()->isInArena($player)) {
            $this->getMaceManager()->removeFromArena($player);
            $this->getMaceManager()->joinArena($player);
        } elseif ($this->getGAppleManager()->isInArena($player)) {
            $this->getGAppleManager()->removeFromArena($player);
            $this->getGAppleManager()->joinArena($player);
        } elseif ($this->getMidFightManager()->isInArena($player)) {
            $this->getMidFightManager()->removeFromArena($player);
            $this->getMidFightManager()->joinArena($player);
        } elseif ($this->getResistanceManager()->isInArena($player)) {
            $this->getResistanceManager()->removeFromArena($player);
            $this->getResistanceManager()->joinArena($player);
        } elseif ($this->getBuildManager()->isInArena($player)) {
            $this->getBuildManager()->removeFromArena($player);
            $this->getBuildManager()->joinArena($player);
        }
    }

    /**
     * @param PracticePlayer $player
     * @return ?Position
     */
    public function getArenaPosition(PracticePlayer $player): ?Position
    {
        if ($this->getNoDebuffManager()->isInArena($player)) {
            return $this->getNoDebuffManager()->getArena()->getSpawnLocation();
        } elseif ($this->getMaceManager()->isInArena($player)) {
            return $this->getMaceManager()->getArena()->getSpawnLocation();
        } elseif ($this->getGAppleManager()->isInArena($player)) {
            return $this->getGAppleManager()->getArena()->getSpawnLocation();
        } elseif ($this->getMidFightManager()->isInArena($player)) {
            return $this->getMidFightManager()->getArena()->getSpawnLocation();
        } elseif ($this->getResistanceManager()->isInArena($player)) {
            return $this->getResistanceManager()->getArena()->getSpawnLocation();
        } elseif ($this->getBuildManager()->isInArena($player)) {
            return $this->getBuildManager()->getArena()->getSpawnLocation();
        }
        return null;
    }

    /**
     * @param PracticePlayer $player
     * @return string
     */
    public function getPlayerFFAMode(PracticePlayer $player): string
    {
        if ($this->getNoDebuffManager()->isInArena($player)) {
            return "§cNoDebuff";
        } elseif ($this->getMaceManager()->isInArena($player)) {
            return "§dMace";
        } elseif ($this->getGAppleManager()->isInArena($player)) {
            return "§eGApple";
        } elseif ($this->getMidFightManager()->isInArena($player)) {
            return "§6MidFight";
        } elseif ($this->getResistanceManager()->isInArena($player)) {
            return "§3Resistance";
        } elseif ($this->getBuildManager()->isInArena($player) || $this->getBuildManager()->isInSpawn($player)) {
            return "§gBuild";
        } else {
            return "§8None";
        }
    }

    /**
     * @param PracticePlayer $player
     * @return int
     */
    public function getPlayerFFAOnline(PracticePlayer $player): int
    {
        if ($this->getNoDebuffManager()->isInArena($player)) {
            return $this->getNoDebuffManager()->getOnlinePlayers();
        } elseif ($this->getMaceManager()->isInArena($player)) {
            return $this->getMaceManager()->getOnlinePlayers();
        } elseif ($this->getGAppleManager()->isInArena($player)) {
            return $this->getGAppleManager()->getOnlinePlayers();
        } elseif ($this->getMidFightManager()->isInArena($player)) {
            return $this->getMidFightManager()->getOnlinePlayers();
        } elseif ($this->getResistanceManager()->isInArena($player)) {
            return $this->getResistanceManager()->getOnlinePlayers();
        } elseif ($this->getBuildManager()->isInArena($player) || $this->getBuildManager()->isInSpawn($player)) {
            return $this->getBuildManager()->getOnlinePlayers();
        } else {
            return 0;
        }
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function updateScoreboard(PracticePlayer $player): void
    {
        if (!SettingsManager::isEnabled($player, "scoreboard")) {
            return;
        }
        
        if (!$this->isInFFA($player)) {
            return;
        }
        
        $title = Translator::translate("ffa.scoreboard.title", $player);
        
        if ($this->isInCombat($player)) {
            $lines = [
                1 => Translator::translate("ffa.scoreboard.combat.line1", $player),
                2 => Translator::translate("ffa.scoreboard.combat.line2", $player, [$this->getPlayerFFAMode($player)]),
                3 => Translator::translate("ffa.scoreboard.combat.line3", $player, [$this->getPlayerFFAOnline($player)]),
                4 => Translator::translate("ffa.scoreboard.combat.line4", $player),
                5 => Translator::translate("ffa.scoreboard.combat.line5", $player, [$this->getEnemyPing($player)]),
                6 => Translator::translate("ffa.scoreboard.combat.line6", $player, [$player->getNetworkSession()->getPing()]),
                7 => Translator::translate("ffa.scoreboard.combat.line7", $player),
                8 => Translator::translate("ffa.scoreboard.combat.line8", $player, [$this->getCombatTime($player)]),
                9 => Translator::translate("ffa.scoreboard.combat.line9", $player),
                10 => Translator::translate("ffa.scoreboard.combat.line10", $player),
                11 => Translator::translate("ffa.scoreboard.combat.line11", $player)
            ];
        } else {
            $lines = [
                1 => Translator::translate("ffa.scoreboard.line1", $player),
                2 => Translator::translate("ffa.scoreboard.line2", $player, [$this->getPlayerFFAMode($player)]),
                3 => Translator::translate("ffa.scoreboard.line3", $player, [$this->getPlayerFFAOnline($player)]),
                4 => Translator::translate("ffa.scoreboard.line4", $player),
                5 => Translator::translate("ffa.scoreboard.line5", $player, [$player->getKills()]),
                6 => Translator::translate("ffa.scoreboard.line6", $player, [$player->getDeaths()]),
                7 => Translator::translate("ffa.scoreboard.line7", $player, [$player->getKillstreak()]),
                8 => Translator::translate("ffa.scoreboard.line8", $player),
                9 => Translator::translate("ffa.scoreboard.line9", $player),
                10 => Translator::translate("ffa.scoreboard.line10", $player)
            ];
        }
        
        $currentScoreboard = $player->getScoreboard();
        
        if ($currentScoreboard === null || $currentScoreboard->getType() !== ScoreboardType::FFA) {
            $scoreboard = new Scoreboard(
                $player->getNetworkSession(),
                ScoreboardType::FFA,
                $title,
                $lines,
                Scoreboard::SLOT_SIDEBAR,
                Scoreboard::SORT_ASCENDING,
                true
            );
            $player->setScoreboard($scoreboard);
        } else {
            $currentScoreboard->setLines($lines);
            $currentScoreboard->setDisplayName($title);
            $currentScoreboard->update(false);
        }
    }

    /**
     * @return int
     */
    public function getOnlinePlayersCount(): int
    {
        return $this->getNoDebuffManager()->getOnlinePlayers() + $this->getMaceManager()->getOnlinePlayers() + $this->getGAppleManager()->getOnlinePlayers() + $this->getMidFightManager()->getOnlinePlayers() + $this->getResistanceManager()->getOnlinePlayers() + $this->getBuildManager()->getOnlinePlayers();
    }

    /**
     * @return Reflex
     */
    public function getPlugin(): Reflex
    {
        return $this->plugin;
    }

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function sendFFAMenu(PracticePlayer $player): void
    {
        $form = new SimpleForm(function (PracticePlayer $player, int $data = null): void {
            if ($data === null) {
                return;
            }

            if (!($this->plugin->getLobbyManager()->isInLobby($player))) {
                return;
            }

            switch ($data) {
                case 0:
                    $this->getNoDebuffManager()->joinArena($player);
                    $player->sendTranslatedMessage('ffa.join', ["§cNoDebuff"]);
                    break;
                case 1:
                    if ($player->getNetworkSession()->getProtocolId() < ProtocolInfo::PROTOCOL_1_21_0) {
                        $player->sendTranslatedMessage('ffa.version_error', ["§dMace", "1.21.0"]);      
                        return;
                    }
                    
                    $this->getMaceManager()->joinArena($player);
                    $player->sendTranslatedMessage('ffa.join', ["§dMace"]);
                    break;                    
                 case 2:
                    $this->getGAppleManager()->joinArena($player);
                    $player->sendTranslatedMessage('ffa.join', ["§eGApple"]);
                    break;
                 case 3:
                    $this->getMidFightManager()->joinArena($player);
                    $player->sendTranslatedMessage('ffa.join', ["§6MidFight"]);
                    break;
                case 4:
                    $this->getResistanceManager()->joinArena($player);
                    $player->sendTranslatedMessage('ffa.join', ["§3Resistance"]);
                    break;
                case 5:
                    $this->getBuildManager()->joinArena($player);
                    $player->sendTranslatedMessage('ffa.join', ["§gBuild"]);
                    break;
            }
        });

        $form->setTitle(Translator::translate('ffa.menu.title', $player));

        $form->addButton(Translator::translate('ffa.menu.button', $player, ["§cNoDebuff", $this->getNoDebuffManager()->getOnlinePlayers()]), 0, "textures/items/potion_bottle_splash_heal");
        $form->addButton(Translator::translate('ffa.menu.button', $player, ["§dMace §8(1.21.0+)", $this->getMaceManager()->getOnlinePlayers()]), 0, "textures/items/mace");
        $form->addButton(Translator::translate('ffa.menu.button', $player, ["§eGApple", $this->getGAppleManager()->getOnlinePlayers()]), 0, "textures/items/apple_golden");
        $form->addButton(Translator::translate('ffa.menu.button', $player, ["§6MidFight", $this->getMidFightManager()->getOnlinePlayers()]), 0, "textures/items/diamond_helmet");
        $form->addButton(Translator::translate('ffa.menu.button', $player, ["§3Resistance", $this->getResistanceManager()->getOnlinePlayers()]), 0, "textures/ui/resistance_effect");
        $form->addButton(Translator::translate('ffa.menu.button', $player, ["§gBuild", $this->getBuildManager()->getOnlinePlayers()]), 0, "textures/ui/gold_pickaxe");

        $player->sendForm($form);
    }
}