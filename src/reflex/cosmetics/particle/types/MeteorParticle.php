<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle\types;

use pocketmine\world\Position;
use pocketmine\player\Player;
use pocketmine\world\particle\FlameParticle;
use pocketmine\world\particle\SmokeParticle;
use reflex\permission\PermissionType;
use reflex\util\Translator;
use reflex\settings\SettingsManager;

class MeteorParticle implements ParticleType {

    public function spawn(Position $position, Player $player): void {
        $world = $player->getWorld();
        $center = clone $position;
        $center->y += $player->getSize()->getHeight() / 2;

        for ($i = 0; $i < 6; $i++) {
            $pos = clone $center;
            $pos->x += (mt_rand(-100, 100) / 100) * 0.8;
            $pos->y += (mt_rand(0, 100) / 100) * 1.2;
            $pos->z += (mt_rand(-100, 100) / 100) * 0.8;

            foreach ($world->getPlayers() as $viewer) {
                if (!$viewer instanceof Player) continue;

                if ($viewer->getId() === $player->getId()) {
                    $viewer->getWorld()->addParticle($pos, new FlameParticle(), [$viewer]);
                    if (mt_rand(0, 1) === 1) {
                        $viewer->getWorld()->addParticle($pos, new SmokeParticle(), [$viewer]);
                    }
                    continue;
                }

                if (SettingsManager::isEnabled($viewer, "display_others_particles")) {
                    $viewer->getWorld()->addParticle($pos, new FlameParticle(), [$viewer]);
                    if (mt_rand(0, 1) === 1) {
                        $viewer->getWorld()->addParticle($pos, new SmokeParticle(), [$viewer]);
                    }
                }
            }
        }
    }

    public function getPermission(): string {
        return PermissionType::COSMETICS_PARTICLE_METEOR->value;
    }

    public function getDisplayName(Player $player): string {
        return Translator::translate('cosmetics.particles.meteor', $player);
    }

    public function getIcon(): string {
        return "textures/items/fire_charge";
    }
}