<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle;

use reflex\cosmetics\CosmeticsManager;
use reflex\cosmetics\particle\listener\ParticleListener;
use reflex\cosmetics\particle\task\ParticleTask;
use reflex\player\PracticePlayer;
use jojoe77777\FormAPI\SimpleForm;
use reflex\util\Translator;

final class ParticleManager {
    private const int TASK_UPDATE_TICKS = 15;
    
    /** @var array<int, Particle> */
    private readonly array $particles;

    public function __construct(private readonly CosmeticsManager $cosmeticsManager) {
        $this->particles = Particle::cases();
        
        $plugin = $this->cosmeticsManager->getPlugin();
        $plugin->getServer()->getPluginManager()->registerEvents(
            new ParticleListener($this), 
            $plugin
        );
        
        $plugin->getScheduler()->scheduleRepeatingTask(
            new ParticleTask($this), 
            self::TASK_UPDATE_TICKS
        );
    }

    public function playParticleEffect(PracticePlayer $player): void {
        $particleValue = $this->cosmeticsManager->getPlugin()->getProvider()->getValue(
            $player, 
            'cosmetics', 
            'particle'
        );
        
        if ($particleValue !== false) {
            $particle = Particle::from((string)$particleValue);
            if ($particle !== null && $player->hasPermission($particle->getType()->getPermission())) {
                $particle->getType()->spawn($player->getPosition(), $player);
            }
        }
    }

    public function setParticle(PracticePlayer $player, Particle $particle): void {
        $this->cosmeticsManager->getPlugin()->getProvider()->setValue(
            $player, 
            'cosmetics', 
            'particle', 
            $particle->value
        );
    }

    public function removeParticle(PracticePlayer $player): void {
        $this->cosmeticsManager->getPlugin()->getProvider()->setValue(
            $player, 
            'cosmetics', 
            'particle', 
            false
        );
    }

    public function getCurrentParticle(PracticePlayer $player): ?Particle {
        $particleValue = $this->cosmeticsManager->getPlugin()->getProvider()->getValue(
            $player, 
            'cosmetics', 
            'particle'
        );
        
        return $particleValue !== false ? Particle::from((string)$particleValue) : null;
    }

    public function sendParticlesMenu(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data = null): void {
            if ($data === null) {
            $this->cosmeticsManager->sendCosmeticsMenu($player);
            return;
            }
            
            switch ($data) {
                case 0:
                    $this->sendParticlesSelectionMenu($player);
                    break;
                case 1:
                    $this->removeParticle($player);
                    $player->sendMessage(Translator::translate("cosmetics.particles.removed", $player));
                    break;
                case 2:
                    $this->cosmeticsManager->sendCosmeticsMenu($player);
                    break;
            }
        });

        $form->setTitle(Translator::translate("cosmetics.particles.title", $player));
        $form->addButton(
            Translator::translate("cosmetics.particles.select", $player),
            0,
            "textures/items/banner_pattern"
        );
        $form->addButton(
            Translator::translate("cosmetics.particles.remove", $player),
            0,
            "textures/ui/trash"
        );
        $form->addButton(
            Translator::translate("cosmetics.particles.back", $player),
            0,
            "textures/ui/arrow_left"
        );
        
        $player->sendForm($form);
    }

    public function sendParticlesSelectionMenu(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data = null): void {
            if ($data === null) return;
            
            if ($data === count($this->particles)) {
                $this->sendParticlesMenu($player);
                return;
            }

            $particle = $this->particles[$data] ?? null;
            if ($particle !== null) {
                if (!$player->hasPermission($particle->getType()->getPermission())) {
                    $player->sendMessage(Translator::translate("cosmetics.particles.no_permission", $player));
                    return;
                }

                $currentParticle = $this->getCurrentParticle($player);
                if ($currentParticle === $particle) {
                    $player->sendMessage(Translator::translate("cosmetics.particles.already_selected", $player));
                    return;
                }

                $this->setParticle($player, $particle);
                $player->sendMessage(Translator::translate("cosmetics.particles.selected", $player, [
                    $particle->getType()->getDisplayName($player)
                ]));
            }
        });

        $form->setTitle(Translator::translate("cosmetics.particles.select_title", $player));
        
        foreach ($this->particles as $particle) {
            $hasPermission = $player->hasPermission($particle->getType()->getPermission());
            $isSelected = $this->getCurrentParticle($player) === $particle;
            
            $buttonText = $isSelected 
                ? Translator::translate("cosmetics.particles.selected_button", $player, [$particle->getType()->getDisplayName($player)])
                : Translator::translate("cosmetics.particles.button", $player, [$particle->getType()->getDisplayName($player)]);
            
            if (!$hasPermission) {
                $buttonText = Translator::translate("cosmetics.particles.locked_button", $player, [$particle->getType()->getDisplayName($player)]);
            }
            
            $form->addButton(
                $buttonText,
                0,
                $particle->getType()->getIcon()
            );
        }
        
        $form->addButton(
            Translator::translate("cosmetics.particles.back", $player),
            0,
            "textures/ui/arrow_left"
        );
        $player->sendForm($form);
    }
}