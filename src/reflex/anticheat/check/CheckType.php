<?php

namespace reflex\anticheat\check;

enum CheckType: string {
    case COMBAT = "combat";
    case MOVEMENT = "movement";
    
    public function getName(): string {
        return match($this) {
            self::COMBAT => "Combat",
            self::MOVEMENT => "Movement"
        };
    }
}