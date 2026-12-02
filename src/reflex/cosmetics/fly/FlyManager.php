<?php

declare(strict_types=1);

namespace reflex\cosmetics\fly;

use reflex\cosmetics\CosmeticsManager;
use reflex\cosmetics\fly\listener\FlyListener;
use reflex\permission\PermissionType;
use reflex\player\PracticePlayer;
use jojoe77777\FormAPI\SimpleForm;
use reflex\util\Translator;

final readonly class FlyManager {

    public function __construct(private CosmeticsManager $cosmeticsManager) {
        $plugin = $this->cosmeticsManager->getPlugin();
        $plugin->getServer()->getPluginManager()->registerEvents(
            new FlyListener($this), 
            $plugin
        );
    }

    public function setFlyStatus(PracticePlayer $player, bool $status): void {
        $this->cosmeticsManager->getPlugin()->getProvider()->setValue(
            $player, 
            'cosmetics', 
            'fly', 
            $status
        );
       
        $this->updateFlyStatus($player);
    }

    public function getFlyStatus(PracticePlayer $player): bool {
        $flyStatus = $this->cosmeticsManager->getPlugin()->getProvider()->getValue(
            $player, 
            'cosmetics', 
            'fly'
        );
        
        return $flyStatus !== false && (bool)$flyStatus;
    }

    public function updateFlyStatus(PracticePlayer $player): void {
        $lobbyManager = $this->cosmeticsManager->getPlugin()->getLobbyManager();
        
        if ($lobbyManager->isInLobby($player)) {
            $hasFly = $this->getFlyStatus($player) && $player->hasPermission(PermissionType::COSMETICS_FLY->value);
            
            $player->setAllowFlight($hasFly);
            if (!$hasFly && $player->isFlying()) {
                $player->setFlying(false);
            }
        }
    }

    public function sendFlyMenu(PracticePlayer $player): void {
        if (!$player->hasPermission(PermissionType::COSMETICS_FLY->value)) {
            $player->sendMessage(Translator::translate("cosmetics.fly.no_permission", $player));
            return;
        }

        $form = new SimpleForm(function (PracticePlayer $player, ?int $data = null): void {
            if ($data === null) {
            $this->cosmeticsManager->sendCosmeticsMenu($player);
            return;
            }
            
            $currentStatus = $this->getFlyStatus($player);
            
            switch ($data) {
                case 0:
                    if ($currentStatus) {
                        $this->setFlyStatus($player, false);
                        $player->sendMessage(Translator::translate("cosmetics.fly.disabled", $player));
                    } else {
                        $this->setFlyStatus($player, true);
                        $player->sendMessage(Translator::translate("cosmetics.fly.enabled", $player));
                    }
                    break;
                    
                case 1:
                    $this->cosmeticsManager->sendCosmeticsMenu($player);
                    break;
            }
        });

        $currentStatus = $this->getFlyStatus($player);
        
        $form->setTitle(Translator::translate("cosmetics.fly.title", $player));
        
        $toggleButtonText = $currentStatus 
            ? Translator::translate("cosmetics.fly.disable_button", $player)
            : Translator::translate("cosmetics.fly.enable_button", $player);
        
        $toggleButtonIcon = $currentStatus 
            ? "textures/ui/flight_on"
            : "textures/ui/flight_off";
        
        $form->addButton($toggleButtonText, 0, $toggleButtonIcon);
        $form->addButton(
            Translator::translate("cosmetics.fly.back", $player),
            0,
            "textures/ui/arrow_left"
        );
        
        $player->sendForm($form);
    }

    public function checkFlyPermission(PracticePlayer $player): void {
        $currentStatus = $this->getFlyStatus($player);
        
        if ($currentStatus && !$player->hasPermission(PermissionType::COSMETICS_FLY->value)) {
            $this->setFlyStatus($player, false);
        }
    }
}