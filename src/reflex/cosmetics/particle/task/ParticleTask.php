<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle\task;

use reflex\cosmetics\particle\ParticleManager;
use reflex\player\PracticePlayer;
use reflex\Reflex;
use pocketmine\scheduler\Task;

final class ParticleTask extends Task {
    public function __construct(private ParticleManager $particleManager) {}

    public function onRun(): void {
        foreach (Reflex::getInstance()->getServer()->getOnlinePlayers() as $player) {
            if ($player instanceof PracticePlayer && Reflex::getInstance()->getLobbyManager()->isInLobby($player)) {
                $this->particleManager->playParticleEffect($player);
            }
        }
    }
}