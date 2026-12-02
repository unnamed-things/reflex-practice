<?php

declare(strict_types=1);

namespace reflex\command;

use reflex\command\defaults\PingCommand;
use reflex\command\defaults\RulesCommand;
use reflex\Reflex;
use reflex\configuration\Configuration;
use reflex\command\listener\CommandListener;
use reflex\command\defaults\LobbyCommand;
use reflex\command\defaults\DataCommand;
use reflex\command\defaults\SurrenderCommand;
use reflex\command\defaults\TellCommand;
use pocketmine\command\Command;

final class CommandManager {
    /** @var ApiCommand[] */
    private array $commands = [];

    public function __construct(private readonly Reflex $plugin) {
         $this->deleteCommands();
         $this->loadCommands();
         
         $plugin->getServer()->getPluginManager()->registerEvents(
            new CommandListener($this),
            $plugin
        );
    }

    public function loadCommands(): void {
        $this->loadCommand(new LobbyCommand($this->plugin));
        $this->loadCommand(new DataCommand($this->plugin));
        $this->loadCommand(new SurrenderCommand($this->plugin));
        $this->loadCommand(new TellCommand($this->plugin));
		$this->loadCommand(new RulesCommand($this->plugin));
		$this->loadCommand(new PingCommand($this->plugin));
    }

    public function loadCommand(Command $command): void {
        $this->plugin->getServer()->getCommandMap()->register(Configuration::getSettings()['server-name'], $command);
        $this->commands[] = $command;
    }

    /**
     * @return ApiCommand[]
     */
    public function getCommands(): array {
        return $this->commands;
    }

    public function deleteCommands(): void {
        $this->unregisterCommands(["kill", "ban", "tell"]);
    }

    private function unregisterCommands(array $names): void {
        $commandMap = $this->plugin->getServer()->getCommandMap();
        foreach($names as $name) {
            $command = $commandMap->getCommand($name);
            if($command instanceof Command) {
                $commandMap->unregister($command);
            }
        }
    }
}