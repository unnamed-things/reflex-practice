<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle\types;

use pocketmine\world\particle\HappyVillagerParticle as VanillaHappyVillagerParticle;
use pocketmine\world\Position;
use pocketmine\player\Player;
use reflex\permission\PermissionType;
use reflex\util\Translator;
use reflex\settings\SettingsManager;

class HappyVillagerParticle implements ParticleType {

    private function randFloat() : float {
        return mt_rand() / mt_getrandmax();
    }

    public function spawn(Position $position, Player $player): void {
        $world = $player->getWorld();

        $width = $player->getSize()->getWidth();
        $height = $player->getSize()->getHeight();

        for ($i = 0; $i < 5; ++$i) {
            $pos = clone $position;
            $pos->x += $this->randFloat() * $width * 2.0 - $width;
            $pos->y += 0.5 + $this->randFloat() * $height;
            $pos->z += $this->randFloat() * $width * 2.0 - $width;

            foreach ($world->getPlayers() as $viewer) {
                if (!$viewer instanceof Player) continue;

                if ($viewer->getId() === $player->getId()) {
                    $viewer->getWorld()->addParticle($pos, new VanillaHappyVillagerParticle(), [$viewer]);
                    continue;
                }

                if (SettingsManager::isEnabled($viewer, "display_others_particles")) {
                    $viewer->getWorld()->addParticle($pos, new VanillaHappyVillagerParticle(), [$viewer]);
                }
            }
        }
    }

    public function getPermission(): string {
        return PermissionType::COSMETICS_PARTICLE_HAPPY_VILLAGER->value;
    }

    public function getDisplayName(Player $player): string {
        return Translator::translate('cosmetics.particles.happy_villager', $player);
    }

    public function getIcon(): string {
        return "textures/ui/icon_staffpicks";
    }
}