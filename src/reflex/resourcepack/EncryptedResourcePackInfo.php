<?php

declare(strict_types=1);

namespace reflex\resourcepack;

use pocketmine\resourcepacks\ZippedResourcePack;

final readonly class EncryptedResourcePackInfo {
    public function __construct(
        public ZippedResourcePack $pack,
        public string $path
    ) {}
}