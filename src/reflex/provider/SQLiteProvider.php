<?php

declare(strict_types=1);

namespace reflex\provider;

use pocketmine\player\Player;
use SQLite3;
use Symfony\Component\Filesystem\Path;
use function array_key_exists;
use function count;
use function in_array;
use function json_encode;
use function json_decode;
use function strtolower;

final class SQLiteProvider implements Provider {
	public const array DEFAULT_DATA = [
		'client' => [
			'xuid'              => '0',
			'nickname'          => 'steve',
			'original_nickname' => 'Steve',
			'ip'                => '0.0.0.0',
			'deviceid'          => '0',
			'input_mode' => 0,
			'deviceos' => 0,	
			'game_version' => '0',		
		],
		'settings' => [
			'scoreboard'      => true,
			'cps'             => false,
			'auto_sprint'     => false,
			'lightning_kill'  => true,
			'arena_respawn'   => false,
			'hide_non_opponents' => false,
			'lock_sword_pearl' => false,
			'direct_messages' => true,
			'display_others_particles' => true,
			'no_hurt_cam' => false,
		],
		'statistics' => [
		       'registration' => 0,
		       'coins' => 0,
			'kills'        => 0,
			'deaths'       => 0,
			'killstreak'   => 0,
			'wins' => 0,
			'losses' => 0,
			'winstreak' => 0,
			'experience' => 0,
			'elo' => [],
		],
		'cosmetics' => [
			'cape'             => false,
			'tag'              => false,
			'fly'              => false,
			'potion_color'     => false,
			'death_scream'     => false,
			'particle'         => false,
		],
	];

	private SQLite3 $database;
	private array $cachedData = [];

