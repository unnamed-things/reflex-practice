<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle\types;

use pocketmine\world\Position;
use pocketmine\player\Player;
use pocketmine\world\particle\DustParticle;
use pocketmine\color\Color;
use pocketmine\block\utils\DyeColor;
use reflex\permission\PermissionType;
use reflex\util\Translator;
use reflex\settings\SettingsManager;

class RainbowParticle implements ParticleType {

    private const STEP = M_PI / 16;
    private const START_RADIUS = 1.6;
    private const RADIUS_STEP = 0.15;
    private float $angle = -M_PI;
    private bool $goingPlus = true;

    public function spawn(Position $position, Player $player): void {
        $world = $player->getWorld();
        $center = clone $position;
        $center->y += $player->getSize()->getHeight();

        $yawRad = deg2rad($player->getLocation()->getYaw());
        $cosYaw = cos($yawRad);
        $sinYaw = sin($yawRad);

        $colors = [
            DyeColor::RED(),
            DyeColor::ORANGE(),
            DyeColor::YELLOW(),
            DyeColor::LIME(),
            DyeColor::LIGHT_BLUE(),
            DyeColor::BLUE(),
            DyeColor::PURPLE(),
        ];

        $numRays = random_int(4, 5);
        for ($r = 0; $r < $numRays; $r++) {
            $radius = self::START_RADIUS;
            $angleOffset = $r * (M_PI / 6) + fmod(microtime(true), 2 * M_PI);

            foreach ($colors as $i => $colorEnum) {
                $color = $colorEnum->getRgbValue();

                $x = $radius * cos($this->angle + $angleOffset + $i * 0.2);
                $y = $radius * sin($this->angle * 2 + $i * 0.1);
                $z = $radius * sin($this->angle + $angleOffset + $i * 0.2);

                $rotX = $x * $cosYaw - $z * $sinYaw;
                $rotZ = $x * $sinYaw + $z * $cosYaw;

                $particlePos = clone $center;
                $particlePos->x += $rotX;
                $particlePos->y += $y;
                $particlePos->z += $rotZ;

                foreach ($world->getPlayers() as $viewer) {
                    if (!$viewer instanceof Player) continue;

                    if ($viewer->getId() === $player->getId()) {
                        $viewer->getWorld()->addParticle($particlePos, new DustParticle($color), [$viewer]);
                        continue;
                    }

                    if (SettingsManager::isEnabled($viewer, "display_others_particles")) {
                        $viewer->getWorld()->addParticle($particlePos, new DustParticle($color), [$viewer]);
                    }
                }

                $radius -= self::RADIUS_STEP;
            }
        }

        if ($this->goingPlus) {
            $this->angle += self::STEP;
            if ($this->angle >= 0) $this->goingPlus = false;
        } else {
            $this->angle -= self::STEP;
            if ($this->angle <= -M_PI) $this->goingPlus = true;
        }
    }

    public function getPermission(): string {
        return PermissionType::COSMETICS_PARTICLE_RAINBOW->value;
    }

    public function getDisplayName(Player $player): string {
        return Translator::translate('cosmetics.particles.rainbow', $player);
    }

    public function getIcon(): string {
        return "textures/items/fireworks";
    }
}