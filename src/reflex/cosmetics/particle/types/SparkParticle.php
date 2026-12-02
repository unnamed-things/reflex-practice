<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle\types;

use pocketmine\world\Position;
use pocketmine\player\Player;
use pocketmine\world\particle\DustParticle;
use pocketmine\color\Color;
use reflex\permission\PermissionType;
use reflex\util\Translator;
use reflex\settings\SettingsManager;

class SparkParticle implements ParticleType {

    public function spawn(Position $position, Player $player): void {
        $world = $player->getWorld();
        $center = clone $position;
        $center->y += $player->getSize()->getHeight() * 0.7;

        for ($i = 0; $i < 8; $i++) {
            $pos = clone $center;
            $pos->x += (mt_rand(-100, 100) / 100) * 0.6;
            $pos->y += (mt_rand(-100, 100) / 100) * 0.6;
            $pos->z += (mt_rand(-100, 100) / 100) * 0.6;

            $color = new Color(mt_rand(200, 255), mt_rand(200, 255), mt_rand(50, 100));

            foreach ($world->getPlayers() as $viewer) {
                if (!$viewer instanceof Player) continue;

                if ($viewer->getId() === $player->getId()) {
                    $viewer->getWorld()->addParticle($pos, new DustParticle($color), [$viewer]);
                    continue;
                }

                if (SettingsManager::isEnabled($viewer, "display_others_particles")) {
                    $viewer->getWorld()->addParticle($pos, new DustParticle($color), [$viewer]);
                }
            }
        }
    }

    public function getPermission(): string {
        return PermissionType::COSMETICS_PARTICLE_SPARK->value;
    }

    public function getDisplayName(Player $player): string {
        return Translator::translate('cosmetics.particles.spark', $player);
    }

    public function getIcon(): string {
        return "textures/items/glowstone_dust";
    }
}