	public function __construct(string $dataFolder) {
		$dataPath = Path::join($dataFolder, 'databases');
		if (!is_dir($dataPath)) {
			mkdir($dataPath);
		}

		$dbPath = Path::join($dataPath, 'players.db');
		$this->database = new SQLite3($dbPath);
		$this->database->exec('CREATE TABLE IF NOT EXISTS players (xuid TEXT PRIMARY KEY, data TEXT)');

		$result = $this->database->query('SELECT xuid, data FROM players');
		while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
			$this->cachedData[$row['xuid']] = json_decode($row['data'], true);
		}
	}

	public function getDatabase(): SQLite3 {
		return $this->database;
	}

	public function getAll(): array {
		return $this->cachedData;
	}

	public function register(Player $player): void {
		$xuid = (string)$player->getXuid();
		if (!isset($this->cachedData[$xuid])) {
			$data = self::DEFAULT_DATA;
			$data['client'] = [
				'xuid'              => $xuid,
				'nickname'          => strtolower($player->getName()),
				'original_nickname' => $player->getName(),
				'ip'                => $player->getNetworkSession()->getIp(),
				'deviceid'          => $player->getPlayerInfo()->getExtraData()['DeviceId'],
				'input_mode'          => $player->getPlayerInfo()->getExtraData()['CurrentInputMode'],
				'deviceos'          => $player->getPlayerInfo()->getExtraData()['DeviceOS'],
				'game_version'          => $player->getPlayerInfo()->getExtraData()['GameVersion'],
			];
			$data['statistics']['registration'] = time();
			$this->cachedData[$xuid] = $data;
			
			$stmt = $this->database->prepare('INSERT INTO players (xuid, data) VALUES (:xuid, :data)');
			$stmt->bindValue(':xuid', $xuid);
			$stmt->bindValue(':data', json_encode($data));
			$stmt->execute();
		}
	}

	public function isRegistered(Player|string $player): bool {
		$xuid = (string)($player instanceof Player ? $player->getXuid() : $player);
		return isset($this->cachedData[$xuid]);
	}

	public function isRegisteredByNickname(Player|string $player): bool {
		$nickname = $player instanceof Player ? strtolower($player->getName()) : strtolower($player);
		foreach ($this->cachedData as $data) {
			if ($data['client']['nickname'] === $nickname) {
				return true;
			}
		}
		return false;
	}

	public function setValue(Player|string $player, string $section, string $key, mixed $value): void {
		$xuid = (string)($player instanceof Player ? $player->getXuid() : $player);
		if (isset($this->cachedData[$xuid])) {
			$this->cachedData[$xuid][$section][$key] = $value;
			$this->updateDatabase($xuid);
		}
	}

	public function setValueByNickname(Player|string $player, string $section, string $key, mixed $value): void {
		$nickname = $player instanceof Player ? strtolower($player->getName()) : strtolower($player);
		foreach ($this->cachedData as $xuid => $data) {
			if ($data['client']['nickname'] === $nickname) {
				$this->cachedData[$xuid][$section][$key] = $value;
				$this->updateDatabase((string)$xuid);
				break;
			}
		}
	}

	public function increaseValue(Player|string $player, string $section, string $key, int $amount = 1): void {
		$xuid = (string)($player instanceof Player ? $player->getXuid() : $player);
		if (isset($this->cachedData[$xuid])) {
			$this->cachedData[$xuid][$section][$key] += $amount;
			$this->updateDatabase($xuid);
		}
	}

	public function increaseValueByNickname(Player|string $player, string $section, string $key, int $amount = 1): void {
		$nickname = $player instanceof Player ? strtolower($player->getName()) : strtolower($player);
		foreach ($this->cachedData as $xuid => $data) {
			if ($data['client']['nickname'] === $nickname) {
				$this->cachedData[$xuid][$section][$key] += $amount;
				$this->updateDatabase((string)$xuid);
				break;
			}
		}
	}

	public function getValue(Player|string $player, string $section, string $key, mixed $default = null): mixed {
		$xuid = (string)($player instanceof Player ? $player->getXuid() : $player);

		if (!isset($this->cachedData[$xuid])) {
			return $default;
		}

		if (!isset($this->cachedData[$xuid][$section])) {
			$this->cachedData[$xuid][$section] = [];
		}

		if (!array_key_exists($key, $this->cachedData[$xuid][$section])) {
			$this->cachedData[$xuid][$section][$key] = $default;
			$this->updateDatabase($xuid);
		}

		return $this->cachedData[$xuid][$section][$key];
	}

	public function getValueByNickname(Player|string $player, string $section, string $key, mixed $default = null): mixed {
		$nickname = $player instanceof Player ? strtolower($player->getName()) : strtolower($player);
		foreach ($this->cachedData as $xuid => $data) {
			if ($data['client']['nickname'] === $nickname) {
				return $this->cachedData[$xuid][$section][$key];
			}
		}
		return $default;
	}

	public function getValues(Player|string $player): array {
		$xuid = (string)($player instanceof Player ? $player->getXuid() : $player);
		return $this->cachedData[$xuid] ?? self::DEFAULT_DATA;
	}

	public function getValuesByNickname(Player|string $player): array {
		$nickname = $player instanceof Player ? strtolower($player->getName()) : strtolower($player);
		foreach ($this->cachedData as $xuid => $data) {
			if ($data['client']['nickname'] === $nickname) {
				return $this->cachedData[$xuid];
			}
		}
		return self::DEFAULT_DATA;
	}

	public function getOtherNicknames(Player|string $player): array {
		$xuid = (string)($player instanceof Player ? $player->getXuid() : $player);
		$playerData = $this->getValues($xuid)['client'];
		$nicknames = [];
		foreach ($this->cachedData as $data) {
			$data = $data['client'];
			if ($data['ip'] === $playerData['ip'] && !in_array($data['original_nickname'], $nicknames, true) && $data['xuid'] !== $xuid) {
				$nicknames[] = $data['original_nickname'];
			}

			if ($data['deviceid'] === $playerData['deviceid'] && !in_array($data['original_nickname'], $nicknames, true) && $data['xuid'] !== $xuid) {
				$nicknames[] = $data['original_nickname'];
			}
		}
		return $nicknames;
	}

	public function getOtherNicknamesByNickname(Player|string $player): array {
		$nickname = $player instanceof Player ? strtolower($player->getName()) : strtolower($player);
		$playerData = $this->getValuesByNickname($nickname)['client'];
		$nicknames = [];
		foreach ($this->cachedData as $data) {
			$data = $data['client'];
			if ($data['ip'] === $playerData['ip'] && !in_array($data['original_nickname'], $nicknames, true) && $data['nickname'] !== $nickname) {
				$nicknames[] = $data['original_nickname'];
			}

			if ($data['deviceid'] === $playerData['deviceid'] && !in_array($data['original_nickname'], $nicknames, true) && $data['nickname'] !== $nickname) {
				$nicknames[] = $data['original_nickname'];
			}
		}
		return $nicknames;
	}

	public function getRegisteredPlayersCount(): int {
		return count($this->cachedData);
	}

	public function saveData(): void {
		foreach ($this->cachedData as $xuid => $data) {
			$this->updateDatabase((string)$xuid);
		}
	}

	private function updateDatabase(string $xuid): void {
		$stmt = $this->database->prepare('UPDATE players SET data = :data WHERE xuid = :xuid');
		$stmt->bindValue(':xuid', $xuid);
		$stmt->bindValue(':data', json_encode($this->cachedData[$xuid]));
		$stmt->execute();
	}

	public function __destruct() {
		$this->saveData();
		$this->database->close();
	}
}