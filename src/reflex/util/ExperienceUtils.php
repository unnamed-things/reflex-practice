<?php
declare(strict_types=1);

namespace reflex\util;

final class ExperienceUtils {

    private const int BASE_XP = 100;

    private const int INCREASE_PER_LEVEL = 20;

    public static function getXpToReachLevel(int $level): int {
        if ($level <= 1) {
            return 0;
        }

        $total = 0;
        for ($i = 1; $i < $level; $i++) {
            $total += self::getXpToCompleteLevel($i);
        }

        return $total;
    }
    
    public static function getXpToCompleteLevel(int $level): int {
        return self::BASE_XP + ($level - 1) * self::INCREASE_PER_LEVEL;
    }

    public static function getLevelFromXp(int $xp): int {
        $level = 1;
        $remainingXp = $xp;

        while (true) {
            $xpNeeded = self::getXpToCompleteLevel($level);
            if ($remainingXp < $xpNeeded) {
                break;
            }
            $remainingXp -= $xpNeeded;
            $level++;
        }

        return $level;
    }

    private function __construct() {}
}