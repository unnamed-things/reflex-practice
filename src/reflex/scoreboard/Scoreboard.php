<?php

declare(strict_types=1);

namespace reflex\scoreboard;

use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\RemoveObjectivePacket;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use RuntimeException;

class Scoreboard
{
	final public const int MIN_LINES = 1;
	final public const int MAX_LINES = 15;

	final public const int SORT_ASCENDING = 0;

    final public const string SLOT_SIDEBAR = 'sidebar';
	final public const string SLOT_BELOW_NAME = 'belowname';
	private const string OBJECTIVE_NAME = 'objective';
	private const string CRITERIA_NAME = 'dummy';

	public function __construct(
		private readonly NetworkSession $networkSession,
		private ScoreboardType $type,
		private string $displayName = '',
		private array $lines = [],
		private string $displaySlot = self::SLOT_SIDEBAR,
		private int $sortOrder = self::SORT_ASCENDING,
		bool $removePrevious = true
	) {
		$this->update($removePrevious);
	}

	public function getNetworkSession() : NetworkSession
	{
		return $this->networkSession;
	}

	public function getType() : ScoreboardType
	{
		return $this->type;
	}

	public function setType(ScoreboardType $type) : void
	{
		$this->type = $type;
	}

	public function getDisplayName() : string
	{
		return $this->displayName;
	}

	public function setDisplayName(string $displayName) : void
	{
		$this->displayName = $displayName;
		$this->update();
	}

	public function getDisplaySlot() : string
	{
		return $this->displaySlot;
	}

	public function setDisplaySlot(string $displaySlot) : void
	{
		$this->displaySlot = $displaySlot;
		$this->update();
	}

	public function getSortOrder() : int
	{
		return $this->sortOrder;
	}

	public function setSortOrder(int $sortOrder) : void
	{
		$this->sortOrder = $sortOrder;
		$this->update();
	}

	public function getLines() : array
	{
		return $this->lines;
	}

	/**
	 * @param array<int, string> $lines
	 */
	public function setLines(array $lines) : void
	{
		$this->lines = $lines;
		$this->update();
	}

	public function removeLines() : void
	{
		$this->lines = [];
		$this->update();
	}

	public function setLine(int $line, string $text, bool $update = false) : void
	{
		if ($line < self::MIN_LINES || $line > self::MAX_LINES) {
			throw new RuntimeException('Line should be in range of ' . self::MIN_LINES . ' - ' . self::MAX_LINES);
		}
		$this->lines[$line] = $text;
		if ($update) {
			$this->update();
		}
	}

	public function getLine(int $line) : string
	{
		if (!isset($this->lines[$line])) {
			throw new RuntimeException('Line ' . $line . ' does not exist.');
		}
		return $this->lines[$line];
	}

	public function removeLine(int $line) : void
	{
		unset($this->lines[$line]);
		$this->update();
	}

	public function update(bool $removePrevious = true) : void
	{
		$scoreEntries = [];
		foreach ($this->lines as $line => $text) {
			$scoreEntry = new ScorePacketEntry();
			$scoreEntry->objectiveName = self::OBJECTIVE_NAME;
			$scoreEntry->type = ScorePacketEntry::TYPE_FAKE_PLAYER;
			$scoreEntry->customName = $text;
			$scoreEntry->score = $line;
			$scoreEntry->scoreboardId = $line;
			$scoreEntries[] = $scoreEntry;
		}

		if ($removePrevious) {
			$this->remove();
		}
		$this->networkSession->sendDataPacket(SetDisplayObjectivePacket::create(
			$this->displaySlot,
			self::OBJECTIVE_NAME,
			$this->displayName,
			self::CRITERIA_NAME,
			$this->sortOrder
		));
		$this->networkSession->sendDataPacket(SetScorePacket::create(SetScorePacket::TYPE_CHANGE, $scoreEntries));
	}

	public function remove() : void
	{
		$this->networkSession->sendDataPacket(RemoveObjectivePacket::create(self::OBJECTIVE_NAME));
	}
}