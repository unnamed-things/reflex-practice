<?php

declare(strict_types=1);

namespace reflex\command\args;

use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\network\mcpe\protocol\types\command\CommandEnum;
use pocketmine\network\mcpe\protocol\types\command\CommandOverload;
use pocketmine\network\mcpe\protocol\types\command\CommandParameter;

use function count;

class CommandArgs
{
	final public const int FLAG_NORMAL = 0;

	/** @var CommandParameter[][] */
	private array $parameters = [];

	/** @var CommandOverload[] */
	private array $overloads = [];

	public function addParameter(int $columnId, string $name, int $type = AvailableCommandsPacket::ARG_TYPE_RAWTEXT, bool $isOptional = false, ?string $enumName = null, array $enumValues = [], bool $customType = false, ?string $postfix = null) : int
	{
		$parameter = new CommandParameter();
		$parameter->paramName = $name;
		$parameter->paramType = $customType ? $type : AvailableCommandsPacket::ARG_FLAG_VALID | $type;
		$parameter->isOptional = $isOptional;
		$parameter->postfix = $postfix;

		$this->parameters[$columnId][] = $parameter;
		$columnKey = count($this->parameters[$columnId]) - 1;

		if (null !== $enumName) {
			$this->setEnum($columnId, $columnKey, $enumName, $enumValues);
		}

		$this->overloads = [];
		foreach ($this->parameters as $parameters) {
			$this->overloads[] = new CommandOverload(false, $parameters);
		}

		return $columnKey;
	}

	public function setEnum(int $columnId, int $columnKey, ?string $name, array $values = []) : bool
	{
		$parameter = $this->parameters[$columnId][$columnKey] ?? null;
		if (!$parameter instanceof CommandParameter) {
			return false;
		}

		if (null !== $name) {
			$enum = new CommandEnum($name, $values);
		}

		$parameter->enum = null === $name ? null : $enum;

		return true;
	}

	public function getOverloads() : array
	{
		return $this->overloads;
	}

	public static function empty() : self
	{
		($self = new self())->addParameter(0, '', AvailableCommandsPacket::ARG_FLAG_VALID | AvailableCommandsPacket::ARG_FLAG_ENUM, false, '', ['']);

		return $self;
	}
}