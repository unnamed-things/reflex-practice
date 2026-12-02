<?php

declare(strict_types=1);

namespace reflex\cosmetics\cape;

use reflex\cosmetics\cape\types\CapeType;
use reflex\cosmetics\cape\types\EndermanCape;

enum Cape: string {
    case ENDERMAN = 'enderman';

    public function getType(): CapeType {
        return match ($this) {
            self::ENDERMAN => new EndermanCape()
        };
    }
}