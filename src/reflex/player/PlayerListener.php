<?php

declare(strict_types=1);

namespace reflex\player;

use reflex\provider\Provider;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\NetworkPermissions;
use RuntimeException;
use function sprintf;

final readonly class PlayerListener implements Listener {
	public function __construct(private Provider $provider) {
	}

	/**
	 * @noinspection PhpUnused
	 */
	public function handlePlayerCreation(PlayerCreationEvent $event): void {
		$event->setPlayerClass(PracticePlayer::class);
	}

	/**
	 * @priority LOWEST
	 *
	 * @noinspection PhpUnused
	 */
	public function handlePlayerLogin(PlayerLoginEvent $event): void {
		$player = $event->getPlayer();

		if (!$player instanceof PracticePlayer) {
			throw new RuntimeException(sprintf('Player class should be instance of %s, %s given', PracticePlayer::class, $player::class));
		}

		$this->provider->register($player);
		$values = $this->provider->getValues($player)['client'];
		if ($values['nickname'] !== strtolower($player->getName())) {
			$this->provider->setValue($player, 'client', 'nickname', strtolower($player->getName()));
		}

		if ($values['original_nickname'] !== $player->getName()) {
			$this->provider->setValue($player, 'client', 'original_nickname', $player->getName());
		}

		if ($values['ip'] !== $player->getNetworkSession()->getIp()) {
			$this->provider->setValue($player, 'client', 'ip', $player->getNetworkSession()->getIp());
		}

		if ($values['deviceid'] !== $player->getPlayerInfo()->getExtraData()['DeviceId']) {
			$this->provider->setValue($player, 'client', 'deviceid', $player->getPlayerInfo()->getExtraData()['DeviceId']);
		}
	}

	/**
	 * @noinspection PhpUnused
	 */
	public function handleDataPacketSend(DataPacketSendEvent $event): void {
		foreach ($event->getPackets() as $packet) {
			if ($packet instanceof StartGamePacket) {
				$packet->networkPermissions = new NetworkPermissions(disableClientSounds: false);
			}
		}
	}
}