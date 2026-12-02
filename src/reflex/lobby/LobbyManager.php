<?php

declare(strict_types=1);

namespace reflex\lobby;

use pocketmine\world\World;
use reflex\configuration\Configuration;
use reflex\player\PracticePlayer;
use reflex\Reflex;
use reflex\scoreboard\Scoreboard;
use reflex\scoreboard\ScoreboardType;
use reflex\util\Translator;
use reflex\util\Utils;
use reflex\lobby\listener\LobbyListener;
use reflex\lobby\task\LobbyTask;
use reflex\item\CustomItems;
use reflex\settings\SettingsManager;
use IvanCraft623\RankSystem\RankSystem;
use jojoe77777\FormAPI\SimpleForm;

final class LobbyManager {
    private array $players = [];

    public function __construct(private readonly Reflex $plugin) {
        $motd = Configuration::getSettings()['server-motd'];
        $plugin->getServer()->getNetwork()->setName($motd);

        $worldManager = $plugin->getServer()->getWorldManager();
        $defaultWorld = $worldManager->getDefaultWorld();

        if ($defaultWorld === null) {
            $defaultWorldName = $plugin->getServer()->getConfigGroup()->getConfigString("level-name", "world");
            $worldManager->loadWorld($defaultWorldName);
            $defaultWorld = $worldManager->getWorldByName($defaultWorldName);
        }

        if ($defaultWorld !== null) {
            $defaultWorld->setTime(World::TIME_DAY);
            $defaultWorld->stopTime();
        }
        
        $plugin->getServer()->getPluginManager()->registerEvents(
            new LobbyListener($this),
            $plugin
        );
        
        $plugin->getScheduler()->scheduleRepeatingTask(
            new LobbyTask($this),
            20
        );
    }
    
    public function getPlugin(): Reflex {
        return $this->plugin;
    }

    public function isInLobby(PracticePlayer $player): bool {
        return isset($this->players[$player->getName()]);
    }

    public function addToLobby(PracticePlayer $player): void {
        $this->players[$player->getName()] = true;
    }

    public function removeFromLobby(PracticePlayer $player): void {
        unset($this->players[$player->getName()]);
    }

    public function teleportToLobby(PracticePlayer $player): void {
        $spawn = $this->plugin->getServer()->getWorldManager()->getDefaultWorld()?->getSpawnLocation();
        $yaw = Configuration::getSettings()['lobby-yaw'];
        $pitch = Configuration::getSettings()['lobby-pitch'];
        if ($spawn !== null) {
            $player->teleport($spawn, $yaw, $pitch);
        }
    }

    public function setPlayerSettings(PracticePlayer $player): void {
        if (!$player->isConnected()) {
            return;
        }

        $player->reset();

        if (!$this->isInLobby($player)) {
            $this->addToLobby($player);
        }
        
        $this->plugin->getCosmeticsManager()->getFlyManager()->updateFlyStatus($player);

        $this->teleportToLobby($player);
    }

    public function sendMenuItems(PracticePlayer $player): void {
        if (!$player->isConnected()) {
            return;
        }
        
        $inventory = $player->getInventory();
        $inventory->clearAll();
        $inventory->setItem(0, CustomItems::FFA()->setCustomName(Translator::translate("lobby.item.ffa", $player)));
        $inventory->setItem(1, CustomItems::DUELS()->setCustomName(Translator::translate("lobby.item.duels", $player)));
        $inventory->setItem(4, CustomItems::SPYGLASS()->setCustomName(Translator::translate("lobby.item.spyglass", $player)));
        $inventory->setItem(7, CustomItems::SHOP()->setCustomName(Translator::translate("lobby.item.shop", $player)));
        $inventory->setItem(8, CustomItems::MENU()->setCustomName(Translator::translate("lobby.item.menu", $player)));
    }

    public function sendMenuForm(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) {
            if ($data === null) {
                return;
            }
            
            switch ($data) {
                case 0:
                    SettingsManager::sendSettingsForm($player);
                    break;
                case 1:
                    $this->plugin->getCosmeticsManager()->sendCosmeticsMenu($player);
                    break;
                case 2:
                    $this->sendStatisticsForm($player);
                    break;
            }
        });
        
        $form->setTitle(Translator::translate("lobby.menu.title", $player));
        $form->setContent(Translator::translate("lobby.menu.content", $player));
        
        $form->addButton(Translator::translate("lobby.menu.button.settings", $player), 0, "textures/ui/icon_setting");
        $form->addButton(Translator::translate("lobby.menu.button.cosmetics", $player), 0, "textures/items/name_tag");
        $form->addButton(Translator::translate("lobby.menu.button.stats", $player), 0, "textures/ui/icon_alex");
        
        $player->sendForm($form);
    }

    public function sendStatisticsForm(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) {
        
        $this->sendMenuForm($player);
        });
        
        $form->setTitle(Translator::translate("stats.title", $player));
        $form->setContent(
            Translator::translate("stats.content", $player, [
                $player->getKills(),
                $player->getDeaths(),
                $player->getKillstreak(),
                $player->getWins(),
                $player->getLosses(),
                $player->getWinstreak(),
                RankSystem::getInstance()->getSessionManager()->get($player)->getHighestRank()->getNameTagFormat()["prefix"],
                $player->getCoins(),
                $player->getLevel(),
                $player->getExperienceProgress(),
                $player->getMaxExperience(),
                Utils::timestampToDate($player->getRegistrationTime())
            ])
        );
        
        $form->addButton(
            Translator::translate("menu.button.back", $player),
            0,
            "textures/ui/arrow_left"
        );
        
        $player->sendForm($form);
    }

    public function updateScoreboard(PracticePlayer $player): void {
    
    if (!SettingsManager::isEnabled($player, "scoreboard")) {
        return;
    }
        $title = Translator::translate("lobby.scoreboard.title", $player);
        $lines = [
            1 => Translator::translate("lobby.scoreboard.line1", $player),
            2 => Translator::translate("lobby.scoreboard.line2", $player, [RankSystem::getInstance()->getSessionManager()->get($player)->getHighestRank()->getNameTagFormat()["prefix"]]),
            3 => Translator::translate("lobby.scoreboard.line3", $player, [$player->getKills()]),
            4 => Translator::translate("lobby.scoreboard.line4", $player, [$player->getDeaths()]),
            5 => Translator::translate("lobby.scoreboard.line5", $player),
            6 => Translator::translate("lobby.scoreboard.line6", $player, [(string) count($this->plugin->getServer()->getOnlinePlayers())]),
            7 => Translator::translate("lobby.scoreboard.line7", $player, [$this->plugin->getFFAManager()->getOnlinePlayersCount() + $this->plugin->getDuelsManager()->getPlayingCount()]),
            8 => Translator::translate("lobby.scoreboard.line8", $player, [$this->plugin->getDuelsManager()->getQueue()->getWaiting()]),
            9 => Translator::translate("lobby.scoreboard.line9", $player),
            10 => Translator::translate("lobby.scoreboard.line10", $player),
            11 => Translator::translate("lobby.scoreboard.line11", $player),
        ];
        
        $currentScoreboard = $player->getScoreboard();
        
        if ($currentScoreboard === null || $currentScoreboard->getType() !== ScoreboardType::LOBBY) {
            $scoreboard = new Scoreboard(
                $player->getNetworkSession(),
                ScoreboardType::LOBBY,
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
}