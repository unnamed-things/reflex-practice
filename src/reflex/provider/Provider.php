<?php

declare(strict_types=1);

namespace reflex\provider;

use pocketmine\player\Player;

interface Provider {
	public function getDatabase(): mixed;

	public function getAll(): array;

	public function register(Player $player): void;

	public function isRegistered(Player|string $player): bool;

	public function isRegisteredByNickname(Player|string $player): bool;

	public function setValue(Player|string $player, string $section, string $key, mixed $value): void;

	public function setValueByNickname(Player|string $player, string $section, string $key, mixed $value): void;

	public function increaseValue(Player|string $player, string $section, string $key, int $amount = 1): void;

	public function increaseValueByNickname(Player|string $player, string $section, string $key, int $amount = 1): void;

	public function getValue(Player|string $player, string $section, string $key, mixed $default = null): mixed;

	public function getValueByNickname(Player|string $player, string $section, string $key, mixed $default = null): mixed;

	public function getValues(Player|string $player): array;

	public function getValuesByNickname(Player|string $player): array;

	public function getOtherNicknames(Player|string $player): array;

	public function getOtherNicknamesByNickname(Player|string $player): array;

	public function getRegisteredPlayersCount(): int;

	public function saveData(): void;
}