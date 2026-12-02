<?php

namespace reflex\anticheat\check;

enum CheckSubType: string {
    case A = "A";
    case B = "B";
    case C = "C";
    case D = "D";
    case E = "E";
    
    public function getDisplayName(): string {
        return $this->value;
    }
}