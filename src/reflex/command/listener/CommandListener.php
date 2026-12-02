<?php

declare(strict_types=1);

namespace reflex\command\listener;

use reflex\command\CommandManager;
use reflex\command\args\CommandArgs;
use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\types\command\CommandData;
use pocketmine\player\Player;
use function strtolower;

final readonly class CommandListener implements Listener
{
	public function __construct(private CommandManager $commandManager)
	{
	}

	/**
	 * @noinspection PhpUnused
	 */
	public function handleDataPacketSend(DataPacketSendEvent $event) : void
	{
		foreach ($event->getPackets() as $packet) {
			if ($packet instanceof AvailableCommandsPacket) {
				foreach ($event->getTargets() as $target) {
					$player = $target->getPlayer();
					if (!$player instanceof Player) {
						continue;
					}
					foreach ($this->commandManager->getCommands() as $command) {
						$args = $command->getCommandArgs();
						$commandData = $packet->commandData[strtolower((string) $command->getName())] ?? null;
						if (null !== $args && $commandData instanceof CommandData && $command->testPermissionSilent($player)) {
							$commandData->name = $commandData->getName();
							$commandData->description = $command->getDescriptionFor($player);
							$commandData->flags = CommandArgs::FLAG_NORMAL;
							$commandData->overloads = $args->getOverloads();
						}
					}
				}
			}
		}
	}
}