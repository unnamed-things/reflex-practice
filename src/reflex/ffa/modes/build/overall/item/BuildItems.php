<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\item;

use reflex\ffa\modes\build\overall\item\game\Leave;
use Override;
use pocketmine\item\Item;
use pocketmine\utils\CloningRegistryTrait;

/**
 * @method static Leave LEAVE()
 */
final class BuildItems
{
    use CloningRegistryTrait;

    private function __construct()
    {
    }

    protected static function register(string $name, Item $item): void
    {
        self::_registryRegister($name, $item);
    }

    /** @return array<string, Item> */
    public static function getAll(): array
    {
        return self::_registryGetAll();
    }

    #[Override]
    protected static function setup(): void
    {
        self::register("leave", new Leave());
    }
}
